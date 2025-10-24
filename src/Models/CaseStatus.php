<?php

namespace App\Models;

class CaseStatus extends Model
{
    protected string $table = 'case_statuses';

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
     * Casos de prueba con este estado
     */
    public function testCases()
    {
        return $this->hasMany(TestCase::class, 'status_id');
    }

    /**
     * Entradas del historial con este estado
     */
    public function historyEntries()
    {
        return $this->hasMany(CaseHistory::class, 'status_id');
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
     * Scope para estados exitosos
     */
    public function scopeSuccessful($query)
    {
        return $query->where('name', 'Passed');
    }

    /**
     * Scope para estados fallidos
     */
    public function scopeFailed($query)
    {
        return $query->where('name', 'Failed');
    }

    /**
     * Scope para estados no ejecutados
     */
    public function scopeNotExecuted($query)
    {
        return $query->where('name', 'Not Executed');
    }

    /**
     * Scope para estados bloqueados
     */
    public function scopeBlocked($query)
    {
        return $query->where('name', 'Blocked');
    }

    // ============================================================================
    // MÉTODOS DE UTILIDAD
    // ============================================================================

    /**
     * Verificar si es un estado exitoso
     */
    public function isSuccessful()
    {
        return $this->name === 'Passed';
    }

    /**
     * Verificar si es un estado fallido
     */
    public function isFailed()
    {
        return $this->name === 'Failed';
    }

    /**
     * Verificar si es un estado no ejecutado
     */
    public function isNotExecuted()
    {
        return $this->name === 'Not Executed';
    }

    /**
     * Verificar si es un estado bloqueado
     */
    public function isBlocked()
    {
        return $this->name === 'Blocked';
    }

    /**
     * Obtener color del estado
     */
    public function getColor()
    {
        $colors = [
            'Passed' => '#10B981',           // Verde
            'Failed' => '#EF4444',           // Rojo
            'Not Executed' => '#6B7280',     // Gris
            'Blocked' => '#F59E0B',          // Amarillo
            'Skipped' => '#8B5CF6'           // Púrpura
        ];

        return $colors[$this->name] ?? '#6B7280';
    }

    /**
     * Obtener ícono del estado
     */
    public function getIcon()
    {
        $icons = [
            'Passed' => 'bi-check-circle-fill',
            'Failed' => 'bi-x-circle-fill',
            'Not Executed' => 'bi-circle',
            'Blocked' => 'bi-exclamation-triangle',
            'Skipped' => 'bi-skip-forward'
        ];

        return $icons[$this->name] ?? 'bi-circle';
    }

    /**
     * Obtener descripción del estado
     */
    public function getDescription()
    {
        $descriptions = [
            'Passed' => 'Caso de prueba ejecutado exitosamente',
            'Failed' => 'Caso de prueba falló durante la ejecución',
            'Not Executed' => 'Caso de prueba no ha sido ejecutado',
            'Blocked' => 'Caso de prueba bloqueado por dependencias',
            'Skipped' => 'Caso de prueba omitido en esta ejecución'
        ];

        return $descriptions[$this->name] ?? 'Estado desconocido';
    }

    /**
     * Obtener conteo de casos de prueba
     */
    public function getTestCaseCount()
    {
        return $this->testCases()->count();
    }

    /**
     * Obtener estadísticas del estado
     */
    public function getStats()
    {
        return [
            'total_test_cases' => $this->getTestCaseCount(),
            'is_successful' => $this->isSuccessful(),
            'is_failed' => $this->isFailed(),
            'is_not_executed' => $this->isNotExecuted(),
            'is_blocked' => $this->isBlocked(),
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
            'Not Executed' => ['Passed', 'Failed', 'Blocked', 'Skipped'],
            'Passed' => ['Failed', 'Not Executed', 'Blocked'],
            'Failed' => ['Passed', 'Not Executed', 'Blocked'],
            'Blocked' => ['Passed', 'Failed', 'Not Executed'],
            'Skipped' => ['Passed', 'Failed', 'Not Executed', 'Blocked']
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

    /**
     * Obtener resumen de estados
     */
    public static function getStatusSummary()
    {
        $statuses = self::active()->get();
        $summary = [];

        foreach ($statuses as $status) {
            $summary[] = [
                'status' => $status,
                'total_test_cases' => $status->getTestCaseCount(),
                'percentage' => 0, // Se calculará después
                'is_successful' => $status->isSuccessful(),
                'is_failed' => $status->isFailed()
            ];
        }

        $totalCases = collect($summary)->sum('total_test_cases');
        
        if ($totalCases > 0) {
            foreach ($summary as &$item) {
                $item['percentage'] = round(($item['total_test_cases'] / $totalCases) * 100, 2);
            }
        }

        return $summary;
    }

    /**
     * Obtener métricas de testing
     */
    public static function getTestingMetrics()
    {
        $statuses = self::active()->get();
        $metrics = [];

        $totalCases = self::sum('test_cases_count') ?? 0;
        $passedCases = self::where('name', 'Passed')->sum('test_cases_count') ?? 0;
        $failedCases = self::where('name', 'Failed')->sum('test_cases_count') ?? 0;
        $notExecutedCases = self::where('name', 'Not Executed')->sum('test_cases_count') ?? 0;
        $blockedCases = self::where('name', 'Blocked')->sum('test_cases_count') ?? 0;

        $metrics = [
            'total_cases' => $totalCases,
            'passed_cases' => $passedCases,
            'failed_cases' => $failedCases,
            'not_executed_cases' => $notExecutedCases,
            'blocked_cases' => $blockedCases,
            'success_rate' => $totalCases > 0 ? round(($passedCases / $totalCases) * 100, 2) : 0,
            'failure_rate' => $totalCases > 0 ? round(($failedCases / $totalCases) * 100, 2) : 0,
            'execution_rate' => $totalCases > 0 ? round((($passedCases + $failedCases) / $totalCases) * 100, 2) : 0,
            'blocking_rate' => $totalCases > 0 ? round(($blockedCases / $totalCases) * 100, 2) : 0
        ];

        return $metrics;
    }

    /**
     * Obtener estado por defecto
     */
    public static function getDefaultStatus()
    {
        return self::where('name', 'Not Executed')->first();
    }

    /**
     * Obtener estados exitosos
     */
    public static function getSuccessfulStates()
    {
        return self::where('name', 'Passed')->get();
    }

    /**
     * Obtener estados fallidos
     */
    public static function getFailedStates()
    {
        return self::where('name', 'Failed')->get();
    }

    /**
     * Obtener estados de ejecución
     */
    public static function getExecutionStates()
    {
        return self::whereIn('name', ['Passed', 'Failed'])->get();
    }

    /**
     * Obtener estados no ejecutados
     */
    public static function getNotExecutedStates()
    {
        return self::whereIn('name', ['Not Executed', 'Blocked', 'Skipped'])->get();
    }
}
