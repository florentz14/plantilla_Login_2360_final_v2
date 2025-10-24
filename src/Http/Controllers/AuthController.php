<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Auditoria;
use App\Models\Sesion;
use App\Models\ConfiguracionUsuario;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Core\Hashing\Hash;
use App\Http\Core\Session;
use App\Http\Core\Container;
use App\Http\Enums\UserLevel;
use Exception;

/**
 * Controlador para la autenticación
 * 
 * Maneja todas las operaciones relacionadas con la autenticación de usuarios:
 * - Login y logout
 * - Registro de usuarios
 * - Recuperación de contraseñas
 * - Verificación de email
 * - Gestión de sesiones
 */
class AuthController extends Controller
{
    /**
     * Muestra el formulario de login
     * 
     * @return void
     */
    public function showLogin(): void
    {
        error_log('=== SHOW LOGIN METHOD CALLED ===');
        error_log('User authenticated: ' . ($this->isAuthenticated() ? 'YES' : 'NO'));
        
        // Verificar si ya está autenticado
        $this->redirectIfAuthenticated();

        error_log('Rendering login view...');
        $this->view('pages/auth/login', [
            'errors' => $this->session->get(Session::VALIDATION_ERRORS_KEY, []),
            'old' => $this->session->get(Session::OLD_INPUT_KEY, [])
        ]);
    }

