<?php

namespace App\Models;

class PriorityLevel extends Model
{
    protected string $table = 'priority_levels';

    protected array $fillable = [
        'name',
        'rank_order',
        'is_active'
    ];

    protected array $casts = [
        'is_active' => 'boolean',
        'rank_order' => 'integer'
    ];

    // ============================================================================
    // RELACIONES
    // ============================================================================

    /**
     * Incidentes con esta prioridad
     */
    public function incidents()
    {
        return $this->hasMany(Incident::class, 'priority_id');
    }

    /**
     * Tareas con esta prioridad
     */
    public function tasks()
    {
        return $this->hasMany(Task::class, 'priority_id');
    }

    // ============================================================================
    // SCOPES
    // ============================================================================

    /**
     * Scope para prioridades activas
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope para ordenar por rango
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('rank_order', 'asc');
    }

    /**
     * Scope para prioridades altas
     */
    public function scopeHigh($query)
    {
        return $query->whereIn('name', ['High', 'Critical', 'Blocker']);
    }

    /**
     * Scope para prioridades bajas
     */
    public function scopeLow($query)
    {
        return $query->whereIn('name', ['Low', 'Medium']);
    }

    // ============================================================================
    // MÉTODOS DE UTILIDAD
    // ============================================================================

    /**
     * Verificar si es una prioridad alta
     */
    public function isHighPriority()
    {
        return in_array($this->name, ['High', 'Critical', 'Blocker']);
    }

    /**
     * Verificar si es una prioridad crítica
     */
    public function isCriticalPriority()
    {
        return in_array($this->name, ['Critical', 'Blocker']);
    }

    /**
     * Obtener color de la prioridad
     */
    public function getColor()
    {
        $colors = [
            'Low' => '#10B981',           // Verde
            'Medium' => '#F59E0B',        // Amarillo
            'High' => '#EF4444',          // Rojo
            'Critical' => '#DC2626',      // Rojo oscuro
            'Blocker' => '#7C2D12'        // Marrón oscuro
        ];

        return $colors[$this->name] ?? '#6B7280';
    }

    /**
     * Obtener ícono de la prioridad
     */
    public function getIcon()
    {
        $icons = [
            'Low' => 'bi-arrow-down-circle',
            'Medium' => 'bi-arrow-right-circle',
            'High' => 'bi-arrow-up-circle',
            'Critical' => 'bi-exclamation-triangle',
            'Blocker' => 'bi-x-octagon'
        ];

        return $icons[$this->name] ?? 'bi-circle';
    }

    /**
     * Obtener descripción de la prioridad
     */
    public function getDescription()
    {
        $descriptions = [
            'Low' => 'Prioridad baja - Puede esperar',
            'Medium' => 'Prioridad media - Atención normal',
            'High' => 'Prioridad alta - Requiere atención pronto',
            'Critical' => 'Prioridad crítica - Atención inmediata',
            'Blocker' => 'Bloqueador - Impide el progreso'
        ];

        return $descriptions[$this->name] ?? 'Prioridad desconocida';
    }

    /**
     * Obtener conteo de incidentes
     */
    public function getIncidentCount()
    {
        return $this->incidents()->count();
    }

    /**
     * Obtener conteo de tareas
     */
    public function getTaskCount()
    {
        return $this->tasks()->count();
    }

    /**
     * Obtener estadísticas de la prioridad
     */
    public function getStats()
    {
        return [
            'total_incidents' => $this->getIncidentCount(),
            'total_tasks' => $this->getTaskCount(),
            'is_high_priority' => $this->isHighPriority(),
            'is_critical_priority' => $this->isCriticalPriority(),
            'color' => $this->getColor(),
            'icon' => $this->getIcon(),
            'description' => $this->getDescription(),
            'rank_order' => $this->rank_order
        ];
    }

    /**
     * Obtener prioridades ordenadas por importancia
     */
    public static function getOrderedPriorities()
    {
        return self::active()->ordered()->get();
    }

    /**
     * Obtener prioridad por defecto
     */
    public static function getDefaultPriority()
    {
        return self::where('name', 'Medium')->first();
    }

    /**
     * Obtener prioridades críticas
     */
    public static function getCriticalPriorities()
    {
        return self::whereIn('name', ['Critical', 'Blocker'])->get();
    }

    /**
     * Verificar si hay incidentes críticos sin resolver
     */
    public static function hasCriticalUnresolvedIncidents()
    {
        $criticalPriorities = self::getCriticalPriorities();
        
        foreach ($criticalPriorities as $priority) {
            $openIncidents = $priority->incidents()
                ->whereHas('status', function($q) {
                    $q->whereIn('name', ['New', 'Assigned', 'In Progress']);
                })
                ->count();
                
            if ($openIncidents > 0) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Obtener resumen de prioridades
     */
    public static function getPrioritySummary()
    {
        $priorities = self::active()->ordered()->get();
        $summary = [];

        foreach ($priorities as $priority) {
            $openIncidents = $priority->incidents()
                ->whereHas('status', function($q) {
                    $q->whereIn('name', ['New', 'Assigned', 'In Progress']);
                })
                ->count();

            $summary[] = [
                'priority' => $priority,
                'open_incidents' => $openIncidents,
                'total_incidents' => $priority->getIncidentCount(),
                'is_critical' => $priority->isCriticalPriority()
            ];
        }

        return $summary;
    }
}
