<?php

declare(strict_types=1);

namespace App\Http\Events;

use App\Models\User;
use Symfony\Contracts\EventDispatcher\Event;

/**
 * Evento que se dispara cuando se actualiza el perfil de un usuario
 */
class ProfileUpdated extends Event
{
    /**
     * @var User Usuario cuyo perfil se actualizó
     */
    private User $user;
    
    /**
     * @var array Datos antiguos del perfil
     */
    private array $oldData;
    
    /**
     * @var array Datos nuevos del perfil
     */
    private array $newData;
    
    /**
     * Constructor
     */
    public function __construct(User $user, array $oldData, array $newData)
    {
        $this->user = $user;
        $this->oldData = $oldData;
        $this->newData = $newData;
    }
    
    /**
     * Obtiene el usuario cuyo perfil se actualizó
     */
    public function getUser(): User
    {
        return $this->user;
    }
    
    /**
     * Obtiene los datos antiguos del perfil
     */
    public function getOldData(): array
    {
        return $this->oldData;
    }
    
    /**
     * Obtiene los datos nuevos del perfil
     */
    public function getNewData(): array
    {
        return $this->newData;
    }
    
    /**
     * Verifica si un campo específico fue modificado
     */
    public function wasChanged(string $field): bool
    {
        return ($this->oldData[$field] ?? null) !== ($this->newData[$field] ?? null);
    }
    
    /**
     * Obtiene el valor anterior de un campo
     */
    public function getOldValue(string $field, $default = null)
    {
        return $this->oldData[$field] ?? $default;
    }
    
    /**
     * Obtiene el nuevo valor de un campo
     */
    public function getNewValue(string $field, $default = null)
    {
        return $this->newData[$field] ?? $default;
    }
}
