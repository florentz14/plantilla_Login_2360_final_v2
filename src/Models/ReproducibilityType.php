<?php

namespace App\Models;

class ReproducibilityType extends Model
{
    protected string $table = 'reproducibility_types';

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
     * Incidentes con este tipo de reproducibilidad
     */
    public function incidents()
    {
        return $this->hasMany(Incident::class, 'reproducibility_id');
    }

    // ============================================================================
    // SCOPES
    // ============================================================================

    /**
     * Scope para tipos activos
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // ============================================================================
    // MÉTODOS DE UTILIDAD
    // ============================================================================

    /**
     * Obtener color del tipo
     */
    public function getColor()
    {
        $colors = [
            'Always' => '#EF4444',              // Rojo - Siempre ocurre
            'Sometimes' => '#F59E0B',           // Amarillo - A veces ocurre
            'Random' => '#8B5CF6',              // Púrpura - Aleatorio
            'Unable to Reproduce' => '#6B7280', // Gris - No se puede reproducir
            'Environment Specific' => '#3B82F6', // Azul - Específico del entorno
            'User Specific' => '#10B981'         // Verde - Específico del usuario
        ];

        return $colors[$this->name] ?? '#6B7280';
    }

    /**
     * Obtener ícono del tipo
     */
    public function getIcon()
    {
        $icons = [
            'Always' => 'bi-check-circle-fill',
            'Sometimes' => 'bi-question-circle',
            'Random' => 'bi-shuffle',
            'Unable to Reproduce' => 'bi-x-circle',
            'Environment Specific' => 'bi-laptop',
            'User Specific' => 'bi-person'
        ];

        return $icons[$this->name] ?? 'bi-circle';
    }

    /**
     * Obtener descripción del tipo
     */
    public function getDescription()
    {
        $descriptions = [
            'Always' => 'El problema ocurre siempre que se reproduce',
            'Sometimes' => 'El problema ocurre ocasionalmente',
            'Random' => 'El problema ocurre de forma aleatoria',
            'Unable to Reproduce' => 'No se puede reproducir el problema',
            'Environment Specific' => 'Ocurre solo en entornos específicos',
            'User Specific' => 'Ocurre solo para usuarios específicos'
        ];

        return $descriptions[$this->name] ?? 'Tipo de reproducibilidad desconocido';
    }

    /**
     * Obtener nivel de criticidad para debugging
     */
    public function getDebuggingPriority()
    {
        $priorities = [
            'Always' => 1,           // Más fácil de debuggear
            'Sometimes' => 2,
            'Environment Specific' => 3,
            'User Specific' => 4,
            'Random' => 5,
            'Unable to Reproduce' => 6  // Más difícil de debuggear
        ];

        return $priorities[$this->name] ?? 3;
    }

    /**
     * Verificar si es fácil de reproducir
     */
    public function isEasyToReproduce()
    {
        return in_array($this->name, ['Always', 'Sometimes']);
    }

    /**
     * Verificar si es difícil de reproducir
     */
    public function isHardToReproduce()
    {
        return in_array($this->name, ['Random', 'Unable to Reproduce']);
    }

    /**
     * Obtener conteo de incidentes
     */
    public function getIncidentCount()
    {
        return $this->incidents()->count();
    }

    /**
     * Obtener estadísticas del tipo
     */
    public function getStats()
    {
        return [
            'total_incidents' => $this->getIncidentCount(),
            'is_easy_to_reproduce' => $this->isEasyToReproduce(),
            'is_hard_to_reproduce' => $this->isHardToReproduce(),
            'debugging_priority' => $this->getDebuggingPriority(),
            'color' => $this->getColor(),
            'icon' => $this->getIcon(),
            'description' => $this->getDescription()
        ];
    }

    /**
     * Obtener todos los tipos ordenados por facilidad de debugging
     */
    public static function getOrderedByDebuggingPriority()
    {
        return self::active()->get()->sortBy(function($type) {
            return $type->getDebuggingPriority();
        });
    }

    /**
     * Obtener tipos fáciles de reproducir
     */
    public static function getEasyToReproduceTypes()
    {
        return self::whereIn('name', ['Always', 'Sometimes'])->get();
    }

    /**
     * Obtener tipos difíciles de reproducir
     */
    public static function getHardToReproduceTypes()
    {
        return self::whereIn('name', ['Random', 'Unable to Reproduce'])->get();
    }

    /**
     * Obtener resumen de reproducibilidad
     */
    public static function getReproducibilitySummary()
    {
        $types = self::active()->get();
        $summary = [];

        foreach ($types as $type) {
            $openIncidents = $type->incidents()
                ->whereHas('status', function($q) {
                    $q->whereIn('name', ['New', 'Assigned', 'In Progress']);
                })
                ->count();

            $summary[] = [
                'type' => $type,
                'open_incidents' => $openIncidents,
                'total_incidents' => $type->getIncidentCount(),
                'debugging_priority' => $type->getDebuggingPriority(),
                'is_easy_to_reproduce' => $type->isEasyToReproduce()
            ];
        }

        return collect($summary)->sortBy('debugging_priority')->values();
    }

    /**
     * Obtener tipo por defecto
     */
    public static function getDefaultType()
    {
        return self::where('name', 'Sometimes')->first();
    }

    /**
     * Obtener recomendaciones de debugging
     */
    public function getDebuggingRecommendations()
    {
        $recommendations = [
            'Always' => [
                'Fácil de reproducir y debuggear',
                'Revisar logs de aplicación',
                'Verificar configuración del sistema',
                'Probar en entorno limpio'
            ],
            'Sometimes' => [
                'Problema intermitente',
                'Revisar condiciones de carrera',
                'Verificar dependencias externas',
                'Monitorear patrones de ocurrencia'
            ],
            'Random' => [
                'Problema aleatorio',
                'Revisar concurrencia',
                'Verificar estado compartido',
                'Implementar logging detallado'
            ],
            'Unable to Reproduce' => [
                'Problema no reproducible',
                'Solicitar más información del usuario',
                'Revisar logs históricos',
                'Considerar cierre temporal'
            ],
            'Environment Specific' => [
                'Específico del entorno',
                'Verificar configuración del servidor',
                'Comparar entornos',
                'Revisar variables de entorno'
            ],
            'User Specific' => [
                'Específico del usuario',
                'Verificar permisos y roles',
                'Revisar configuración personal',
                'Probar con diferentes usuarios'
            ]
        ];

        return $recommendations[$this->name] ?? ['No hay recomendaciones disponibles'];
    }
}
