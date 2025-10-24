<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\FormRequest;
use App\Models\User;

/**
 * Clase para validar la actualización del perfil de usuario
 */
class UpdateProfileRequest extends FormRequest
{
    /**
     * @var User Usuario actual
     */
    private User $user;
    
    /**
     * @var array Reglas de validación
     */
    protected array $rules = [
        'name' => 'required|string|max:100',
        'email' => 'required|email|max:100|unique:users,email',
        'current_password' => 'required_with:password|string|current_password',
        'password' => 'nullable|string|min:8|confirmed',
        'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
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
        'email.unique' => 'Este correo electrónico ya está en uso',
        'current_password.required_with' => 'La contraseña actual es obligatoria para cambiar la contraseña',
        'current_password.string' => 'La contraseña actual debe ser un texto',
        'current_password.current_password' => 'La contraseña actual es incorrecta',
        'password.string' => 'La nueva contraseña debe ser un texto',
        'password.min' => 'La nueva contraseña debe tener al menos 8 caracteres',
        'password.confirmed' => 'La confirmación de la contraseña no coincide',
        'avatar.image' => 'El archivo debe ser una imagen',
        'avatar.mimes' => 'El archivo debe ser de tipo: jpeg, png, jpg o gif',
        'avatar.max' => 'La imagen no puede pesar más de 2MB'
    ];
    
    /**
     * Constructor
     */
    public function __construct(User $user, array $data = [])
    {
        $this->user = $user;
        parent::__construct($data);
    }
    
    /**
     * Prepara los datos para la validación
     */
    protected function prepareForValidation(): void
    {
        // Si el correo no ha cambiado, ignorar la regla unique
        if (isset($this->data['email']) && $this->user->email === $this->data['email']) {
            $this->rules['email'] = 'required|email|max:100';
        }
        
        // Si no se proporciona una nueva contraseña, no es necesario validar la actual
        if (empty($this->data['password'])) {
            unset($this->rules['current_password']);
            unset($this->data['current_password']);
        }
        
        // Limpiar los datos
        $this->data = array_map('trim', $this->data);
        $this->data = array_map('strip_tags', $this->data);
    }
    
    /**
     * Obtiene los datos validados para la actualización
     */
    public function getValidatedData(): array
    {
        $data = $this->validated();
        
        // Eliminar campos que no se deben actualizar directamente
        unset($data['current_password']);
        
        // Si se proporciona una nueva contraseña, hashearla
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        } else {
            unset($data['password']);
        }
        
        return $data;
    }
    
    /**
     * Obtiene los datos del avatar si se ha subido uno
     */
    public function getAvatarData(): ?array
    {
        if (isset($this->data['avatar']) && is_uploaded_file($this->data['avatar']['tmp_name'])) {
            return [
                'name' => $this->data['avatar']['name'],
                'type' => $this->data['avatar']['type'],
                'tmp_name' => $this->data['avatar']['tmp_name'],
                'error' => $this->data['avatar']['error'],
                'size' => $this->data['avatar']['size']
            ];
        }
        
        return null;
    }
}