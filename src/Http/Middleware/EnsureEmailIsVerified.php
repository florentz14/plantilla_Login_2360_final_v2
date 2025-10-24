<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use App\Models\User;
use App\Http\Core\Response as CoreResponse;

class EnsureEmailIsVerified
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
        // Obtener el usuario autenticado
        $user = $request->getAttribute('user');
        
        // Si no hay usuario autenticado, redirigir al login
        if (!$user) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'No autenticado',
                'error_code' => 'UNAUTHENTICATED'
            ], 401);
        }
        
        // Verificar si el correo electrónico está verificado
        if (!$user->email_verified_at) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Tu dirección de correo electrónico no ha sido verificada',
                'error_code' => 'EMAIL_NOT_VERIFIED',
                'resend_verification_url' => '/api/email/verification/resend'
            ], 403);
        }
        
        // Continuar con la solicitud si el correo está verificado
        return $handler->handle($request);
    }
    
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
