<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Support\FormRequest;

/**
 * Clase para validar los datos del formulario de contacto
 */
class ContactRequest extends FormRequest
{
    /**
     * @var array Reglas de validación
     */
    protected array $rules = [
        'name' => 'required|string|max:100',
        'email' => 'required|email|max:100',
        'subject' => 'required|string|max:200',
        'message' => 'required|string|min:10|max:2000',
        'g-recaptcha-response' => 'required|recaptcha'
    ];
    
    /**
     * @var array Mensajes de error personalizados
     */
    protected array $messages = [
        'name.required' => 'El nombre es obligatorio',
        'name.string' => 'El nombre debe ser un texto',
        'name.max' => 'El nombre no puede tener más de 100 caracteres',
        'email.required' => 'El correo electrónico es obligatorio',
        'email.email' => 'El correo electrónico no es válido',
        'email.max' => 'El correo electrónico no puede tener más de 100 caracteres',
        'subject.required' => 'El asunto es obligatorio',
        'subject.string' => 'El asunto debe ser un texto',
        'subject.max' => 'El asunto no puede tener más de 200 caracteres',
        'message.required' => 'El mensaje es obligatorio',
        'message.string' => 'El mensaje debe ser un texto',
        'message.min' => 'El mensaje debe tener al menos 10 caracteres',
        'message.max' => 'El mensaje no puede tener más de 2000 caracteres',
        'g-recaptcha-response.required' => 'Por favor, completa el captcha',
        'g-recaptcha-response.recaptcha' => 'La verificación del captcha ha fallado'
    ];
    
    /**
     * Prepara los datos para la validación
     */
    protected function prepareForValidation(): void
    {
        // Limpiar y formatear los datos si es necesario
        if (!empty($this->data)) {
            $this->data = array_map('trim', $this->data);
            $this->data = array_map('strip_tags', $this->data);
        }
    }
    
    /**
     * Obtiene los datos validados
     */
    public function getValidatedData(): array
    {
        return $this->validated();
    }
}