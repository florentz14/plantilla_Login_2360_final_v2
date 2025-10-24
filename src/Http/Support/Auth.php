<?php

namespace App\Http\Support;

use PDO;
use App\Http\Core\Session;
use App\Http\Support\Database;

class Auth
{
    private static $user = null;

    // Use the same session key as AuthController
    private static $sessionKey = 'user';


    /**
     * Get the authenticated user
     */
    public static function user()
    {
        if (self::$user !== null) {
            return self::$user;
        }

        // Use Session class to get user data
        $session = Session::getInstance();
        if ($session->isLoggedIn()) {
            self::$user = $session->user();
            return self::$user;
        }

        return null;
    }

    /**
     * Attempt to authenticate a user
     * 
     * @param array $credentials Array containing 'email' and 'password'
     * @return bool True if authentication was successful, false otherwise
     */
    public static function attempt(array $credentials): bool
    {
        // Enhanced console logging
        $log = function ($message) {
            $timestamp = date('Y-m-d H:i:s');
            $formattedMessage = "[$timestamp] $message\n";

            // Log to console when running from command line
            if (php_sapi_name() === 'cli') {
                echo $formattedMessage;
            }

            // Also log to PHP error log
            error_log($formattedMessage);

            // Try to log to a file as well
            $logFile = __DIR__ . '/../../../storage/logs/auth_debug.log';
            $logDir = dirname($logFile);

            try {
                if (!is_dir($logDir)) {
                    mkdir($logDir, 0777, true);
                }
                file_put_contents($logFile, $formattedMessage, FILE_APPEND);
            } catch (\Exception $e) {
                // If file logging fails, just continue
                error_log('Failed to write to log file: ' . $e->getMessage());
            }
        };

        $log('========================================');
        $log('Auth::attempt - Starting authentication');
        $log('Credentials: ' . json_encode($credentials));

        // Validate credentials
        if (empty($credentials['email']) || empty($credentials['password'])) {
            $log('Auth::attempt - Missing email or password');
            return false;
        }

        // Get database instance
        try {
            $db = Database::getInstance();
            $log('Database connection established');

            // Test the connection using Database method
            $db->select('SELECT 1 as test');
            $log('Database connection test successful');
        } catch (\Exception $e) {
            $log('Database connection failed: ' . $e->getMessage());
            $log('Error in: ' . $e->getFile() . ' on line ' . $e->getLine());
            return false;
        }

        try {
            // Use Model class to find user
            $log('Looking up user with Model class');
            $userModel = \App\Models\User::findByEmail($credentials['email']);

            if (!$userModel) {
                $log('Auth::attempt - User not found: ' . $credentials['email']);
                return false;
            }

            // Convert model to array for compatibility
            $user = $userModel->getAttributes();

            // Log basic user info (without sensitive data)
            $userInfo = array_diff_key($user, array_flip(['password', 'token_recuperacion', 'secret_2fa', 'codigos_recuperacion']));
            $log('User found in database: ' . json_encode($userInfo));

            // Check if account is active and email is verified
            if (!($user['activo'] ?? 1) || !($user['email_verificado'] ?? 0)) {
                $log('Auth::attempt - Account is inactive or email not verified: ' . $credentials['email']);
                $log('Account status - activo: ' . ($user['activo'] ?? 'not set') . ', email_verificado: ' . ($user['email_verificado'] ?? 'not set'));
                return false;
            }

            // Verify password
            if (!password_verify($credentials['password'], $user['password'])) {
                $log('Auth::attempt - Password verification failed for: ' . $credentials['email']);
                return false;
            }

            $log('Password verified successfully');

            // Remove sensitive data before storing in session
            unset($user['password']);

            // Add full name for convenience
            $user['nombre_completo'] = trim(implode(' ', array_filter([
                $user['nombre'] ?? '',
                $user['apellido_paterno'] ?? '',
                $user['apellido_materno'] ?? ''
            ])));

            // Log the user in
            self::login($user);

            // Log successful login
            error_log('Auth::attempt - Authentication successful for user ID: ' . $user['id']);

            return true;
        } catch (\PDOException $e) {
            error_log('Auth::attempt - Database error: ' . $e->getMessage());
            return false;
        } catch (\Exception $e) {
            error_log('Auth::attempt - Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Log a user in
     * 
     * @param array|object $user User data from database
     * @return bool
     */
    public static function login($user): bool
    {
        // Ensure we have an array
        $user = (array)$user;

        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Prepare user data for session
        $userData = [
            'id'       => $user['id'] ?? null,
            'email'    => $user['email'] ?? null,
            'nombre'   => $user['nombre'] ?? '',
            'nivel'    => $user['nivel'] ?? 1,
            'activo'   => $user['activo'] ?? 1,
            'loggedIn' => true,
            'last_activity' => time()
        ];

        // Add additional fields if they exist
        $optionalFields = [
            'apellido_paterno',
            'apellido_materno',
            'segundo_nombre',
            'departamento',
            'cargo',
            'avatar',
            'ultimo_acceso'
        ];

        foreach ($optionalFields as $field) {
            if (isset($user[$field])) {
                $userData[$field] = $user[$field];
            }
        }

        // Add full name for convenience
        $userData['nombre_completo'] = trim(implode(' ', array_filter([
            $userData['nombre'] ?? '',
            $userData['segundo_nombre'] ?? '',
            $userData['apellido_paterno'] ?? '',
            $userData['apellido_materno'] ?? ''
        ])));

        // Use Session class to store user data
        $session = Session::getInstance();
        $session->login($userData);

        // Store user data in static property
        self::$user = $userData;

        // Set security-related session data
        $session->setMany([
            'last_activity' => time(),
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
        ]);

        // Regenerate session ID to prevent session fixation (disabled for debugging)
        // $session->regenerate(true);

        // Log successful login
        error_log('Auth::login - User logged in: ' . $userData['email'] . ' (ID: ' . $userData['id'] . ')');

        return true;
    }

    /**
     * Log the user out
     */
    public static function logout(): void
    {
        // Use Session class to logout
        $session = Session::getInstance();
        $session->logout();

        // Clear the user data
        self::$user = null;
    }

    /**
     * Increment failed login attempts and lock account if needed
     */
    private static function incrementFailedAttempts(int $userId, int $currentAttempts): void
    {
        $maxAttempts = 5;
        $lockoutMinutes = 30;
        $newAttempts = $currentAttempts + 1;
        $blockedUntil = null;

        // Lock account if max attempts reached
        if ($newAttempts >= $maxAttempts) {
            $blockedUntil = date('Y-m-d H:i:s', strtotime("+{$lockoutMinutes} minutes"));
        }

        $db = Database::getInstance();
        $db->update('usuarios', [
            'intentos_fallidos' => $newAttempts,
            'bloqueado_hasta' => $blockedUntil,
            'fecha_actualizacion' => date('Y-m-d H:i:s')
        ], ['id' => $userId]);
    }

    /**
     * Reset failed login attempts on successful login
     */
    private static function resetFailedAttempts(int $userId): void
    {
        $db = Database::getInstance();
        $db->update('usuarios', [
            'intentos_fallidos' => 0,
            'bloqueado_hasta' => null,
            'fecha_actualizacion' => date('Y-m-d H:i:s')
        ], ['id' => $userId]);
    }


    /**
     * Validate user credentials
     * 
     * @param array $credentials Array containing 'email' and 'password'
     * @return array|false Returns user data if valid, false otherwise
     */
    private static function validateCredentials(array $credentials)
    {
        if (empty($credentials['email']) || empty($credentials['password'])) {
            return false;
        }

        try {
            // Get database instance
            $db = Database::getInstance();

            // Use Database selectOne method for better performance
            $user = $db->selectOne("
                SELECT id, nombre, apellido_paterno, apellido_materno, email, password, 
                       nivel, activo, fecha_creacion, ultimo_acceso
                FROM usuarios 
                WHERE email = :email 
                AND activo = 1
                LIMIT 1
            ", ['email' => $credentials['email']]);

            // Verify password
            if ($user && password_verify($credentials['password'], $user['password'])) {
                // Remove sensitive data before returning
                unset($user['password']);

                // Add full name for convenience
                $user['nombre_completo'] = trim(
                    $user['nombre'] . ' ' .
                        ($user['apellido_paterno'] ?? '') . ' ' .
                        ($user['apellido_materno'] ?? '')
                );

                return $user;
            }

            return false;
        } catch (\Exception $e) {
            // Log the error
            error_log('Database error in Auth::validateCredentials: ' . $e->getMessage());
            return false;
        }
    }

    // ============================================================================
    // CONVENIENCE METHODS
    // ============================================================================

    /**
     * Check if user is authenticated
     *
     * @return bool
     */
    public static function check(): bool
    {
        return self::user() !== null;
    }

    /**
     * Check if user is a guest (not authenticated)
     *
     * @return bool
     */
    public static function guest(): bool
    {
        return !self::check();
    }

    /**
     * Get the authenticated user's ID
     *
     * @return int|null
     */
    public static function id(): ?int
    {
        $user = self::user();
        return $user ? (int)$user['id'] : null;
    }

    /**
     * Get the authenticated user's email
     *
     * @return string|null
     */
    public static function email(): ?string
    {
        $user = self::user();
        return $user ? $user['email'] : null;
    }

    /**
     * Get the authenticated user's name
     *
     * @return string|null
     */
    public static function name(): ?string
    {
        $user = self::user();
        return $user ? $user['nombre_completo'] : null;
    }

    /**
     * Check if user has specific level
     *
     * @param string $level
     * @return bool
     */
    public static function hasLevel(string $level): bool
    {
        $user = self::user();
        return $user && isset($user['nivel']) && $user['nivel'] === $level;
    }

    /**
     * Check if user is admin
     *
     * @return bool
     */
    public static function isAdmin(): bool
    {
        return self::hasLevel('administrador');
    }

    /**
     * Check if user has specific department
     *
     * @param string $department
     * @return bool
     */
    public static function hasDepartment(string $department): bool
    {
        $user = self::user();
        return $user && $user['departamento'] === $department;
    }

    /**
     * Update user's last access time
     *
     * @return bool
     */
    public static function updateLastAccess(): bool
    {
        $user = self::user();
        if (!$user) {
            return false;
        }

        try {
            $userModel = \App\Models\User::find($user['id']);
            if ($userModel) {
                $userModel->ultimo_acceso = date('Y-m-d H:i:s');
                $userModel->ip_ultimo_acceso = $_SERVER['REMOTE_ADDR'] ?? null;
                $userModel->user_agent_ultimo_acceso = $_SERVER['HTTP_USER_AGENT'] ?? null;

                if ($userModel->save()) {
                    // Update session data
                    $session = Session::getInstance();
                    $session->set('last_activity', time());
                    $session->set('ip_address', $_SERVER['REMOTE_ADDR'] ?? null);
                    $session->set('user_agent', $_SERVER['HTTP_USER_AGENT'] ?? null);
                    return true;
                }
            }
        } catch (\Exception $e) {
            error_log('Error updating last access: ' . $e->getMessage());
        }

        return false;
    }

    /**
     * Get user statistics
     *
     * @return array
     */
    public static function getStats(): array
    {
        try {
            $db = Database::getInstance();
            $stats = $db->getStats();

            return [
                'database_queries' => $stats['queries_executed'],
                'database_time' => $stats['total_execution_time'],
                'slow_queries' => $stats['slow_queries_count'],
                'connection_status' => $stats['connection_status'],
                'auth_queries' => $db->getQueryTime('auth'),
                'user_queries' => $db->getQueryTime('user')
            ];
        } catch (\Exception $e) {
            return [
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Refresh user data from database
     *
     * @return bool
     */
    public static function refresh(): bool
    {
        $user = self::user();
        if (!$user) {
            return false;
        }

        try {
            $userModel = \App\Models\User::find($user['id']);
            if ($userModel) {
                self::login($userModel);
                return true;
            }
        } catch (\Exception $e) {
            error_log('Error refreshing user data: ' . $e->getMessage());
        }

        return false;
    }

    /**
     * Check if user session is valid
     *
     * @return bool
     */
    public static function validateSession(): bool
    {
        $user = self::user();
        if (!$user) {
            return false;
        }

        $session = Session::getInstance();

        // Check if session has expired (24 hours)
        $lastActivity = $session->get('last_activity', 0);
        if (time() - $lastActivity > 86400) {
            self::logout();
            return false;
        }

        // Check IP address (optional security check)
        $sessionIP = $session->get('ip_address');
        $currentIP = $_SERVER['REMOTE_ADDR'] ?? null;
        if ($sessionIP && $sessionIP !== $currentIP) {
            // IP changed, logout for security
            self::logout();
            return false;
        }

        // Update last activity
        $session->set('last_activity', time());
        return true;
    }

    /**
     * Get user login history
     *
     * @param int $limit
     * @return array
     */
    public static function getLoginHistory(int $limit = 10): array
    {
        try {
            $db = Database::getInstance();
            return $db->select("
                SELECT id, email, ultimo_acceso, ip_ultimo_acceso, user_agent_ultimo_acceso
                FROM usuarios 
                WHERE ultimo_acceso IS NOT NULL 
                ORDER BY ultimo_acceso DESC 
                LIMIT :limit
            ", ['limit' => $limit]);
        } catch (\Exception $e) {
            error_log('Error getting login history: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get failed login attempts
     *
     * @param int $limit
     * @return array
     */
    public static function getFailedAttempts(int $limit = 10): array
    {
        try {
            $db = Database::getInstance();
            return $db->select("
                SELECT id, email, intentos_fallidos, bloqueado_hasta, fecha_actualizacion
                FROM usuarios 
                WHERE intentos_fallidos > 0 
                ORDER BY fecha_actualizacion DESC 
                LIMIT :limit
            ", ['limit' => $limit]);
        } catch (\Exception $e) {
            error_log('Error getting failed attempts: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Check if user account is locked
     *
     * @param string $email
     * @return bool
     */
    public static function isAccountLocked(string $email): bool
    {
        try {
            $db = Database::getInstance();
            $user = $db->selectOne("
                SELECT bloqueado_hasta 
                FROM usuarios 
                WHERE email = :email
            ", ['email' => $email]);

            if (!$user || !$user['bloqueado_hasta']) {
                return false;
            }

            return strtotime($user['bloqueado_hasta']) > time();
        } catch (\Exception $e) {
            error_log('Error checking account lock: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Unlock user account
     *
     * @param string $email
     * @return bool
     */
    public static function unlockAccount(string $email): bool
    {
        try {
            $db = Database::getInstance();
            $result = $db->update('usuarios', [
                'intentos_fallidos' => 0,
                'bloqueado_hasta' => null,
                'fecha_actualizacion' => date('Y-m-d H:i:s')
            ], ['email' => $email]);

            return $result > 0;
        } catch (\Exception $e) {
            error_log('Error unlocking account: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get authentication statistics
     *
     * @return array
     */
    public static function getAuthStats(): array
    {
        try {
            $db = Database::getInstance();

            $stats = $db->selectOne("
                SELECT 
                    COUNT(*) as total_users,
                    SUM(CASE WHEN activo = 1 THEN 1 ELSE 0 END) as active_users,
                    SUM(CASE WHEN intentos_fallidos > 0 THEN 1 ELSE 0 END) as locked_accounts,
                    SUM(CASE WHEN ultimo_acceso > DATE_SUB(NOW(), INTERVAL 24 HOUR) THEN 1 ELSE 0 END) as recent_logins
                FROM usuarios
            ");

            return $stats ?: [];
        } catch (\Exception $e) {
            error_log('Error getting auth stats: ' . $e->getMessage());
            return [];
        }
    }

}
