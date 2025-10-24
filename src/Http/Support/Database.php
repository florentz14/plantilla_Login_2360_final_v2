<?php

namespace App\Http\Support;

use PDO;
use PDOException;
use PDOStatement;
use InvalidArgumentException;
use RuntimeException;
use App\Http\Core\Config;

/**
 * Enhanced Database class with comprehensive functionality
 * Provides connection management, query execution, and transactions
 */
class Database
{
    /**
     * The database connection instance
     *
     * @var Database|null
     */
    private static $instance = null;

    /**
     * PDO connection instance
     *
     * @var PDO
     */
    private $pdo;

    /**
     * Database configuration
     *
     * @var array
     */
    private $config;

    /**
     * Query logger
     *
     * @var array
     */
    private $queryLog = [];

    /**
     * Whether query logging is enabled
     *
     * @var bool
     */
    private $loggingQueries = false;

    /**
     * Database constructor
     * 
     * @param array|null $config Optional database configuration
     * @throws PDOException If connection fails
     */
    public function __construct(?array $config = null)
    {
        $this->config = $config ?? $this->getDefaultConfig();
        $this->connect();
    }

    /**
     * Get default database configuration from config files
     * 
     * @return array
     */
    private function getDefaultConfig(): array
    {
        $config = Config::getInstance();
        $dbConfig = $config->get('database.connections.mysql');

        return [
            'driver' => $dbConfig['driver'] ?? 'mysql',
            'host' => $dbConfig['host'] ?? '127.0.0.1',
            'port' => $dbConfig['port'] ?? 3306,
            'database' => $dbConfig['database'] ?? 'ejercicios_clase20250826',
            'username' => $dbConfig['username'] ?? 'root',
            'password' => $dbConfig['password'] ?? 'root',
            'charset' => $dbConfig['charset'] ?? 'utf8mb4',
            'collation' => $dbConfig['collation'] ?? 'utf8mb4_unicode_ci',
            'prefix' => $dbConfig['prefix'] ?? '',
            'timezone' => $dbConfig['timezone'] ?? null,
            'unix_socket' => $dbConfig['unix_socket'] ?? null,
            'options' => [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
                PDO::ATTR_PERSISTENT => $dbConfig['persistent'] ?? false,
                PDO::ATTR_TIMEOUT => $dbConfig['timeout'] ?? 30,
            ]
        ];
    }

    /**
     * Get the database connection instance
     *
     * @param array|null $config Optional database configuration
     * @return Database
     */
    public static function getInstance(?array $config = null): self
    {
        if (self::$instance === null) {
            self::$instance = new self($config);
        }
        return self::$instance;
    }

    /**
     * Connect to the database
     * 
     * @throws PDOException If connection fails
     */
    private function connect(): void
    {
        $config = $this->config;
        $dsn = "{$config['driver']}:";

        // Build DSN based on available configuration
        if (!empty($config['unix_socket'])) {
            $dsn .= "unix_socket={$config['unix_socket']};";
        } else {
            $dsn .= "host={$config['host']};";
            if (!empty($config['port'])) {
                $dsn .= "port={$config['port']};";
            }
        }

        $dsn .= "dbname={$config['database']};";
        $dsn .= "charset={$config['charset']}";

        try {
            $this->pdo = new PDO(
                $dsn,
                $config['username'],
                $config['password'],
                $config['options']
            );

            // Set additional PDO attributes
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            // Set timezone if specified
            if (isset($config['timezone'])) {
                $this->pdo->exec("SET time_zone='{$config['timezone']}'");
            }

            // Set names and collation
            $this->pdo->exec("SET NAMES '{$config['charset']}' COLLATE '{$config['collation']}'");
        } catch (PDOException $e) {
            throw new PDOException(
                "Database connection failed: " . $e->getMessage(),
                (int)$e->getCode(),
                $e
            );
        }
    }

    /**
     * Get the PDO instance
     * 
     * @return PDO
     */
    public function getPdo(): PDO
    {
        return $this->pdo;
    }

