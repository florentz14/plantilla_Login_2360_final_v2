<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use App\Models\User;
use App\Models\Sesion;
use App\Http\Core\Response as CoreResponse;

class AuthMiddleware
{
    /**
     * Handle an incoming request
     *
     * @param Request $request
     * @param RequestHandler $handler
     * @return Response
     */
    public function __invoke(Request $request, RequestHandler $handler): Response
    {
        // Obtener el token de autorización del encabezado
        $authHeader = $request->getHeaderLine('Authorization');
        
        // Verificar si el encabezado de autorización está presente
        if (empty($authHeader) || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Token de autenticación no proporcionado',
                'error_code' => 'UNAUTHENTICATED'
            ], 401);
        }
        
        $token = $matches[1];
        
        try {
            // Verificar y decodificar el token JWT
            $decoded = $this->verifyToken($token);
            
            // Obtener el usuario autenticado
            $user = User::find($decoded->user_id);
            
            if (!$user) {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => 'Usuario no encontrado',
                    'error_code' => 'USER_NOT_FOUND'
                ], 401);
            }
            
            // Verificar si el usuario está activo
            if (!$user->activo) {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => 'Tu cuenta ha sido desactivada',
                    'error_code' => 'ACCOUNT_DISABLED'
                ], 403);
            }
            
            // Verificar si la sesión es válida
            $session = Sesion::getCurrentSession($token);
            if (!$session || $session->isExpired()) {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => 'La sesión ha expirado',
                    'error_code' => 'SESSION_EXPIRED'
                ], 401);
            }
            
            // Actualizar la última actividad de la sesión
            $session->touchActivity();
            
            // Adjuntar el usuario autenticado a la solicitud
            $request = $request->withAttribute('user', $user);
            
            // Continuar con la solicitud
            return $handler->handle($request);
            
        } catch (\Exception $e) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Token inválido o expirado',
                'error' => $e->getMessage(),
                'error_code' => 'INVALID_TOKEN'
            ], 401);
        }
    }
    
    /**
     * Verifica y decodifica un token JWT
     * 
     * @param string $token
     * @return object
     * @throws \Exception Si el token es inválido o ha expirado
     */
    private function verifyToken(string $token): object
    {
        // Aquí iría la lógica para verificar el token JWT
        // Por ejemplo, usando firebase/php-jwt o similar
        
        // Ejemplo básico (debes implementar la lógica real según tu sistema de autenticación)
        $secretKey = $_ENV['JWT_SECRET'] ?? 'your-secret-key';
        
        try {
            $decoded = \Firebase\JWT\JWT::decode($token, $secretKey, ['HS256']);
            return $decoded;
        } catch (\Firebase\JWT\ExpiredException $e) {
            throw new \Exception('El token ha expirado');
        } catch (\Exception $e) {
            throw new \Exception('Token inválido');
        }
    }
    
   // use App\Http\Core\Response;
    
    /**
     * Crea una respuesta JSON
     * 
     * @param array $data
     * @param int $status
     * @return never
     */
    private function jsonResponse(array $data, int $status = 200): never
    {
        CoreResponse::json($data, $status);
        exit; // Aseguramos que el script termine después de enviar la respuesta
    }
}
