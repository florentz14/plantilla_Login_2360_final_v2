<?php

declare(strict_types=1);

namespace App\Http\Support;

use App\Http\Core\Request;

/**
 * Clase base para manejar la validación de formularios
 * 
 * Esta clase proporciona funcionalidad para validar datos de formularios
 * y manejar los mensajes de error asociados usando el sistema de validación
 * integrado del Controller.
 */
abstract class FormRequest
{
    /**
     * @var array Reglas de validación
     */
    protected array $rules = [];
    
    /**
     * @var array Mensajes de error personalizados
     */
    protected array $messages = [];
    
    /**
     * @var array Errores de validación
     */
    protected array $errors = [];
    
    /**
     * @var array Datos validados
     */
    protected array $validated = [];
    
    /**
     * @var array Datos originales
     */
    protected array $data = [];
    
    /**
     * Constructor
     */
    public function __construct()
    {
        $this->prepareForValidation();
    }
    
    /**
     * Prepara los datos antes de la validación
     */
    protected function prepareForValidation(): void
    {
        // Método que puede ser sobrescrito por las clases hijas
    }
    
    /**
     * Obtiene las reglas de validación
     */
    public function rules(): array
    {
        return $this->rules;
    }
    
    /**
     * Obtiene los mensajes de error personalizados
     */
    public function messages(): array
    {
        return $this->messages;
    }
    
    /**
     * Valida los datos de la solicitud
     */
    public function validate(Request $request): bool
    {
        $this->data = $request->all();
        $validator = $this->makeValidator($this->data);
        
        if ($validator->fails()) {
            $this->errors = $validator->errors()->toArray();
            return false;
        }
        
        $this->validated = $validator->validated();
        return true;
    }
    
    /**
     * Valida datos directamente sin Request
     */
    public function validateData(array $data): bool
    {
        $this->data = $data;
        $validator = $this->makeValidator($this->data);
        
        if ($validator->fails()) {
            $this->errors = $validator->errors()->toArray();
            return false;
        }
        
        $this->validated = $validator->validated();
        return true;
    }
    
    /**
     * Crea una instancia del validador
     */
    protected function makeValidator(array $data): Validator
    {
        return validator($data, $this->rules(), $this->messages());
    }
    
    /**
     * Obtiene los datos validados
     */
    public function validated(): array
    {
        return $this->validated;
    }
    
    /**
     * Obtiene los errores de validación
     */
    public function errors(): MessageBag
    {
        return new MessageBag($this->errors);
    }
    
    /**
     * Obtiene los errores como array
     */
    public function errorsArray(): array
    {
        return $this->errors;
    }
    
    /**
     * Verifica si hay errores de validación
     */
    public function fails(): bool
    {
        return !empty($this->errors);
    }
    
    /**
     * Verifica si la validación fue exitosa
     */
    public function passes(): bool
    {
        return empty($this->errors);
    }
    
    /**
     * Obtiene un valor validado por su clave
     */
    public function get(string $key, $default = null)
    {
        return $this->validated[$key] ?? $default;
    }
    
    /**
     * Obtiene todos los datos validados
     */
    public function all(): array
    {
        return $this->validated;
    }
    
    /**
     * Obtiene solo los datos especificados
     */
    public function only(array $keys): array
    {
        return array_intersect_key($this->validated, array_flip($keys));
    }
    
    /**
     * Obtiene todos los datos excepto los especificados
     */
    public function except(array $keys): array
    {
        return array_diff_key($this->validated, array_flip($keys));
    }
    
    /**
     * Obtiene un valor de los datos originales
     */
    public function input(string $key, $default = null)
    {
        return $this->data[$key] ?? $default;
    }
    
    /**
     * Verifica si existe un campo en los datos originales
     */
    public function has(string $key): bool
    {
        return array_key_exists($key, $this->data);
    }
    
    /**
     * Obtiene todos los datos originales
     */
    public function allInput(): array
    {
        return $this->data;
    }
}
