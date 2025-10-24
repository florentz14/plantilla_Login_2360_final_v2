<?php

namespace App\Http\Core;

use Monolog\Logger as MonologLogger;
use Monolog\Handler\StreamHandler;
use Monolog\Handler\RotatingFileHandler;
use Monolog\Handler\SyslogHandler;
use Monolog\Handler\ErrorLogHandler;
use Monolog\Formatter\LineFormatter;
use Monolog\Formatter\JsonFormatter;
use Monolog\Processor\UidProcessor;
use Monolog\Processor\WebProcessor;
use Monolog\Processor\MemoryProcessor;
use Monolog\Processor\MemoryUsageProcessor;

class Logger
{
    private static $instance = null;
    private $logger;
    private $config;
    private $logPath;

    private function __construct()
    {
        $this->config = Config::getInstance();
        $this->logPath = dirname(__DIR__, 3) . '/storage/logs/';

        // Ensure log directory exists
        if (!is_dir($this->logPath)) {
            mkdir($this->logPath, 0777, true);
        }

        $this->logger = new MonologLogger($this->config->env('APP_NAME', 'app'));

        // Add processors
        $this->addProcessors();

        // Add handlers based on configuration
        $this->addHandlers();
    }

    private function addProcessors(): void
    {
        $this->logger->pushProcessor(new UidProcessor());
        $this->logger->pushProcessor(new WebProcessor());
        $this->logger->pushProcessor(new MemoryUsageProcessor());
    }

    private function addHandlers(): void
    {
        $logLevel = $this->getLogLevel($this->config->env('LOG_LEVEL', 'debug'));
        $logDriver = $this->config->env('LOG_DRIVER', 'file');

        match ($logDriver) {
            'file' => $this->addFileHandler($logLevel),
            'rotating' => $this->addRotatingFileHandler($logLevel),
            'syslog' => $this->addSyslogHandler($logLevel),
            'errorlog' => $this->addErrorLogHandler($logLevel),
            'json' => $this->addJsonFileHandler($logLevel),
            default => $this->addFileHandler($logLevel),
        };
    }

    private function addFileHandler(int $logLevel): void
    {
        $stream = new StreamHandler(
            $this->logPath . date('Y-m-d') . '.log',
            $logLevel
        );

        $formatter = new LineFormatter(
            "[%datetime%] %channel%.%level_name%: %message% %context% %extra%\n",
            'Y-m-d H:i:s',
            true,
            true
        );

        $stream->setFormatter($formatter);
        $this->logger->pushHandler($stream);
    }

    private function addRotatingFileHandler(int $logLevel): void
    {
        $rotating = new RotatingFileHandler(
            $this->logPath . 'app.log',
            0, // Keep all files
            $logLevel
        );

        $formatter = new LineFormatter(
            "[%datetime%] %channel%.%level_name%: %message% %context% %extra%\n",
            'Y-m-d H:i:s',
            true,
            true
        );

        $rotating->setFormatter($formatter);
        $this->logger->pushHandler($rotating);
    }

    private function addSyslogHandler(int $logLevel): void
    {
        $syslog = new SyslogHandler(
            $this->config->env('APP_NAME', 'app'),
            LOG_USER,
            $logLevel
        );

        $this->logger->pushHandler($syslog);
    }

    private function addErrorLogHandler(int $logLevel): void
    {
        $errorLog = new ErrorLogHandler(
            ErrorLogHandler::OPERATING_SYSTEM,
            $logLevel
        );

        $this->logger->pushHandler($errorLog);
    }

