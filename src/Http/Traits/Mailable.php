<?php

declare(strict_types=1);

namespace App\Http\Traits;

use App\Helpers\Mailer\Mailer;
use Exception;

/**
 * Trait Mailable
 * 
 * Proporciona funcionalidades de envío de correos para controladores
 */
trait Mailable
{
    /**
     * Envía un correo de notificación
     *
     * @param string $to Email destinatario
     * @param string $subject Asunto
     * @param string $body Cuerpo del mensaje
     * @param string $name Nombre del destinatario
     * @param array $attachments Archivos adjuntos
     * @return bool
     */
    protected function sendNotificationEmail(string $to, string $subject, string $body, string $name = '', array $attachments = []): bool
    {
        try {
            $mailer = Mailer::create();
            
            $mailer->to($to, $name)
                   ->subject($subject)
                   ->body($body, true);

            foreach ($attachments as $attachment) {
                if (is_array($attachment)) {
                    $mailer->attach($attachment['path'], $attachment['name'] ?? '');
                } else {
                    $mailer->attach($attachment);
                }
            }

            return $mailer->send();
        } catch (Exception $e) {
            error_log('Email notification error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Envía correo de bienvenida a nuevo usuario
     *
     * @param array $user Datos del usuario
     * @param string $password Contraseña temporal
     * @return bool
     */
    protected function sendWelcomeEmail(array $user, string $password = ''): bool
    {
        try {
            $subject = 'Bienvenido a ' . env('APP_NAME', 'Nuestra Plataforma');
            $body = $this->generateWelcomeEmailBody($user, $password);

            return $this->sendNotificationEmail(
                $user['email'],
                $subject,
                $body,
                $user['nombre'] . ' ' . $user['apellido']
            );
        } catch (Exception $e) {
            error_log('Welcome email error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Envía correo de confirmación de registro
     *
     * @param array $user Datos del usuario
     * @param string $verificationToken Token de verificación
     * @return bool
     */
    protected function sendRegistrationConfirmationEmail(array $user, string $verificationToken): bool
    {
        try {
            $subject = 'Confirma tu registro - ' . env('APP_NAME', 'Nuestra Plataforma');
            $body = $this->generateRegistrationConfirmationEmailBody($user, $verificationToken);

            return $this->sendNotificationEmail(
                $user['email'],
                $subject,
                $body,
                $user['nombre'] . ' ' . $user['apellido']
            );
        } catch (Exception $e) {
            error_log('Registration confirmation email error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Envía correo de restablecimiento de contraseña
     *
     * @param array $user Datos del usuario
     * @param string $resetToken Token de restablecimiento
     * @return bool
     */
    protected function sendPasswordResetEmail(array $user, string $resetToken): bool
    {
        try {
            $subject = 'Restablece tu contraseña - ' . env('APP_NAME', 'Nuestra Plataforma');
            $body = $this->generatePasswordResetEmailBody($user, $resetToken);

            return $this->sendNotificationEmail(
                $user['email'],
                $subject,
                $body,
                $user['nombre'] . ' ' . $user['apellido']
            );
        } catch (Exception $e) {
            error_log('Password reset email error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Envía correo de notificación de contacto
     *
     * @param array $contactMessage Datos del mensaje de contacto
     * @param array $adminEmails Emails de administradores
     * @return bool
     */
    protected function sendContactNotificationEmail(array $contactMessage, array $adminEmails = []): bool
    {
        try {
            if (empty($adminEmails)) {
                $adminEmails = $this->getAdminEmails();
            }

            $subject = 'Nuevo mensaje de contacto - ' . $contactMessage['subject'];
            $body = $this->generateContactNotificationEmailBody($contactMessage);

            $success = true;
            foreach ($adminEmails as $email) {
                $result = $this->sendNotificationEmail(
                    $email,
                    $subject,
                    $body,
                    'Administrador'
                );
                $success = $success && $result;
            }

            return $success;
        } catch (Exception $e) {
            error_log('Contact notification email error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Envía correo de confirmación de mensaje de contacto
     *
     * @param array $contactMessage Datos del mensaje de contacto
     * @return bool
     */
    protected function sendContactConfirmationEmail(array $contactMessage): bool
    {
        try {
            $subject = 'Confirmación de mensaje recibido - ' . env('APP_NAME', 'Nuestra Plataforma');
            $body = $this->generateContactConfirmationEmailBody($contactMessage);

            return $this->sendNotificationEmail(
                $contactMessage['email'],
                $subject,
                $body,
                $contactMessage['name']
            );
        } catch (Exception $e) {
            error_log('Contact confirmation email error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Envía correo de notificación de auditoría
     *
     * @param array $auditLog Datos del log de auditoría
     * @param array $adminEmails Emails de administradores
     * @return bool
     */
    protected function sendAuditNotificationEmail(array $auditLog, array $adminEmails = []): bool
    {
        try {
            if (empty($adminEmails)) {
                $adminEmails = $this->getAdminEmails();
            }

            $subject = 'Alerta de Auditoría - ' . $auditLog['accion'];
            $body = $this->generateAuditNotificationEmailBody($auditLog);

            $success = true;
            foreach ($adminEmails as $email) {
                $result = $this->sendNotificationEmail(
                    $email,
                    $subject,
                    $body,
                    'Administrador'
                );
                $success = $success && $result;
            }

            return $success;
        } catch (Exception $e) {
            error_log('Audit notification email error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtiene emails de administradores
     *
     * @return array
     */
    protected function getAdminEmails(): array
    {
        try {
            return \App\Models\User::where('activo', true)
                ->whereIn('nivel', ['administrador', 'super_admin'])
                ->pluck('email')
                ->toArray();
        } catch (Exception $e) {
            return [env('MAIL_FROM_ADDRESS', 'admin@example.com')];
        }
    }

    /**
     * Genera el cuerpo del email de bienvenida
     *
     * @param array $user
     * @param string $password
     * @return string
     */
    private function generateWelcomeEmailBody(array $user, string $password = ''): string
    {
        $appName = env('APP_NAME', 'Nuestra Plataforma');
        $loginUrl = url('/login');

        $body = "
        <h2>¡Bienvenido a {$appName}!</h2>
        <p>Hola {$user['nombre']} {$user['apellido']},</p>
        <p>Tu cuenta ha sido creada exitosamente. A continuación tienes los detalles de acceso:</p>
        <ul>
            <li><strong>Email:</strong> {$user['email']}</li>
            <li><strong>Nivel:</strong> {$user['nivel']}</li>";

        if (!empty($password)) {
            $body .= "<li><strong>Contraseña temporal:</strong> {$password}</li>";
        }

        $body .= "</ul>
        <p>Puedes acceder a tu cuenta haciendo clic en el siguiente enlace:</p>
        <p><a href='{$loginUrl}' style='background-color: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Iniciar Sesión</a></p>
        <p>Por seguridad, te recomendamos cambiar tu contraseña en tu primer acceso.</p>
        <p>Si tienes alguna pregunta, no dudes en contactarnos.</p>
        <p>Saludos,<br>El equipo de {$appName}</p>";

        return $body;
    }

    /**
     * Genera el cuerpo del email de confirmación de registro
     *
     * @param array $user
     * @param string $verificationToken
     * @return string
     */
    private function generateRegistrationConfirmationEmailBody(array $user, string $verificationToken): string
    {
        $appName = env('APP_NAME', 'Nuestra Plataforma');
        $verificationUrl = url('/verify-email?token=' . $verificationToken);

        $body = "
        <h2>Confirma tu registro en {$appName}</h2>
        <p>Hola {$user['nombre']} {$user['apellido']},</p>
        <p>Gracias por registrarte en nuestra plataforma. Para completar tu registro, necesitas verificar tu dirección de email.</p>
        <p>Haz clic en el siguiente enlace para verificar tu cuenta:</p>
        <p><a href='{$verificationUrl}' style='background-color: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Verificar Email</a></p>
        <p>Si el enlace no funciona, copia y pega la siguiente URL en tu navegador:</p>
        <p>{$verificationUrl}</p>
        <p>Este enlace expirará en 24 horas.</p>
        <p>Si no creaste esta cuenta, puedes ignorar este email.</p>
        <p>Saludos,<br>El equipo de {$appName}</p>";

        return $body;
    }

    /**
     * Genera el cuerpo del email de restablecimiento de contraseña
     *
     * @param array $user
     * @param string $resetToken
     * @return string
     */
    private function generatePasswordResetEmailBody(array $user, string $resetToken): string
    {
        $appName = env('APP_NAME', 'Nuestra Plataforma');
        $resetUrl = url('/reset-password?token=' . $resetToken);

        $body = "
        <h2>Restablece tu contraseña en {$appName}</h2>
        <p>Hola {$user['nombre']} {$user['apellido']},</p>
        <p>Recibimos una solicitud para restablecer la contraseña de tu cuenta.</p>
        <p>Haz clic en el siguiente enlace para crear una nueva contraseña:</p>
        <p><a href='{$resetUrl}' style='background-color: #dc3545; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Restablecer Contraseña</a></p>
        <p>Si el enlace no funciona, copia y pega la siguiente URL en tu navegador:</p>
        <p>{$resetUrl}</p>
        <p>Este enlace expirará en 1 hora.</p>
        <p>Si no solicitaste este restablecimiento, puedes ignorar este email.</p>
        <p>Saludos,<br>El equipo de {$appName}</p>";

        return $body;
    }

    /**
     * Genera el cuerpo del email de notificación de contacto
     *
     * @param array $contactMessage
     * @return string
     */
    private function generateContactNotificationEmailBody(array $contactMessage): string
    {
        $appName = env('APP_NAME', 'Nuestra Plataforma');

        $body = "
        <h2>Nuevo mensaje de contacto recibido</h2>
        <p>Se ha recibido un nuevo mensaje de contacto en {$appName}:</p>
        <div style='background-color: #f8f9fa; padding: 15px; border-left: 4px solid #007bff; margin: 15px 0;'>
            <p><strong>Nombre:</strong> {$contactMessage['name']}</p>
            <p><strong>Email:</strong> {$contactMessage['email']}</p>
            <p><strong>Teléfono:</strong> " . ($contactMessage['phone'] ?? 'No proporcionado') . "</p>
            <p><strong>Asunto:</strong> {$contactMessage['subject']}</p>
            <p><strong>Tipo:</strong> {$contactMessage['message_type']}</p>
            <p><strong>Prioridad:</strong> {$contactMessage['priority']}</p>
            <p><strong>Mensaje:</strong></p>
            <div style='background-color: white; padding: 10px; border: 1px solid #dee2e6; border-radius: 3px;'>
                " . nl2br(htmlspecialchars($contactMessage['message'])) . "
            </div>
        </div>
        <p>Puedes responder directamente a este email o acceder al panel de administración para gestionar el mensaje.</p>
        <p>Saludos,<br>Sistema de {$appName}</p>";

        return $body;
    }

    /**
     * Genera el cuerpo del email de confirmación de contacto
     *
     * @param array $contactMessage
     * @return string
     */
    private function generateContactConfirmationEmailBody(array $contactMessage): string
    {
        $appName = env('APP_NAME', 'Nuestra Plataforma');

        $body = "
        <h2>Mensaje recibido - {$appName}</h2>
        <p>Hola {$contactMessage['name']},</p>
        <p>Hemos recibido tu mensaje y te responderemos lo antes posible.</p>
        <div style='background-color: #f8f9fa; padding: 15px; border-left: 4px solid #28a745; margin: 15px 0;'>
            <p><strong>Asunto:</strong> {$contactMessage['subject']}</p>
            <p><strong>Fecha:</strong> " . date('d/m/Y H:i:s') . "</p>
            <p><strong>Número de referencia:</strong> #{$contactMessage['id']}</p>
        </div>
        <p>Gracias por contactarnos. Nuestro equipo revisará tu mensaje y te responderá en un plazo máximo de 24 horas.</p>
        <p>Saludos,<br>El equipo de {$appName}</p>";

        return $body;
    }

    /**
     * Genera el cuerpo del email de notificación de auditoría
     *
     * @param array $auditLog
     * @return string
     */
    private function generateAuditNotificationEmailBody(array $auditLog): string
    {
        $appName = env('APP_NAME', 'Nuestra Plataforma');

        $body = "
        <h2>Alerta de Auditoría - {$appName}</h2>
        <p>Se ha registrado una actividad importante en el sistema:</p>
        <div style='background-color: #f8f9fa; padding: 15px; border-left: 4px solid #ffc107; margin: 15px 0;'>
            <p><strong>Acción:</strong> {$auditLog['accion']}</p>
            <p><strong>Usuario:</strong> " . ($auditLog['usuario'] ?? 'Sistema') . "</p>
            <p><strong>Tabla:</strong> {$auditLog['tabla']}</p>
            <p><strong>Registro ID:</strong> {$auditLog['registro_id']}</p>
            <p><strong>IP:</strong> {$auditLog['ip_address']}</p>
            <p><strong>Fecha:</strong> {$auditLog['created_at']}</p>
        </div>
        <p>Revisa el panel de administración para más detalles.</p>
        <p>Saludos,<br>Sistema de Auditoría de {$appName}</p>";

        return $body;
    }
}
