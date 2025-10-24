<?php

declare(strict_types=1);

namespace App\Http\Support;

/**
 * Clase MessageBag para manejar mensajes de error de validación
 * 
 * Proporciona una interfaz compatible con Laravel para el manejo de errores.
 */
class MessageBag
{
    protected array $messages = [];

    public function __construct(array $messages = [])
    {
        $this->messages = $messages;
    }

    /**
     * Obtiene todos los mensajes
     */
    public function all(): array
    {
        return $this->messages;
    }

    /**
     * Obtiene los mensajes como array plano
     */
    public function toArray(): array
    {
        return $this->messages;
    }

    /**
     * Obtiene los mensajes de un campo específico
     */
    public function get(string $key, array $default = []): array
    {
        return $this->messages[$key] ?? $default;
    }

    /**
     * Obtiene el primer mensaje de un campo
     */
    public function first(string $key, string $default = ''): string
    {
        $messages = $this->get($key);
        return $messages[0] ?? $default;
    }

    /**
     * Verifica si hay mensajes para un campo
     */
    public function has(string $key): bool
    {
        return !empty($this->messages[$key]);
    }

    /**
     * Verifica si hay algún mensaje
     */
    public function any(): bool
    {
        return !empty($this->messages);
    }

    /**
     * Obtiene todos los mensajes como array plano
     */
    public function flatten(): array
    {
        $flattened = [];
        foreach ($this->messages as $field => $messages) {
            foreach ($messages as $message) {
                $flattened[] = $message;
            }
        }
        return $flattened;
    }

    /**
     * Obtiene todos los mensajes como string
     */
    public function implode(string $separator = ' '): string
    {
        return implode($separator, $this->flatten());
    }

    /**
     * Obtiene el número de mensajes
     */
    public function count(): int
    {
        return count($this->flatten());
    }

    /**
     * Verifica si está vacío
     */
    public function isEmpty(): bool
    {
        return empty($this->messages);
    }

    /**
     * Verifica si no está vacío
     */
    public function isNotEmpty(): bool
    {
        return !$this->isEmpty();
    }

    /**
     * Obtiene los campos que tienen errores
     */
    public function keys(): array
    {
        return array_keys($this->messages);
    }

    /**
     * Obtiene los mensajes como JSON
     */
    public function toJson(int $options = 0): string
    {
        return json_encode($this->messages, $options);
    }

    /**
     * Convierte a string
     */
    public function __toString(): string
    {
        return $this->implode();
    }
}
