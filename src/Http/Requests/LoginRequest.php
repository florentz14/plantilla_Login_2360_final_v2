<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Support\FormRequest;

/**
 * Clase para validar los datos del formulario de login
 */
class LoginRequest extends FormRequest
{
    /**
     * @var array Reglas de validación
     */
    protected array $rules = [
        'email' => 'required|email|max:100',
        'password' => 'required|min:6|max:255',
        'remember' => 'boolean'
    ];
    
    /**
     * @var array Mensajes de error personalizados
     */
    protected array $messages = [
        'email.required' => 'El correo electrónico es obligatorio',
        'email.email' => 'El correo electrónico no es válido',
        'email.max' => 'El correo electrónico no puede tener más de 100 caracteres',
        'password.required' => 'La contraseña es obligatoria',
        'password.min' => 'La contraseña debe tener al menos 6 caracteres',
        'password.max' => 'La contraseña no puede tener más de 255 caracteres',
        'remember.boolean' => 'El campo recordar debe ser verdadero o falso'
    ];
    
    /**
     * Prepara los datos para la validación
     */
    protected function prepareForValidation(): void
    {
        if (!empty($this->data)) {
            // Limpiar y formatear los datos
            $this->data = array_map('trim', $this->data);
            $this->data['email'] = strtolower($this->data['email'] ?? '');
            $this->data['remember'] = isset($this->data['remember']) ? (bool) $this->data['remember'] : false;
        }
    }
}