    /**
     * Execute a query and return the statement
     * 
     * @param string $sql
     * @param array $params
     * @return PDOStatement
     */
    public function query(string $sql, array $params = []): PDOStatement
    {
        $startTime = microtime(true);
        $this->logQuery($sql, $params);

        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            $this->updateQueryTime($startTime);
            return $stmt;
        } catch (PDOException $e) {
            $this->updateQueryTime($startTime);
            $this->handleQueryException($e, $sql, $params);
            // This line will never be reached due to handleQueryException throwing
            throw $e;
        }
    }

    // ============================================================================
    // CONVENIENCE METHODS
    // ============================================================================

    /**
     * Execute a SELECT query and return all results
     * 
     * @param string $sql
     * @param array $params
     * @return array
     */
    public function select(string $sql, array $params = []): array
    {
        return $this->query($sql, $params)->fetchAll();
    }

    /**
     * Execute a SELECT query and return the first result
     * 
     * @param string $sql
     * @param array $params
     * @return array|null
     */
    public function selectOne(string $sql, array $params = []): ?array
    {
        $result = $this->query($sql, $params)->fetch();
        return $result ?: null;
    }

    /**
     * Execute an INSERT query and return the insert ID
     * 
     * @param string $sql
     * @param array $params
     * @return string
     */
    public function insert(string $sql, array $params = []): string
    {
        $this->query($sql, $params);
        return $this->lastInsertId();
    }

    /**
     * Execute an UPDATE or DELETE query and return affected rows
     * 
     * @param string $sql
     * @param array $params
     * @return int
     */
    public function update(string $sql, array $params = []): int
    {
        return $this->query($sql, $params)->rowCount();
    }

    /**
     * Execute a DELETE query and return affected rows
     * 
     * @param string $sql
     * @param array $params
     * @return int
     */
    public function delete(string $sql, array $params = []): int
    {
        return $this->query($sql, $params)->rowCount();
    }

    /**
     * Execute a raw query (alias for query method)
     * 
     * @param string $sql
     * @param array $params
     * @return PDOStatement
     */
    public function raw(string $sql, array $params = []): PDOStatement
    {
        return $this->query($sql, $params);
    }

    // ============================================================================
    // TABLE METHODS
    // ============================================================================

    /**
     * Get table information
     * 
     * @param string $table
     * @return array
     */
    public function getTableInfo(string $table): array
    {
        $table = $this->sanitizeTableName($table);
        $sql = "DESCRIBE `{$table}`";
        return $this->select($sql);
    }

    /**
     * Check if table exists
     * 
     * @param string $table
     * @return bool
     */
    public function tableExists(string $table): bool
    {
        $table = $this->sanitizeTableName($table);
        $sql = "SHOW TABLES LIKE '{$table}'";
        $result = $this->selectOne($sql);
        return !empty($result);
    }

    /**
     * Get all table names in the database
     * 
     * @return array
     */
    public function getTables(): array
    {
        $sql = "SHOW TABLES";
        $tables = $this->select($sql);
        return array_values(array_column($tables, 0));
    }

    /**
     * Get table structure
     * 
     * @param string $table
     * @return array
     */
    public function getTableStructure(string $table): array
    {
        $table = $this->sanitizeTableName($table);
        $sql = "SHOW CREATE TABLE `{$table}`";
        $result = $this->selectOne($sql);
        return $result ?: [];
    }

    // ============================================================================
    // LOGGING AND MONITORING
    // ============================================================================

    /**
     * Log a query
     * 
     * @param string $sql
     * @param array $params
     * @return void
     */
    private function logQuery(string $sql, array $params = []): void
    {
        if ($this->loggingQueries) {
            $this->queryLog[] = [
                'query' => $sql,
                'bindings' => $params,
                'time' => microtime(true),
                'execution_time' => 0.0
            ];
        }
    }

    /**
     * Update query execution time in log
     * 
     * @param float $startTime
     * @return void
     */
    private function updateQueryTime(float $startTime): void
    {
        if ($this->loggingQueries && !empty($this->queryLog)) {
            $lastIndex = count($this->queryLog) - 1;
            $this->queryLog[$lastIndex]['execution_time'] = microtime(true) - $startTime;
        }
    }

    /**
     * Handle query exceptions
     * 
     * @param PDOException $e
     * @param string $sql
     * @param array $bindings
     * @throws PDOException
     */
    private function handleQueryException(PDOException $e, string $sql, array $bindings = []): void
    {
        $message = $e->getMessage() . " (SQL: {$this->getQueryWithBindings($sql,$bindings)})";

        throw new PDOException(
            $message,
            (int)$e->getCode(),
            $e
        );
    }

    /**
     * Get the query with bindings
     * 
     * @param string $sql
     * @param array $bindings
     * @return string
     */
    private function getQueryWithBindings(string $sql, array $bindings): string
    {
        if (empty($bindings)) {
            return $sql;
        }

        $query = $sql;

        foreach ($bindings as $key => $value) {
            $query = str_replace(
                is_string($key) ? ":{$key}" : '?',
                is_numeric($value) ? $value : "'{$value}'",
                $query
            );
        }

        return $query;
    }

    /**
     * Begin a transaction
     * 
     * @return bool
     */
    public function beginTransaction(): bool
    {
        return $this->pdo->beginTransaction();
    }

    /**
     * Commit a transaction
     * 
     * @return bool
     */
    public function commit(): bool
    {
        return $this->pdo->commit();
    }

    /**
     * Rollback a transaction
     * 
     * @return bool
     */
    public function rollBack(): bool
    {
        return $this->pdo->rollBack();
    }

    /**
     * Check if a transaction is active
     * 
     * @return bool
     */
    public function inTransaction(): bool
    {
        return $this->pdo->inTransaction();
    }

    /**
     * Get the last insert ID
     * 
     * @param string|null $name
     * @return string
     */
    public function lastInsertId(?string $name = null): string
    {
        return $this->pdo->lastInsertId($name);
    }

    /**
     * Enable query logging
     * 
     * @return void
     */
    public function enableQueryLog(): void
    {
        $this->loggingQueries = true;
    }

    /**
     * Disable query logging
     * 
     * @return void
     */
    public function disableQueryLog(): void
    {
        $this->loggingQueries = false;
    }

    /**
     * Get the query log
     * 
     * @return array
     */
    public function getQueryLog(): array
    {
        return $this->queryLog;
    }

    /**
     * Clear the query log
     * 
     * @return void
     */
    public function flushQueryLog(): void
    {
        $this->queryLog = [];
    }

    /**
     * Get query execution time
     * 
     * @return float
     */
    public function getQueryTime(): float
    {
        if (empty($this->queryLog)) {
            return 0.0;
        }

        $lastQuery = end($this->queryLog);
        return $lastQuery['execution_time'] ?? 0.0;
    }

    /**
     * Get slow queries (over threshold)
     * 
     * @param float $threshold
     * @return array
     */
    public function getSlowQueries(float $threshold = 1.0): array
    {
        return array_filter($this->queryLog, function ($query) use ($threshold) {
            return isset($query['execution_time']) && $query['execution_time'] > $threshold;
        });
    }

    /**
     * Get database statistics
     * 
     * @return array
     */
    public function getStats(): array
    {
        $totalTime = array_sum(array_column($this->queryLog, 'execution_time'));

        return [
            'queries_executed' => count($this->queryLog),
            'total_execution_time' => round($totalTime, 4),
            'average_execution_time' => count($this->queryLog) > 0 ? round($totalTime / count($this->queryLog), 4) : 0,
            'connection_status' => $this->isConnected(),
            'database_name' => $this->getDatabaseName(),
            'driver' => $this->getDriverName(),
            'last_query_time' => $this->getQueryTime(),
            'slow_queries_count' => count($this->getSlowQueries())
        ];
    }

    /**
     * Get the database name
     * 
     * @return string
     */
    public function getDatabaseName(): string
    {
        return $this->config['database'];
    }

    /**
     * Get the table prefix
     * 
     * @return string
     */
    public function getTablePrefix(): string
    {
        return $this->config['prefix'] ?? '';
    }

    /**
     * Quote a string for use in a query
     * 
     * @param string $value
     * @return string
     */
    public function quote(string $value): string
    {
        return $this->pdo->quote($value);
    }

    /**
     * Get the PDO driver name
     * 
     * @return string
     */
    public function getDriverName(): string
    {
        return $this->pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
    }

    /**
     * Get the PDO connection
     * 
     * @return PDO
     */
    public function getConnection(): PDO
    {
        return $this->pdo;
    }

    /**
     * Disconnect from the database
     * 
     * @return void
     */
    public function disconnect(): void
    {
        $this->pdo = null;
        self::$instance = null;
    }

    /**
     * Check if connected to the database
     * 
     * @return bool
     */
    public function isConnected(): bool
    {
        try {
            $this->pdo->query('SELECT 1');
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    // ============================================================================
    // SECURITY AND UTILITIES
    // ============================================================================

    /**
     * Sanitize table name
     * 
     * @param string $table
     * @return string
     */
    private function sanitizeTableName(string $table): string
    {
        return preg_replace('/[^a-zA-Z0-9_]/', '', $table);
    }

    /**
     * Validate SQL for dangerous operations
     * 
     * @param string $sql
     * @return bool
     * @throws InvalidArgumentException
     */
    private function validateSql(string $sql): bool
    {
        $dangerous = ['DROP', 'DELETE', 'TRUNCATE', 'ALTER'];
        $sqlUpper = strtoupper($sql);

        foreach ($dangerous as $keyword) {
            if (strpos($sqlUpper, $keyword) !== false) {
                throw new InvalidArgumentException("Dangerous SQL operation detected: {$keyword}");
            }
        }

        return true;
    }

    /**
     * Build a simple SELECT query for a table
     * 
     * @param string $table
     * @return QueryBuilder
     */
    public function table(string $table): QueryBuilder
    {
        return new QueryBuilder($this, $table);
    }

    /**
     * Execute a transaction with callback
     * 
     * @param callable $callback
     * @return mixed
     * @throws \Exception
     */
    public function transaction(callable $callback)
    {
        $this->beginTransaction();

        try {
            $result = $callback($this);
            $this->commit();
            return $result;
        } catch (\Exception $e) {
            $this->rollBack();
            throw $e;
        }
    }

    /**
     * Get the last error information
     * 
     * @return array
     */
    public function getLastError(): array
    {
        return $this->pdo->errorInfo();
    }

    /**
     * Get the last error code
     * 
     * @return string
     */
    public function getLastErrorCode(): string
    {
        return $this->pdo->errorCode();
    }

    /**
     * Prevent cloning of the instance
     */
    private function __clone() {}

    /**
     * Prevent unserialization of the instance
     */
    public function __wakeup()
    {
        throw new \RuntimeException('Cannot unserialize database connection');
    }
}
