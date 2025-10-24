<?php

namespace App\Models;

class IncidentStatus extends Model
{
    protected string $table = 'incident_statuses';

    protected array $fillable = [
        'name',
        'is_active'
    ];

    protected array $casts = [
        'is_active' => 'boolean'
    ];

    // ============================================================================
    // RELACIONES
    // ============================================================================

    /**
     * Incidentes con este estado
     */
    public function incidents()
    {
        return $this->hasMany(Incident::class, 'status_id');
    }

    /**
     * Entradas del historial con este estado
     */
    public function historyEntries()
    {
        return $this->hasMany(IncidentHistory::class, 'status_id');
    }

    // ============================================================================
    // SCOPES
    // ============================================================================

    /**
     * Scope para estados activos
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope para estados de incidentes abiertos
     */
    public function scopeOpenStates($query)
    {
        return $query->whereIn('name', ['New', 'Assigned', 'In Progress', 'Reopened']);
    }

    /**
     * Scope para estados de incidentes cerrados
     */
    public function scopeClosedStates($query)
    {
        return $query->whereIn('name', ['Resolved', 'Closed', 'Duplicate', 'Invalid']);
    }

    // ============================================================================
    // MÉTODOS DE UTILIDAD
    // ============================================================================

    /**
     * Verificar si es un estado abierto
     */
    public function isOpenState()
    {
        return in_array($this->name, ['New', 'Assigned', 'In Progress', 'Reopened']);
    }

    /**
     * Verificar si es un estado cerrado
     */
    public function isClosedState()
    {
        return in_array($this->name, ['Resolved', 'Closed', 'Duplicate', 'Invalid']);
    }

    /**
     * Obtener color del estado
     */
    public function getColor()
    {
        $colors = [
            'New' => '#3B82F6',           // Azul
            'Assigned' => '#F59E0B',      // Amarillo
            'In Progress' => '#8B5CF6',   // Púrpura
            'Resolved' => '#10B981',      // Verde
            'Closed' => '#6B7280',        // Gris
            'Reopened' => '#EF4444',      // Rojo
            'Duplicate' => '#F97316',     // Naranja
            'Invalid' => '#6B7280'        // Gris
        ];

        return $colors[$this->name] ?? '#6B7280';
    }

    /**
     * Obtener ícono del estado
     */
    public function getIcon()
    {
        $icons = [
            'New' => 'bi-plus-circle',
            'Assigned' => 'bi-person-check',
            'In Progress' => 'bi-arrow-clockwise',
            'Resolved' => 'bi-check-circle',
            'Closed' => 'bi-x-circle',
            'Reopened' => 'bi-arrow-repeat',
            'Duplicate' => 'bi-files',
            'Invalid' => 'bi-exclamation-triangle'
        ];

        return $icons[$this->name] ?? 'bi-circle';
    }

    /**
     * Obtener descripción del estado
     */
    public function getDescription()
    {
        $descriptions = [
            'New' => 'Nuevo incidente reportado',
            'Assigned' => 'Asignado a un desarrollador',
            'In Progress' => 'Siendo trabajado actualmente',
            'Resolved' => 'Problema resuelto',
            'Closed' => 'Incidente cerrado',
            'Reopened' => 'Reabierto para revisión',
            'Duplicate' => 'Duplicado de otro incidente',
            'Invalid' => 'No es un problema válido'
        ];

        return $descriptions[$this->name] ?? 'Estado desconocido';
    }

    /**
     * Obtener conteo de incidentes
     */
    public function getIncidentCount()
    {
        return $this->incidents()->count();
    }

    /**
     * Obtener estadísticas del estado
     */
    public function getStats()
    {
        return [
            'total_incidents' => $this->getIncidentCount(),
            'is_open_state' => $this->isOpenState(),
            'is_closed_state' => $this->isClosedState(),
            'color' => $this->getColor(),
            'icon' => $this->getIcon(),
            'description' => $this->getDescription()
        ];
    }

    /**
     * Obtener todos los estados disponibles para transición
     */
    public function getAvailableTransitions()
    {
        $transitions = [
            'New' => ['Assigned', 'Invalid', 'Duplicate'],
            'Assigned' => ['In Progress', 'New', 'Invalid', 'Duplicate'],
            'In Progress' => ['Resolved', 'Assigned', 'Invalid', 'Duplicate'],
            'Resolved' => ['Closed', 'Reopened', 'In Progress'],
            'Closed' => ['Reopened'],
            'Reopened' => ['Assigned', 'In Progress', 'Invalid', 'Duplicate'],
            'Duplicate' => ['New', 'Assigned'],
            'Invalid' => ['New', 'Assigned']
        ];

        return $transitions[$this->name] ?? [];
    }

    /**
     * Verificar si se puede transicionar a otro estado
     */
    public function canTransitionTo($targetStatusName)
    {
        $availableTransitions = $this->getAvailableTransitions();
        return in_array($targetStatusName, $availableTransitions);
    }
}
