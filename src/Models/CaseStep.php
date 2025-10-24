<?php

namespace App\Models;

class CaseStep extends Model
{
    protected string $table = 'case_steps';

    protected array $fillable = [
        'test_case_id',
        'step_number',
        'action',
        'expected_result'
    ];

    protected array $casts = [
        'step_number' => 'integer'
    ];

    // ============================================================================
    // RELACIONES
    // ============================================================================

    /**
     * Caso de prueba del paso
     */
    public function testCase()
    {
        return $this->belongsTo(TestCase::class);
    }

    // ============================================================================
    // SCOPES
    // ============================================================================

    /**
     * Scope para pasos de un caso de prueba
     */
    public function scopeForTestCase($query, $testCaseId)
    {
        return $query->where('test_case_id', $testCaseId);
    }

    /**
     * Scope para ordenar por número de paso
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('step_number', 'asc');
    }

    /**
     * Scope para pasos por número
     */
    public function scopeByStepNumber($query, $stepNumber)
    {
        return $query->where('step_number', $stepNumber);
    }

    // ============================================================================
    // MÉTODOS DE UTILIDAD
    // ============================================================================

    /**
     * Obtener número de paso formateado
     */
    public function getFormattedStepNumber()
    {
        return 'Paso ' . $this->step_number;
    }

    /**
     * Verificar si es el primer paso
     */
    public function isFirstStep()
    {
        return $this->step_number == 1;
    }

    /**
     * Verificar si es el último paso
     */
    public function isLastStep()
    {
        $maxStep = $this->testCase->steps()->max('step_number');
        return $this->step_number == $maxStep;
    }

    /**
     * Obtener paso anterior
     */
    public function getPreviousStep()
    {
        return $this->testCase->steps()
            ->where('step_number', '<', $this->step_number)
            ->orderBy('step_number', 'desc')
            ->first();
    }

    /**
     * Obtener paso siguiente
     */
    public function getNextStep()
    {
        return $this->testCase->steps()
            ->where('step_number', '>', $this->step_number)
            ->orderBy('step_number', 'asc')
            ->first();
    }

    /**
     * Obtener número total de pasos en el caso de prueba
     */
    public function getTotalSteps()
    {
        return $this->testCase->steps()->count();
    }

    /**
     * Obtener posición del paso en el caso de prueba
     */
    public function getPosition()
    {
        $totalSteps = $this->getTotalSteps();
        return [
            'current' => $this->step_number,
            'total' => $totalSteps,
            'percentage' => $totalSteps > 0 ? round(($this->step_number / $totalSteps) * 100, 2) : 0
        ];
    }

    /**
     * Obtener resumen del paso
     */
    public function getSummary()
    {
        return [
            'step_number' => $this->step_number,
            'formatted_step_number' => $this->getFormattedStepNumber(),
            'action' => $this->action,
            'expected_result' => $this->expected_result,
            'is_first_step' => $this->isFirstStep(),
            'is_last_step' => $this->isLastStep(),
            'position' => $this->getPosition(),
            'has_previous' => !is_null($this->getPreviousStep()),
            'has_next' => !is_null($this->getNextStep())
        ];
    }

    /**
     * Obtener estadísticas del paso
     */
    public function getStats()
    {
        return [
            'step_number' => $this->step_number,
            'action_length' => strlen($this->action),
            'expected_result_length' => strlen($this->expected_result),
            'is_first_step' => $this->isFirstStep(),
            'is_last_step' => $this->isLastStep(),
            'position' => $this->getPosition(),
            'has_previous' => !is_null($this->getPreviousStep()),
            'has_next' => !is_null($this->getNextStep())
        ];
    }

    /**
     * Obtener pasos de un caso de prueba
     */
    public static function getByTestCase($testCaseId)
    {
        return self::forTestCase($testCaseId)->ordered()->get();
    }

    /**
     * Obtener pasos ordenados de un caso de prueba
     */
    public static function getOrderedSteps($testCaseId)
    {
        return self::forTestCase($testCaseId)->ordered()->get();
    }

    /**
     * Crear paso en un caso de prueba
     */
    public static function createStep($testCaseId, $stepNumber, $action, $expectedResult)
    {
        return self::create([
            'test_case_id' => $testCaseId,
            'step_number' => $stepNumber,
            'action' => $action,
            'expected_result' => $expectedResult
        ]);
    }

    /**
     * Actualizar número de paso
     */
    public function updateStepNumber($newStepNumber)
    {
        $this->update(['step_number' => $newStepNumber]);
    }

    /**
     * Reordenar pasos de un caso de prueba
     */
    public static function reorderSteps($testCaseId, $stepIds)
    {
        foreach ($stepIds as $index => $stepId) {
            self::where('id', $stepId)
                ->where('test_case_id', $testCaseId)
                ->update(['step_number' => $index + 1]);
        }
    }

    /**
     * Eliminar paso y reordenar los restantes
     */
    public function deleteAndReorder()
    {
        $testCaseId = $this->test_case_id;
        $stepNumber = $this->step_number;
        
        $this->delete();
        
        // Reordenar pasos posteriores
        self::where('test_case_id', $testCaseId)
            ->where('step_number', '>', $stepNumber)
            ->decrement('step_number');
    }

    /**
     * Obtener estadísticas de pasos
     */
    public static function getStepStats()
    {
        return [
            'total_steps' => self::count(),
            'avg_steps_per_case' => self::selectRaw('test_case_id, COUNT(*) as step_count')
                ->groupBy('test_case_id')
                ->avg('step_count'),
            'max_steps_in_case' => self::selectRaw('test_case_id, COUNT(*) as step_count')
                ->groupBy('test_case_id')
                ->max('step_count'),
            'min_steps_in_case' => self::selectRaw('test_case_id, COUNT(*) as step_count')
                ->groupBy('test_case_id')
                ->min('step_count'),
            'cases_with_steps' => self::distinct('test_case_id')->count('test_case_id'),
            'cases_without_steps' => TestCase::count() - self::distinct('test_case_id')->count('test_case_id')
        ];
    }
}
