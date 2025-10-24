<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Support\FormRequest;

/**
 * Clase para validar los datos del formulario de registro
 */
class RegisterRequest extends FormRequest
{
    /**
     * @var array Reglas de validación
     */
    protected array $rules = [
        'nombre' => 'required|min:2|max:50',
        'apellido' => 'required|min:2|max:50',
        'email' => 'required|email|max:100|unique:usuarios,email',
        'password' => 'required|min:8|max:255|confirmed',
        'telefono' => 'nullable|min:10|max:15',
        'fecha_nac' => 'nullable|date_format:Y-m-d|before:today',
        'sexo' => 'nullable|in:M,F,O',
        'estado_civil' => 'nullable|in:soltero,casado,divorciado,viudo,union_libre',
        'ocupacion' => 'nullable|max:100',
        'empresa' => 'nullable|max:100',
        'telefono_alternativo' => 'nullable|min:10|max:15',
        'terms' => 'required|accepted'
    ];
    
    /**
     * @var array Mensajes de error personalizados
     */
    protected array $messages = [
        'nombre.required' => 'El nombre es obligatorio',
        'nombre.min' => 'El nombre debe tener al menos 2 caracteres',
        'nombre.max' => 'El nombre no puede tener más de 50 caracteres',
        'apellido.required' => 'El apellido es obligatorio',
        'apellido.min' => 'El apellido debe tener al menos 2 caracteres',
        'apellido.max' => 'El apellido no puede tener más de 50 caracteres',
        'email.required' => 'El correo electrónico es obligatorio',
        'email.email' => 'El correo electrónico no es válido',
        'email.max' => 'El correo electrónico no puede tener más de 100 caracteres',
        'email.unique' => 'Este correo electrónico ya está registrado',
        'password.required' => 'La contraseña es obligatoria',
        'password.min' => 'La contraseña debe tener al menos 8 caracteres',
        'password.max' => 'La contraseña no puede tener más de 255 caracteres',
        'password.confirmed' => 'Las contraseñas no coinciden',
        'telefono.min' => 'El teléfono debe tener al menos 10 caracteres',
        'telefono.max' => 'El teléfono no puede tener más de 15 caracteres',
        'fecha_nac.date' => 'La fecha de nacimiento debe ser una fecha válida',
        'fecha_nac.before' => 'La fecha de nacimiento debe ser anterior a hoy',
        'sexo.in' => 'El sexo debe ser M, F u O',
        'estado_civil.in' => 'El estado civil no es válido',
        'ocupacion.max' => 'La ocupación no puede tener más de 100 caracteres',
        'empresa.max' => 'La empresa no puede tener más de 100 caracteres',
        'telefono_alternativo.min' => 'El teléfono alternativo debe tener al menos 10 caracteres',
        'telefono_alternativo.max' => 'El teléfono alternativo no puede tener más de 15 caracteres',
        'terms.required' => 'Debes aceptar los términos y condiciones',
        'terms.accepted' => 'Debes aceptar los términos y condiciones'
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
            $this->data['nombre'] = ucwords(strtolower($this->data['nombre'] ?? ''));
            $this->data['apellido'] = ucwords(strtolower($this->data['apellido'] ?? ''));
            $this->data['terms'] = isset($this->data['terms']) ? (bool) $this->data['terms'] : false;
        }
    }
}