    private function addJsonFileHandler(int $logLevel): void
    {
        $stream = new StreamHandler(
            $this->logPath . date('Y-m-d') . '.json',
            $logLevel
        );

        $formatter = new JsonFormatter();
        $stream->setFormatter($formatter);
        $this->logger->pushHandler($stream);
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getLogger(): MonologLogger
    {
        return $this->logger;
    }

    public static function debug($message, array $context = []): void
    {
        self::getInstance()->getLogger()->debug($message, $context);
    }

    public static function info($message, array $context = []): void
    {
        self::getInstance()->getLogger()->info($message, $context);
    }

    public static function notice($message, array $context = []): void
    {
        self::getInstance()->getLogger()->notice($message, $context);
    }

    public static function warning($message, array $context = []): void
    {
        self::getInstance()->getLogger()->warning($message, $context);
    }

    public static function error($message, array $context = []): void
    {
        self::getInstance()->getLogger()->error($message, $context);
    }

    public static function critical($message, array $context = []): void
    {
        self::getInstance()->getLogger()->critical($message, $context);
    }

    public static function alert($message, array $context = []): void
    {
        self::getInstance()->getLogger()->alert($message, $context);
    }

    public static function emergency($message, array $context = []): void
    {
        self::getInstance()->getLogger()->emergency($message, $context);
    }

    private function getLogLevel(string $level): int
    {
        return match (strtolower($level)) {
            'debug'     => 100, // MonologLogger::DEBUG
            'info'      => 200, // MonologLogger::INFO
            'notice'    => 250, // MonologLogger::NOTICE
            'warning'   => 300, // MonologLogger::WARNING
            'error'     => 400, // MonologLogger::ERROR
            'critical'  => 500, // MonologLogger::CRITICAL
            'alert'     => 550, // MonologLogger::ALERT
            'emergency' => 600, // MonologLogger::EMERGENCY
            default     => 100, // MonologLogger::DEBUG
        };
    }

    /**
     * Log with context and extra data
     */
    public static function logWithContext(string $level, string $message, array $context = [], array $extra = []): void
    {
        $instance = self::getInstance();
        $context = array_merge($context, $extra);
        $instance->getLogger()->log($instance->getLogLevel($level), $message, $context);
    }

    /**
     * Log user activity
     */
    public static function logUserActivity(string $action, array $user = [], array $context = []): void
    {
        $context = array_merge([
            'user_id' => $user['id'] ?? null,
            'user_email' => $user['email'] ?? null,
            'action' => $action,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
        ], $context);

        self::info("User activity: {$action}", $context);
    }

    /**
     * Log database queries
     */
    public static function logQuery(string $sql, array $bindings = [], float $executionTime = 0): void
    {
        $context = [
            'sql' => $sql,
            'bindings' => $bindings,
            'execution_time' => $executionTime,
            'memory_usage' => memory_get_usage(true),
        ];

        self::debug('Database query executed', $context);
    }

    /**
     * Log authentication events
     */
    public static function logAuth(string $event, array $user = [], array $context = []): void
    {
        $context = array_merge([
            'event' => $event,
            'user_id' => $user['id'] ?? null,
            'user_email' => $user['email'] ?? null,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            'timestamp' => time(),
        ], $context);

        self::info("Authentication event: {$event}", $context);
    }

    /**
     * Log security events
     */
    public static function logSecurity(string $event, array $context = []): void
    {
        $context = array_merge([
            'event' => $event,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            'timestamp' => time(),
            'severity' => 'high',
        ], $context);

        self::warning("Security event: {$event}", $context);
    }

    /**
     * Log performance metrics
     */
    public static function logPerformance(string $operation, float $executionTime, array $context = []): void
    {
        $context = array_merge([
            'operation' => $operation,
            'execution_time' => $executionTime,
            'memory_usage' => memory_get_usage(true),
            'memory_peak' => memory_get_peak_usage(true),
            'timestamp' => time(),
        ], $context);

        if ($executionTime > 1.0) {
            self::warning("Slow operation: {$operation}", $context);
        } else {
            self::debug("Performance: {$operation}", $context);
        }
    }

    /**
     * Log errors with stack trace
     */
    public static function logError(\Throwable $exception, array $context = []): void
    {
        $context = array_merge([
            'exception' => get_class($exception),
            'message' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'trace' => $exception->getTraceAsString(),
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
        ], $context);

        self::error("Exception: " . $exception->getMessage(), $context);
    }

    /**
     * Log HTTP requests
     */
    public static function logRequest(string $method, string $uri, int $statusCode, float $executionTime = 0): void
    {
        $context = [
            'method' => $method,
            'uri' => $uri,
            'status_code' => $statusCode,
            'execution_time' => $executionTime,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
        ];

        if ($statusCode >= 400) {
            self::warning("HTTP request: {$method} {$uri} - {$statusCode}", $context);
        } else {
            self::info("HTTP request: {$method} {$uri} - {$statusCode}", $context);
        }
    }

    /**
     * Get log statistics
     */
    public static function getStats(): array
    {
        $instance = self::getInstance();
        $logPath = $instance->logPath;

        $stats = [
            'log_path' => $logPath,
            'log_driver' => $instance->config->env('LOG_DRIVER', 'file'),
            'log_level' => $instance->config->env('LOG_LEVEL', 'debug'),
            'total_files' => 0,
            'total_size' => 0,
            'oldest_file' => null,
            'newest_file' => null,
        ];

        if (is_dir($logPath)) {
            $files = glob($logPath . '*.log');
            $stats['total_files'] = count($files);

            if (!empty($files)) {
                $stats['total_size'] = array_sum(array_map('filesize', $files));
                $stats['oldest_file'] = min($files);
                $stats['newest_file'] = max($files);
            }
        }

        return $stats;
    }

    /**
     * Clean old log files
     */
    public static function cleanLogs(int $daysToKeep = 30): int
    {
        $instance = self::getInstance();
        $logPath = $instance->logPath;
        $cutoffTime = time() - ($daysToKeep * 24 * 60 * 60);
        $cleaned = 0;

        if (is_dir($logPath)) {
            $files = glob($logPath . '*.log');
            foreach ($files as $file) {
                if (filemtime($file) < $cutoffTime) {
                    if (unlink($file)) {
                        $cleaned++;
                    }
                }
            }
        }

        return $cleaned;
    }

    /**
     * Get recent log entries
     */
    public static function getRecentLogs(int $lines = 100): array
    {
        $instance = self::getInstance();
        $logPath = $instance->logPath;
        $logFile = $logPath . date('Y-m-d') . '.log';

        if (!file_exists($logFile)) {
            return [];
        }

        $content = file_get_contents($logFile);
        $logLines = explode("\n", $content);
        $logLines = array_filter($logLines);

        return array_slice($logLines, -$lines);
    }

    /**
     * Search logs
     */
    public static function searchLogs(string $query, int $days = 7): array
    {
        $instance = self::getInstance();
        $logPath = $instance->logPath;
        $results = [];

        for ($i = 0; $i < $days; $i++) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $logFile = $logPath . $date . '.log';

            if (file_exists($logFile)) {
                $content = file_get_contents($logFile);
                $lines = explode("\n", $content);

                foreach ($lines as $line) {
                    if (stripos($line, $query) !== false) {
                        $results[] = [
                            'date' => $date,
                            'line' => $line,
                        ];
                    }
                }
            }
        }

        return $results;
    }

    /**
     * Create a custom logger channel
     */
    public static function channel(string $name): MonologLogger
    {
        $instance = self::getInstance();
        $logger = new MonologLogger($name);

        // Add processors
        $logger->pushProcessor(new UidProcessor());
        $logger->pushProcessor(new WebProcessor());
        $logger->pushProcessor(new MemoryProcessor());

        // Add file handler for this channel
        $stream = new StreamHandler(
            $instance->logPath . $name . '.log',
            $instance->getLogLevel($instance->config->env('LOG_LEVEL', 'debug'))
        );

        $formatter = new LineFormatter(
            "[%datetime%] %channel%.%level_name%: %message% %context% %extra%\n",
            'Y-m-d H:i:s',
            true,
            true
        );

        $stream->setFormatter($formatter);
        $logger->pushHandler($stream);

        return $logger;
    }
}
