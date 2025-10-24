<?php

declare(strict_types=1);

namespace App\Http\Mail;

/**
 * Clase base para los correos electrónicos del formulario de contacto
 */
class ContactFormMail
{
    /**
     * @var string Dirección de correo del remitente
     */
    protected string $fromEmail;
    
    /**
     * @var string Nombre del remitente
     */
    protected string $fromName;
    
    /**
     * @var string Asunto del correo
     */
    protected string $subject;
    
    /**
     * @var string Contenido del mensaje
     */
    protected string $message;
    
    /**
     * @var array Datos adicionales del formulario
     */
    protected array $formData = [];
    
    /**
     * Constructor
     */
    public function __construct(array $data = [])
    {
        $this->formData = $data;
        $this->initialize();
    }
    
    /**
     * Inicializa las propiedades del correo
     */
    protected function initialize(): void
    {
        $this->fromEmail = $this->formData['email'] ?? '';
        $this->fromName = $this->formData['name'] ?? '';
        $this->subject = $this->formData['subject'] ?? 'Nuevo mensaje del formulario de contacto';
        $this->message = $this->formData['message'] ?? '';
    }
    
    /**
     * Obtiene el asunto del correo
     */
    public function getSubject(): string
    {
        return $this->subject;
    }
    
    /**
     * Obtiene el contenido del mensaje
     */
    public function getMessage(): string
    {
        return $this->message;
    }
    
    /**
     * Obtiene el correo del remitente
     */
    public function getFromEmail(): string
    {
        return $this->fromEmail;
    }
    
    /**
     * Obtiene el nombre del remitente
     */
    public function getFromName(): string
    {
        return $this->fromName;
    }
    
    /**
     * Obtiene los datos del formulario
     */
    public function getFormData(): array
    {
        return $this->formData;
    }
    
    /**
     * Prepara el contenido del correo en formato HTML
     */
    public function toHtml(): string
    {
        $html = "<h2>Nuevo mensaje de contacto</h2>";
        $html .= "<p><strong>Nombre:</strong> " . htmlspecialchars($this->fromName) . "</p>";
        $html .= "<p><strong>Email:</strong> " . htmlspecialchars($this->fromEmail) . "</p>";
        $html .= "<p><strong>Asunto:</strong> " . htmlspecialchars($this->subject) . "</p>";
        $html .= "<p><strong>Mensaje:</strong></p>";
        $html .= "<p>" . nl2br(htmlspecialchars($this->message)) . "</p>";
        
        // Agregar campos adicionales si existen
        $excludedFields = ['name', 'email', 'subject', 'message'];
        $additionalFields = array_diff_key($this->formData, array_flip($excludedFields));
        
        if (!empty($additionalFields)) {
            $html .= "<h3>Información adicional:</h3>";
            $html .= "<ul>";
            foreach ($additionalFields as $key => $value) {
                if (is_array($value)) {
                    $value = implode(', ', $value);
                }
                $html .= "<li><strong>" . htmlspecialchars((string)$key) . ":</strong> " . htmlspecialchars((string)$value) . "</li>";
            }
            $html .= "</ul>";
        }
        
        return $html;
    }
    
    /**
     * Prepara el contenido del correo en formato de texto plano
     */
    public function toText(): string
    {
        $text = "NUEVO MENSAJE DE CONTACTO\n";
        $text .= str_repeat("=", 50) . "\n\n";
        $text .= "Nombre: " . $this->fromName . "\n";
        $text .= "Email: " . $this->fromEmail . "\n";
        $text .= "Asunto: " . $this->subject . "\n\n";
        $text .= "Mensaje:\n" . $this->message . "\n\n";
        
        // Agregar campos adicionales si existen
        $excludedFields = ['name', 'email', 'subject', 'message'];
        $additionalFields = array_diff_key($this->formData, array_flip($excludedFields));
        
        if (!empty($additionalFields)) {
            $text .= "INFORMACIÓN ADICIONAL:\n";
            $text .= str_repeat("-", 30) . "\n";
            foreach ($additionalFields as $key => $value) {
                if (is_array($value)) {
                    $value = implode(', ', $value);
                }
                $text .= "- " . $key . ": " . $value . "\n";
            }
        }
        
        return $text;
    }
}