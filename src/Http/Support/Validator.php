<?php

declare(strict_types=1);

namespace App\Http\Support;

use App\Http\Controllers\Controller;

/**
 * Clase Validator que utiliza el sistema de validación del Controller
 * 
 * Esta clase proporciona una interfaz compatible con Laravel para el sistema
 * de validación existente en el Controller.
 */
class Validator
{
    protected array $data;
    protected array $rules;
    protected array $messages;
    protected array $errors = [];
    protected array $validated = [];

    public function __construct(array $data, array $rules, array $messages = [])
    {
        $this->data = $data;
        $this->rules = $rules;
        $this->messages = $messages;
        
        // Validar automáticamente al crear la instancia
        $this->validate();
    }

    /**
     * Valida los datos usando el sistema del Controller
     */
    public function validate(): bool
    {
        try {
            // Crear una instancia temporal del Controller para usar su sistema de validación
            $controller = new class extends Controller {
                public function validateData(array $data, array $rules): array
                {
                    return parent::validateData($data, $rules);
                }
            };

            $this->errors = $controller->validateData($this->data, $this->rules);
            
            if (empty($this->errors)) {
                $this->validated = $this->data;
                return true;
            }

            return false;
        } catch (\Exception $e) {
            $this->errors = ['general' => [$e->getMessage()]];
            return false;
        }
    }

    /**
     * Verifica si la validación falló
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
     * Obtiene los errores de validación
     */
    public function errors(): \App\Http\Support\MessageBag
    {
        return new MessageBag($this->errors);
    }

    /**
     * Obtiene los datos validados
     */
    public function validated(): array
    {
        return $this->validated;
    }

    /**
     * Obtiene un valor específico de los datos validados
     */
    public function get(string $key, $default = null)
    {
        return $this->validated[$key] ?? $default;
    }

    /**
     * Obtiene todos los datos
     */
    public function all(): array
    {
        return $this->data;
    }

    /**
     * Obtiene solo los campos especificados
     */
    public function only(array $keys): array
    {
        return array_intersect_key($this->data, array_flip($keys));
    }

    /**
     * Obtiene todos los datos excepto los especificados
     */
    public function except(array $keys): array
    {
        return array_diff_key($this->data, array_flip($keys));
    }

    /**
     * Obtiene un valor específico de los datos originales
     */
    public function input(string $key, $default = null)
    {
        return $this->data[$key] ?? $default;
    }

    /**
     * Verifica si existe un campo en los datos
     */
    public function has(string $key): bool
    {
        return array_key_exists($key, $this->data);
    }

    /**
     * Obtiene las reglas de validación
     */
    public function getRules(): array
    {
        return $this->rules;
    }

    /**
     * Obtiene los mensajes personalizados
     */
    public function getMessages(): array
    {
        return $this->messages;
    }
}