    /**
     * Procesa el formulario de login
     * 
     * @return void
     */
    public function login(): void
    {
        error_log('=== LOGIN METHOD CALLED ===');
        error_log('POST data: ' . print_r($_POST, true));
        
        try {
            // Validar datos de entrada
            error_log('Creating LoginRequest...');
            $request = new LoginRequest();
            error_log('Validating data...');
            if (!$request->validateData($_POST)) {
                error_log('Validation failed: ' . print_r($request->errorsArray(), true));
                $this->withErrors($request->errorsArray());
                $this->withInput($request->allInput());
                $this->redirect('/login');
                return;
            }
            error_log('Validation passed!');

            $data = $request->validated();
            $email = $data['email'];
            $password = $data['password'];
            $remember = $data['remember'] ?? false;
            
            error_log('Data extracted - Email: ' . $email . ', Remember: ' . ($remember ? 'YES' : 'NO'));

            // Buscar usuario por email
            error_log('Searching for user with email: ' . $email);
            $user = User::where('email', $email)->first();
            //dd($user);

            if (!$user) {
                error_log('User not found for email: ' . $email);
                $this->logFailedLogin($email, 'Usuario no encontrado');
                $this->flash('error', 'Credenciales inválidas');
                $this->withInput(['email' => $email]);
                $this->redirect('/login');
                return;
            }
            
            error_log('User found: ' . $user->nombre . ' (ID: ' . $user->id . ')');

            // Verificar si el usuario está activo
            if (!$user->activo) {
                $this->logFailedLogin($email, 'Usuario inactivo');
                $this->flash('error', 'Tu cuenta está desactivada. Contacta al administrador.');
                $this->redirect('/login');
                return;
            }

            // Verificar si el usuario está bloqueado
            if ($user->bloqueado_hasta && strtotime($user->bloqueado_hasta) > time()) {
                $this->logFailedLogin($email, 'Usuario bloqueado');
                $this->flash('error', 'Tu cuenta está temporalmente bloqueada. Intenta más tarde.');
                $this->redirect('/login');
                return;
            }

            // Verificar contraseña
            error_log('Verifying password...');
            if (!password_verify($password, $user->password)) {
                error_log('Password verification failed');
                $this->handleFailedLogin($user);
                $this->flash('error', 'Credenciales inválidas');
                $this->withInput(['email' => $email]);
                $this->redirect('/login');
                return;
            }
            
            error_log('Password verification successful');

            // Login exitoso
            error_log('=== LOGIN SUCCESSFUL ===');
            error_log('User: ' . $user->email);
            
            $this->handleSuccessfulLogin($user, $remember);
            
            // Verificar que la sesión se creó correctamente
            error_log('Session ID after handleSuccessfulLogin: ' . session_id());
            error_log('auth_user exists in session: ' . (isset($_SESSION['auth_user']) ? 'YES' : 'NO'));
            error_log('Session keys: ' . implode(', ', array_keys($_SESSION)));
            
            // IMPORTANTE: Escribir la sesión antes de redirigir
            session_write_close();
            
            // Redirigir al dashboard usando header directo
            error_log('=== REDIRECTING TO DASHBOARD ===');
            header('Location: /dashboard', true, 302);
            exit();
            
        } catch (Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Muestra el formulario de registro
     * 
     * @return void
     */
    public function showRegister(): void
    {
        // Verificar si ya está autenticado
        $this->redirectIfAuthenticated();

        $this->view('pages/auth/register', [
            'errors' => $this->session->get(Session::ERRORS_KEY, []),
            'old' => $this->session->get(Session::OLD_INPUT_KEY, [])
        ]);
    }

    /**
     * Procesa el formulario de registro
     * 
     * @return void
     */
    public function register(): void
    {
        try {
            // DEBUG: Log de datos recibidos
            error_log('=== DEBUG REGISTRO BACKEND ===');
            error_log('Datos POST recibidos: ' . json_encode($_POST, JSON_PRETTY_PRINT));
            error_log('Método HTTP: ' . $_SERVER['REQUEST_METHOD']);
            error_log('URI: ' . $_SERVER['REQUEST_URI']);
            
            // Validar datos de entrada
            $request = new RegisterRequest();
            if (!$request->validateData($_POST)) {
                error_log('❌ Validación falló: ' . json_encode($request->errorsArray()));
                $this->withErrors($request->errorsArray());
                $this->withInput($request->allInput());
                $this->redirect('/register');
                return;
            }
            
            error_log('✅ Validación exitosa');

            $data = $request->validated();
            error_log('Datos validados: ' . json_encode($data, JSON_PRETTY_PRINT));

            // Crear el usuario
            error_log('Intentando crear usuario...');
            
            // Procesar campos opcionales - convertir strings vacíos a null
            $telefono = !empty($data['telefono']) ? $data['telefono'] : null;
            $fecha_nac = !empty($data['fecha_nac']) ? $data['fecha_nac'] : null;
            $sexo = !empty($data['sexo']) ? $data['sexo'] : null;
            $estado_civil = !empty($data['estado_civil']) ? $data['estado_civil'] : null;
            
            error_log("Campos procesados - telefono: '$telefono', fecha_nac: '$fecha_nac', sexo: '$sexo', estado_civil: '$estado_civil'");
            
            $user = User::create([
                'nombre' => $data['nombre'],
                'apellido' => $data['apellido'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'telefono' => $telefono,
                'fecha_nac' => $fecha_nac,
                'sexo' => $sexo,
                'estado_civil' => $estado_civil,
                'ocupacion' => !empty($data['ocupacion']) ? $data['ocupacion'] : null,
                'empresa' => !empty($data['empresa']) ? $data['empresa'] : null,
                'telefono_alternativo' => !empty($data['telefono_alternativo']) ? $data['telefono_alternativo'] : null,
                'nivel' => UserLevel::BASIC->value, // Nivel por defecto (1)
                'activo' => 1,
                'email_verificado' => 0,
                'timezone' => 'America/Santo_Domingo',
                'idioma' => 'es',
                'intentos_fallidos' => 0,
                'doble_factor_activo' => 0,
                'fecha_registro' => date('Y-m-d H:i:s'),
                'fecha_actualizacion' => date('Y-m-d H:i:s')
            ]);

            if (!$user) {
                error_log('❌ Error: Usuario no creado');
                $this->flash('error', 'Error al crear la cuenta. Intenta nuevamente.');
                $this->redirect('/register');
                return;
            }
            
            error_log('✅ Usuario creado exitosamente con ID: ' . $user->id);

            // Asignar rol por defecto al usuario
            $user->assignRole('Básico');

            // Crear configuración por defecto
            ConfiguracionUsuario::obtenerOcrear($user->id);

            // Crear registro de auditoría
            $this->createAuditLog('user_registered', [
                'tabla' => 'usuarios',
                'registro_id' => $user->id,
                'datos_nuevos' => $user->toArray()
            ]);

            // Enviar email de verificación (opcional)
            // $this->sendVerificationEmail($user);

            // Login automático después del registro
            $this->handleSuccessfulLogin($user, false);
            
            // IMPORTANTE: Escribir la sesión antes de redirigir
            session_write_close();
            
            // Redirigir al dashboard con parámetro para mostrar SweetAlert
            header('Location: /dashboard?from=register', true, 302);
            exit();
            
        } catch (Exception $e) {
            error_log('Error en registro: ' . $e->getMessage());
            $this->handleException($e);
        }
    }

    /**
     * Muestra el formulario de recuperación de contraseña
     * 
     * @return void
     */
    public function showForgotPassword(): void
    {
        // Verificar si ya está autenticado
        $this->redirectIfAuthenticated();

        $this->view('auth/forgot-password', [
            'errors' => $this->session->get(Session::ERRORS_KEY, []),
            'old' => $this->session->get(Session::OLD_INPUT_KEY, []),
            'success' => $this->getFlash('success'),
            'error' => $this->getFlash('error')
        ]);
    }

    /**
     * Procesa el formulario de recuperación de contraseña
     * 
     * @return void
     */
    public function forgotPassword(): void
    {
        $email = $_POST['email'] ?? '';
        
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->withErrors(['email' => 'El correo electrónico es requerido y debe ser válido']);
            $this->withInput(['email' => $email]);
            $this->redirect('/forgot-password');
        }

        // Aquí iría la lógica para enviar el correo de recuperación
        // Por ahora simulamos el envío exitoso
        
        $this->flash('success', 'Hemos enviado un enlace de restablecimiento a tu correo electrónico.');
        $this->redirect('/forgot-password');
    }

    /**
     * Muestra el formulario de restablecimiento de contraseña
     * 
     * @param string $token Token de restablecimiento
     * @return void
     */
    public function showResetPassword(string $token): void
    {
        // Verificar si ya está autenticado
        $this->redirectIfAuthenticated();

        // Aquí iría la verificación del token
        // Por ahora asumimos que es válido
        
        $this->view('auth/reset-password', [
            'token' => $token,
            'errors' => $this->session->get(Session::ERRORS_KEY, []),
            'error' => $this->getFlash('error')
        ]);
    }

    /**
     * Procesa el formulario de restablecimiento de contraseña
     * 
     * @return void
     */
    public function resetPassword(): void
    {
        $token = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $passwordConfirmation = $_POST['password_confirmation'] ?? '';

        $errors = [];

        if (empty($password) || strlen($password) < 6) {
            $errors['password'] = 'La contraseña debe tener al menos 6 caracteres';
        }

        if ($password !== $passwordConfirmation) {
            $errors['password_confirmation'] = 'Las contraseñas no coinciden';
        }

        if (!empty($errors)) {
            $this->withErrors($errors);
            $this->redirect('/reset-password/' . $token);
        }

        // Aquí iría la lógica para restablecer la contraseña
        // Por ahora simulamos el restablecimiento exitoso
        
        $this->flash('success', 'Contraseña restablecida exitosamente. Ya puedes iniciar sesión.');
        $this->redirect('/login');
    }

    /**
     * Cierra la sesión del usuario
     * 
     * @return void
     */
    public function logout(): void
    {
        try {
            $userData = $this->user();
            
            if ($userData && is_array($userData) && isset($userData['id'])) {
                // Obtener el usuario completo de la base de datos
                $user = User::find($userData['id']);
                
                if ($user) {
                    // Registrar logout en auditoría
                    $this->createAuditLog('user_logout', [
                        'tabla' => 'usuarios',
                        'registro_id' => $user->id,
                        'datos_nuevos' => ['logout_time' => date('Y-m-d H:i:s')]
                    ]);

                    // Actualizar última actividad del usuario
                    $user->forceUpdate([
                        'ultimo_login' => null,
                        'ip_ultimo_login' => null
                    ]);

                    // Cerrar sesión en la base de datos
                    $this->closeUserSession($user->id);
                }
            }

            // Destruir sesión
            $this->session->destroy();
            
            // Mostrar vista de logout con redirección automática
            $this->view('pages/auth/logout');
            
        } catch (Exception $e) {
            // Aún así destruir la sesión local
            $this->session->destroy();
            
            // Mostrar vista de logout incluso si hay error
            $this->view('pages/auth/logout');
        }
    }

    /**
     * Muestra el dashboard del usuario autenticado
     * 
     * @return void
     */
    public function dashboard(): void
    {
        // Verificar autenticación
        $this->requireAuth();

        $user = $this->getUser();
        
        // Verificar si viene de registro (para SweetAlert)
        $fromRegister = isset($_GET['from']) && $_GET['from'] === 'register';
        
        $this->view('pages/dashboard/default', [
            'user' => $user
        ]);
    }

    // ==========================================
    // API METHODS
    // ==========================================

    /**
     * API Login
     * 
     * @return void
     */
    public function apiLogin(): void
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        if ($email === 'admin@example.com' && $password === 'password') {
            $token = $this->generateApiToken();
            
            $this->session->set(Session::USER_ID_KEY, 1);
            $this->session->set(Session::USER_EMAIL_KEY, $email);
            $this->session->set('user', [
                'id' => 1,
                'email' => $email,
                'name' => 'Administrador'
            ]);
            
            $this->jsonResponse([
                'success' => true,
                'message' => 'Login exitoso',
                'data' => [
                    'user' => [
                        'id' => 1,
                        'email' => $email,
                        'name' => 'Administrador'
                    ],
                    'token' => $token,
                    'token_type' => 'Bearer',
                    'expires_in' => 3600
                ]
            ]);
        } else {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Credenciales inválidas',
                'errors' => [
                    'email' => ['Las credenciales proporcionadas son incorrectas']
                ]
            ], 401);
        }
    }

    /**
     * API Register
     * 
     * @return void
     */
    public function apiRegister(): void
    {
        $nombre = $_POST['nombre'] ?? '';
        $apellido = $_POST['apellido'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $passwordConfirmation = $_POST['password_confirmation'] ?? '';

        $errors = [];

        // Validaciones básicas
        if (empty($nombre)) {
            $errors['nombre'] = ['El nombre es requerido'];
        }

        if (empty($apellido)) {
            $errors['apellido'] = ['El apellido es requerido'];
        }

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = ['El correo electrónico es requerido y debe ser válido'];
        }

        if (empty($password) || strlen($password) < 6) {
            $errors['password'] = ['La contraseña debe tener al menos 6 caracteres'];
        }

        if ($password !== $passwordConfirmation) {
            $errors['password_confirmation'] = ['Las contraseñas no coinciden'];
        }

        if (!empty($errors)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $errors
            ], 422);
        }

        // Simular creación de usuario
        $token = $this->generateApiToken();
        
        $this->jsonResponse([
            'success' => true,
            'message' => 'Usuario registrado exitosamente',
            'data' => [
                'user' => [
                    'id' => 2,
                    'nombre' => $nombre,
                    'apellido' => $apellido,
                    'email' => $email,
                    'nombre_completo' => $nombre . ' ' . $apellido
                ],
                'token' => $token,
                'token_type' => 'Bearer',
                'expires_in' => 3600
            ]
        ], 201);
    }

    /**
     * API Logout
     * 
     * @return void
     */
    public function apiLogout(): void
    {
        $this->session->destroy();
        
        $this->jsonResponse([
            'success' => true,
            'message' => 'Sesión cerrada exitosamente'
        ]);
    }

    /**
     * API Refresh Token
     * 
     * @return void
     */
    public function apiRefresh(): void
    {
        $newToken = $this->generateApiToken();
        
        $this->jsonResponse([
            'success' => true,
            'message' => 'Token actualizado',
            'data' => [
                'token' => $newToken,
                'token_type' => 'Bearer',
                'expires_in' => 3600
            ]
        ]);
    }

    /**
     * API Forgot Password
     * 
     * @return void
     */
    public function apiForgotPassword(): void
    {
        $email = $_POST['email'] ?? '';
        
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => [
                    'email' => ['El correo electrónico es requerido y debe ser válido']
                ]
            ], 422);
        }

        // Simular envío de correo
        $this->jsonResponse([
            'success' => true,
            'message' => 'Hemos enviado un enlace de restablecimiento a tu correo electrónico'
        ]);
    }

    /**
     * API Reset Password
     * 
     * @return void
     */
    public function apiResetPassword(): void
    {
        $token = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $passwordConfirmation = $_POST['password_confirmation'] ?? '';

        $errors = [];

        if (empty($password) || strlen($password) < 6) {
            $errors['password'] = ['La contraseña debe tener al menos 6 caracteres'];
        }

        if ($password !== $passwordConfirmation) {
            $errors['password_confirmation'] = ['Las contraseñas no coinciden'];
        }

        if (!empty($errors)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $errors
            ], 422);
        }

        $this->jsonResponse([
            'success' => true,
            'message' => 'Contraseña restablecida exitosamente'
        ]);
    }

    /**
     * API Get Current User
     * 
     * @return void
     */
    public function apiGetCurrentUser(): void
    {
        $user = $this->getUser();
        
        if (!$user) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Usuario no autenticado'
            ], 401);
        }

        $this->jsonResponse([
            'success' => true,
            'data' => [
                'user' => $user
            ]
        ]);
    }

    /**
     * API Update Current User
     * 
     * @return void
     */
    public function apiUpdateCurrentUser(): void
    {
        $user = $this->getUser();
        
        if (!$user) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Usuario no autenticado'
            ], 401);
        }

        $nombre = $_POST['nombre'] ?? $user['nombre'] ?? '';
        $apellido = $_POST['apellido'] ?? $user['apellido'] ?? '';
        $email = $_POST['email'] ?? $user['email'] ?? '';

        // Simular actualización
        $this->jsonResponse([
            'success' => true,
            'message' => 'Usuario actualizado exitosamente',
            'data' => [
                'user' => [
                    'id' => $user['id'],
                    'nombre' => $nombre,
                    'apellido' => $apellido,
                    'email' => $email,
                    'nombre_completo' => $nombre . ' ' . $apellido
                ]
            ]
        ]);
    }

    /**
     * API Change Password
     * 
     * @return void
     */
    public function apiChangePassword(): void
    {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $newPasswordConfirmation = $_POST['new_password_confirmation'] ?? '';

        $errors = [];

        if (empty($currentPassword)) {
            $errors['current_password'] = ['La contraseña actual es requerida'];
        }

        if (empty($newPassword) || strlen($newPassword) < 6) {
            $errors['new_password'] = ['La nueva contraseña debe tener al menos 6 caracteres'];
        }

        if ($newPassword !== $newPasswordConfirmation) {
            $errors['new_password_confirmation'] = ['Las contraseñas no coinciden'];
        }

        if (!empty($errors)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $errors
            ], 422);
        }

        $this->jsonResponse([
            'success' => true,
            'message' => 'Contraseña cambiada exitosamente'
        ]);
    }

    /**
     * API Dashboard
     * 
     * @return void
     */
    public function apiDashboard(): void
    {
        $user = $this->getUser();
        
        if (!$user) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Usuario no autenticado'
            ], 401);
        }

        $this->jsonResponse([
            'success' => true,
            'data' => [
                'user' => $user,
                'stats' => [
                    'total_logins' => 15,
                    'last_login' => date('Y-m-d H:i:s'),
                    'account_created' => '2024-01-01'
                ]
            ]
        ]);
    }

    /**
     * API Health Check
     * 
     * @return void
     */
    public function apiHealthCheck(): void
    {
        $this->jsonResponse([
            'success' => true,
            'message' => 'API is healthy',
            'data' => [
                'status' => 'ok',
                'timestamp' => date('Y-m-d H:i:s'),
                'version' => '1.0.0'
            ]
        ]);
    }

    /**
     * Genera un token API
     * 
     * @return string
     */
    private function generateApiToken(): string
    {
        return 'api_token_' . bin2hex(random_bytes(32));
    }

    /**
     * Envía una respuesta JSON
     * 
     * @param array $data Datos de la respuesta
     * @param int $statusCode Código de estado HTTP
     * @return void
     */
    protected function jsonResponse(array $data = [], int $status = 200, array $headers = []): never
    {
        http_response_code($status);
        header('Content-Type: application/json');
        
        // Set additional headers if provided
        foreach ($headers as $name => $value) {
            header("$name: $value");
        }
        
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }


    // ==========================================
    // MÉTODOS AUXILIARES PRIVADOS
    // ==========================================

    /**
     * Maneja un login exitoso
     * 
     * @param User $user
     * @param bool $remember
     * @return void
     */
    private function handleSuccessfulLogin(User $user, bool $remember = false): void
    {
        error_log('Starting handleSuccessfulLogin for user: ' . $user->email);
        
        // Actualizar información de login
        $user->forceUpdate([
            'ultimo_login' => date('Y-m-d H:i:s'),
            'ip_ultimo_login' => $this->getClientIp(),
            'intentos_fallidos' => 0,
            'bloqueado_hasta' => null
        ]);
        error_log('User info updated successfully');

        // Crear sesión
        $this->createUserSession($user, $remember);
        error_log('User session created successfully');

        // Registrar en auditoría
        $this->createAuditLog('user_login', [
            'tabla' => 'usuarios',
            'registro_id' => $user->id,
            'datos_nuevos' => [
                'login_time' => date('Y-m-d H:i:s'),
                'ip_address' => $this->getClientIp(),
                'remember' => $remember
            ]
        ]);

        $this->flash('success', '¡Bienvenido de nuevo, ' . $user->nombre . '!');
        // No redirigir aquí, dejar que el método que llama maneje la redirección
    }

    /**
     * Maneja un login fallido
     * 
     * @param User $user
     * @return void
     */
    private function handleFailedLogin(User $user): void
    {
        $intentos = $user->intentos_fallidos + 1;
        $maxIntentos = 5; // Configurar según necesidades
        $bloqueoMinutos = 30; // Configurar según necesidades

        $updateData = ['intentos_fallidos' => $intentos];

        // Bloquear usuario si excede intentos
        if ($intentos >= $maxIntentos) {
            $updateData['bloqueado_hasta'] = date('Y-m-d H:i:s', time() + ($bloqueoMinutos * 60));
        }

        $user->forceUpdate($updateData);

        // Registrar intento fallido
        $this->logFailedLogin($user->email, 'Contraseña incorrecta');
    }

    /**
     * Registra un intento de login fallido
     * 
     * @param string $email
     * @param string $reason
     * @return void
     */
    private function logFailedLogin(string $email, string $reason): void
    {
        $this->createAuditLog('login_failed', [
            'tabla' => 'usuarios',
            'datos_nuevos' => [
                'email' => $email,
                'reason' => $reason,
                'ip_address' => $this->getClientIp(),
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
                'timestamp' => date('Y-m-d H:i:s')
            ]
        ]);
    }

    /**
     * Crea una sesión de usuario
     * 
     * @param User $user
     * @param bool $remember
     * @return void
     */
    private function createUserSession(User $user, bool $remember = false): void
    {
        // Obtener el rol principal del usuario (manejar errores)
        $roleName = 'Usuario';
        $userRoles = [];
        $userPermissions = [];
        
        try {
            // Obtener el rol principal del usuario
            $primaryRole = $user->roles()->first();
            $roleName = $primaryRole ? $primaryRole->nombre : 'Usuario';
            error_log('Primary role found: ' . $roleName);
            
            // Obtener todos los roles del usuario
            $userRoles = $user->roles()->pluck('nombre')->toArray();
            error_log('User roles: ' . implode(', ', $userRoles));
            
            // Obtener todos los permisos del usuario (directos + a través de roles)
            $userPermissions = $user->getAllPermissions()->pluck('nombre')->toArray();
            error_log('User permissions: ' . implode(', ', $userPermissions));
            
        } catch (Exception $e) {
            // Si hay error con roles/permisos, usar valores por defecto
            error_log('Error getting user roles/permissions: ' . $e->getMessage());
            error_log('Stack trace: ' . $e->getTraceAsString());
            $roleName = 'Usuario';
            $userRoles = [];
            $userPermissions = [];
        }
        
        // Configurar datos de sesión
        error_log('🔵 Setting session data for user: ' . $user->email);
        
        $this->session->set(Session::USER_ID_KEY, $user->id);
        $this->session->set(Session::USER_EMAIL_KEY, $user->email);
        $this->session->set(Session::AUTH_KEY, [
            'id' => $user->id,
            'nombre' => $user->nombre,
            'apellido' => $user->apellido,
            'email' => $user->email,
            'nivel' => $user->nivel,
            'role' => $roleName,
            'roles' => $userRoles,
            'permissions' => $userPermissions,
            'avatar' => $user->avatar_url, // Ahora debería funcionar correctamente
            'activo' => $user->activo,
            'email_verificado' => $user->email_verificado
        ]);
        
        error_log('✅ Session data set via Session class');
        error_log('🔍 Verifying auth_user key: ' . ($this->session->has(Session::AUTH_KEY) ? 'EXISTS' : 'NOT FOUND'));

        // Configurar tiempo de sesión
        if ($remember) {
            $this->session->set('remember_me', true);
            // Extender tiempo de sesión para "recordar"
            $this->session->set('session_expires', time() + (30 * 24 * 60 * 60)); // 30 días
        } else {
            $this->session->set('session_expires', time() + (2 * 60 * 60)); // 2 horas
        }

        // Registrar sesión en base de datos
        Sesion::create([
            'usuario_id' => $user->id,
            'session_id' => $this->session->getId(),
            'ip_address' => $this->getClientIp(),
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'activa' => true,
            'fecha_inicio' => date('Y-m-d H:i:s'),
            'fecha_expiracion' => $remember ? 
                date('Y-m-d H:i:s', time() + (30 * 24 * 60 * 60)) : 
                date('Y-m-d H:i:s', time() + (2 * 60 * 60))
        ]);
    }

    /**
     * Cierra la sesión de un usuario
     * 
     * @param int $userId
     * @return void
     */
    private function closeUserSession(int $userId): void
    {
        try {
            // Por ahora, solo logueamos el logout
            // TODO: Implementar actualización de sesiones en base de datos
            error_log("User {$userId} logged out at " . date('Y-m-d H:i:s'));
        } catch (Exception $e) {
            // Si hay error, no es crítico para el logout
            error_log("Error closing user session: " . $e->getMessage());
        }
    }

    /**
     * Obtiene la IP del cliente
     * 
     * @return string
     */
    private function getClientIp(): string
    {
        $ipKeys = ['HTTP_CF_CONNECTING_IP', 'HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
        
        foreach ($ipKeys as $key) {
            if (!empty($_SERVER[$key])) {
                $ip = $_SERVER[$key];
                if (strpos($ip, ',') !== false) {
                    $ip = trim(explode(',', $ip)[0]);
                }
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
            }
        }
        
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

}
