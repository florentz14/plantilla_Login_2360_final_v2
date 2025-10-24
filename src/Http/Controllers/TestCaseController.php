<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\TestCase;
use App\Models\Project;
use App\Models\User;
use App\Models\CaseStatus;
use App\Models\CaseStep;
use App\Models\CaseHistory;
use App\Http\Support\Collection;

/**
 * Controlador para gestión de casos de prueba
 */
class TestCaseController extends Controller
{
    /**
     * Lista todos los casos de prueba
     */
    public function index()
    {
        try {
            $user = auth_user();
            
            // Filtros
            $project_id = $_GET['project_id'] ?? null;
            $status_id = $_GET['status_id'] ?? null;
            $created_by = $_GET['created_by'] ?? null;
            $search = $_GET['search'] ?? '';
            
            $query = TestCase::with([
                'project', 
                'status', 
                'createdBy',
                'lastExecutedBy'
            ]);
            
            // Aplicar filtros
            if ($project_id) {
                $query->where('project_id', $project_id);
            }
            
            if ($status_id) {
                $query->where('status_id', $status_id);
            }
            
            if ($created_by) {
                $query->where('created_by_user_id', $created_by);
            }
            
            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('title', 'LIKE', "%{$search}%")
                      ->orWhere('description_html', 'LIKE', "%{$search}%");
                });
            }
            
            $testCases = $query->orderBy('created_at', 'desc')->paginate(20);
            
            // Datos para filtros
            $projects = Project::where('is_active', 1)->orderBy('name')->get();
            $statuses = CaseStatus::where('is_active', 1)->orderBy('name')->get();
            $users = User::where('activo', 1)->orderBy('nombre')->get();
            
            return $this->view('pages/issues/test-cases/index', compact(
                'testCases', 'projects', 'statuses', 'users'
            ));
            
        } catch (\Throwable $e) {
            return $this->error('Error al cargar casos de prueba: ' . $e->getMessage());
        }
    }

    /**
     * Muestra un caso de prueba específico
     */
    public function show(int $id)
    {
        try {
            $testCase = TestCase::with([
                'project',
                'status',
                'createdBy',
                'lastExecutedBy',
                'steps' => function($q) {
                    $q->orderBy('step_order');
                },
                'history' => function($q) {
                    $q->with(['executedBy', 'status'])->orderBy('executed_at', 'desc')->limit(10);
                },
                'incidents' => function($q) {
                    $q->with(['status', 'priority'])->limit(5);
                },
                'comments' => function($q) {
                    $q->with('user')->orderBy('created_at', 'asc');
                }
            ])->findOrFail($id);
            
            // Verificar permisos de acceso
            $user = auth_user();
            if (!$this->canAccessTestCase($testCase, $user)) {
                return $this->error('No tienes permisos para ver este caso de prueba');
            }
            
            return $this->view('pages/issues/test-cases/show', compact('testCase'));
            
        } catch (\Throwable $e) {
            return $this->error('Error al cargar caso de prueba: ' . $e->getMessage());
        }
    }

    /**
     * Muestra el formulario de creación
     */
    public function create()
    {
        try {
            $project_id = $_GET['project_id'] ?? null;
            
            // Datos para el formulario
            $projects = Project::where('is_active', 1)->orderBy('name')->get();
            $statuses = CaseStatus::where('is_active', 1)->orderBy('name')->get();
            
            return $this->view('pages/issues/test-cases/create', compact(
                'projects', 'statuses', 'project_id'
            ));
            
        } catch (\Throwable $e) {
            return $this->error('Error al cargar formulario: ' . $e->getMessage());
        }
    }

    /**
     * Almacena un nuevo caso de prueba
     */
    public function store()
    {
        try {
            $data = $this->validateTestCaseData();
            $user = auth_user();
            
            // Crear el caso de prueba
            $testCase = TestCase::create([
                'title' => $data['title'],
                'description_html' => $data['description_html'],
                'project_id' => $data['project_id'],
                'status_id' => $data['status_id'],
                'created_by_user_id' => $user['id'],
                'expected_result_html' => $data['expected_result_html'],
                'preconditions_html' => $data['preconditions_html']
            ]);
            
            // Crear pasos si se proporcionaron
            if (!empty($data['steps'])) {
                foreach ($data['steps'] as $index => $step) {
                    if (!empty($step['description'])) {
                        $testCase->steps()->create([
                            'step_order' => $index + 1,
                            'description' => $step['description'],
                            'expected_result' => $step['expected_result'] ?? ''
                        ]);
                    }
                }
            }
            
            flash_success('Caso de prueba creado exitosamente');
            return redirect()->to(url('/admin/test-cases/' . $testCase->id));
            
        } catch (\Throwable $e) {
            flash_error('Error al crear caso de prueba: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Muestra el formulario de edición
     */
    public function edit(int $id)
    {
        try {
            $testCase = TestCase::with(['steps' => function($q) {
                $q->orderBy('step_order');
            }])->findOrFail($id);
            
            // Verificar permisos
            $user = auth_user();
            if (!$this->canEditTestCase($testCase, $user)) {
                return $this->error('No tienes permisos para editar este caso de prueba');
            }
            
            // Datos para el formulario
            $projects = Project::where('is_active', 1)->orderBy('name')->get();
            $statuses = CaseStatus::where('is_active', 1)->orderBy('name')->get();
            
            return $this->view('pages/issues/test-cases/edit', compact(
                'testCase', 'projects', 'statuses'
            ));
            
        } catch (\Throwable $e) {
            return $this->error('Error al cargar caso de prueba: ' . $e->getMessage());
        }
    }

    /**
     * Actualiza un caso de prueba
     */
    public function update(int $id)
    {
        try {
            $testCase = TestCase::findOrFail($id);
            
            // Verificar permisos
            $user = auth_user();
            if (!$this->canEditTestCase($testCase, $user)) {
                return $this->error('No tienes permisos para editar este caso de prueba');
            }
            
            $data = $this->validateTestCaseData();
            
            // Actualizar el caso de prueba
            $testCase->update([
                'title' => $data['title'],
                'description_html' => $data['description_html'],
                'project_id' => $data['project_id'],
                'status_id' => $data['status_id'],
                'expected_result_html' => $data['expected_result_html'],
                'preconditions_html' => $data['preconditions_html']
            ]);
            
            // Actualizar pasos
            $testCase->steps()->delete(); // Eliminar pasos existentes
            
            if (!empty($data['steps'])) {
                foreach ($data['steps'] as $index => $step) {
                    if (!empty($step['description'])) {
                        $testCase->steps()->create([
                            'step_order' => $index + 1,
                            'description' => $step['description'],
                            'expected_result' => $step['expected_result'] ?? ''
                        ]);
                    }
                }
            }
            
            flash_success('Caso de prueba actualizado exitosamente');
            return redirect()->to(url('/admin/test-cases/' . $testCase->id));
            
        } catch (\Throwable $e) {
            flash_error('Error al actualizar caso de prueba: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Elimina un caso de prueba
     */
    public function destroy(int $id)
    {
        try {
            $testCase = TestCase::findOrFail($id);
            
            // Verificar permisos
            $user = auth_user();
            if (!$this->canDeleteTestCase($testCase, $user)) {
                return $this->error('No tienes permisos para eliminar este caso de prueba');
            }
            
            $testCase->delete();
            
            flash_success('Caso de prueba eliminado exitosamente');
            return redirect()->to(url('/admin/test-cases'));
            
        } catch (\Throwable $e) {
            flash_error('Error al eliminar caso de prueba: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Ejecuta un caso de prueba
     */
    public function execute(int $id)
    {
        try {
            $testCase = TestCase::findOrFail($id);
            
            // Verificar permisos
            $user = auth_user();
            if (!$this->canExecuteTestCase($testCase, $user)) {
                return $this->error('No tienes permisos para ejecutar este caso de prueba');
            }
            
            $status_id = (int) ($_POST['status_id'] ?? 0);
            $comments = $_POST['comments'] ?? '';
            
            if ($status_id <= 0) {
                return $this->error('Debe seleccionar un estado válido');
            }
            
            // Registrar la ejecución
            $testCase->recordExecution($status_id, $user['id'], $comments);
            
            flash_success('Caso de prueba ejecutado exitosamente');
            return redirect()->back();
            
        } catch (\Throwable $e) {
            flash_error('Error al ejecutar caso de prueba: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Duplica un caso de prueba
     */
    public function duplicate(int $id)
    {
        try {
            $originalTestCase = TestCase::with(['steps'])->findOrFail($id);
            
            // Verificar permisos
            $user = auth_user();
            if (!$this->canAccessTestCase($originalTestCase, $user)) {
                return $this->error('No tienes permisos para duplicar este caso de prueba');
            }
            
            // Crear el caso duplicado
            $testCase = TestCase::create([
                'title' => $originalTestCase->title . ' (Copia)',
                'description_html' => $originalTestCase->description_html,
                'project_id' => $originalTestCase->project_id,
                'status_id' => CaseStatus::where('name', 'Not Executed')->first()->id ?? 1,
                'created_by_user_id' => $user['id'],
                'expected_result_html' => $originalTestCase->expected_result_html,
                'preconditions_html' => $originalTestCase->preconditions_html
            ]);
            
            // Duplicar pasos
            foreach ($originalTestCase->steps as $step) {
                $testCase->steps()->create([
                    'step_order' => $step->step_order,
                    'description' => $step->description,
                    'expected_result' => $step->expected_result
                ]);
            }
            
            flash_success('Caso de prueba duplicado exitosamente');
            return redirect()->to(url('/admin/test-cases/' . $testCase->id));
            
        } catch (\Throwable $e) {
            flash_error('Error al duplicar caso de prueba: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * API: Obtiene casos de prueba para select
     */
    public function apiIndex()
    {
        try {
            $project_id = $_GET['project_id'] ?? null;
            
            $query = TestCase::with(['status']);
            
            if ($project_id) {
                $query->where('project_id', $project_id);
            }
            
            $testCases = $query->select('id', 'title', 'project_id', 'status_id')
                ->orderBy('title')
                ->get();
            
            return $this->json([
                'success' => true,
                'data' => $testCases
            ]);
            
        } catch (\Throwable $e) {
            return $this->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * API: Obtiene estadísticas de casos de prueba
     */
    public function apiStats()
    {
        try {
            $project_id = $_GET['project_id'] ?? null;
            
            $query = TestCase::query();
            
            if ($project_id) {
                $query->where('project_id', $project_id);
            }
            
            $stats = [
                'total' => $query->count(),
                'passed' => $query->whereHas('status', function($q) {
                    $q->where('name', 'Passed');
                })->count(),
                'failed' => $query->whereHas('status', function($q) {
                    $q->where('name', 'Failed');
                })->count(),
                'not_executed' => $query->whereHas('status', function($q) {
                    $q->where('name', 'Not Executed');
                })->count(),
                'by_status' => $query->with('status')
                    ->get()
                    ->groupBy('status.name')
                    ->map(function($group) {
                        return $group->count();
                    })
            ];
            
            return $this->json([
                'success' => true,
                'data' => $stats
            ]);
            
        } catch (\Throwable $e) {
            return $this->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Valida los datos del caso de prueba
     */
    private function validateTestCaseData(): array
    {
        $title = $_POST['title'] ?? '';
        $description_html = $_POST['description_html'] ?? '';
        $project_id = (int) ($_POST['project_id'] ?? 0);
        $status_id = (int) ($_POST['status_id'] ?? 0);
        $expected_result_html = $_POST['expected_result_html'] ?? '';
        $preconditions_html = $_POST['preconditions_html'] ?? '';
        $steps = $_POST['steps'] ?? [];
        
        // Validaciones
        if (empty($title)) {
            throw new \InvalidArgumentException('El título es requerido');
        }
        
        if ($project_id <= 0) {
            throw new \InvalidArgumentException('Debe seleccionar un proyecto');
        }
        
        if ($status_id <= 0) {
            throw new \InvalidArgumentException('Debe seleccionar un estado');
        }
        
        // Validar pasos
        $validSteps = [];
        if (is_array($steps)) {
            foreach ($steps as $step) {
                if (!empty($step['description'])) {
                    $validSteps[] = [
                        'description' => $step['description'],
                        'expected_result' => $step['expected_result'] ?? ''
                    ];
                }
            }
        }
        
        return [
            'title' => $title,
            'description_html' => $description_html,
            'project_id' => $project_id,
            'status_id' => $status_id,
            'expected_result_html' => $expected_result_html,
            'preconditions_html' => $preconditions_html,
            'steps' => $validSteps
        ];
    }

    /**
     * Verifica si el usuario puede acceder al caso de prueba
     */
    private function canAccessTestCase(TestCase $testCase, array $user): bool
    {
        // Verificar acceso al proyecto
        if (!$testCase->project) {
            return false;
        }
        
        // El creador siempre puede acceder
        if ($testCase->created_by_user_id == $user['id']) {
            return true;
        }
        
        // Verificar acceso al proyecto
        return $testCase->project->owner_user_id == $user['id'] ||
               $testCase->project->created_by_user_id == $user['id'] ||
               $testCase->project->visibility === 'public';
    }

    /**
     * Verifica si el usuario puede editar el caso de prueba
     */
    private function canEditTestCase(TestCase $testCase, array $user): bool
    {
        // El creador puede editar
        if ($testCase->created_by_user_id == $user['id']) {
            return true;
        }
        
        // El propietario del proyecto puede editar
        if ($testCase->project && $testCase->project->owner_user_id == $user['id']) {
            return true;
        }
        
        return false;
    }

    /**
     * Verifica si el usuario puede eliminar el caso de prueba
     */
    private function canDeleteTestCase(TestCase $testCase, array $user): bool
    {
        // Solo el creador o el propietario del proyecto pueden eliminar
        return $testCase->created_by_user_id == $user['id'] ||
               ($testCase->project && $testCase->project->owner_user_id == $user['id']);
    }

    /**
     * Verifica si el usuario puede ejecutar el caso de prueba
     */
    private function canExecuteTestCase(TestCase $testCase, array $user): bool
    {
        // Cualquier usuario con acceso puede ejecutar
        return $this->canAccessTestCase($testCase, $user);
    }
}
