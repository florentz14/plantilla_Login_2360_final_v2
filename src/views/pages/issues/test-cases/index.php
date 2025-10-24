<?php
/**
 * Vista de Lista de Casos de Prueba
 * Muestra todos los casos de prueba con filtros y búsqueda
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Gestión de Casos de Prueba',
    'active' => 'issues'
]); ?>

<?php $this->start('styles'); ?>
<style>
/* Estilos para lista de casos de prueba */
.testcases-header {
    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
    color: white;
    border-radius: 12px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.testcases-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.testcases-subtitle {
    font-size: 1.125rem;
    opacity: 0.9;
    margin-bottom: 1rem;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: white;
    border-radius: 8px;
    padding: 1.5rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    border: 1px solid #e5e7eb;
    text-align: center;
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 0.5rem;
}

.stat-label {
    font-size: 0.875rem;
    color: #64748b;
    font-weight: 500;
}

.filters-section {
    background: white;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    border: 1px solid #e5e7eb;
    padding: 1.5rem;
    margin-bottom: 2rem;
}

.filters-title {
    font-size: 1.125rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.filters-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 1rem;
}

.filter-group {
    display: flex;
    flex-direction: column;
}

.filter-label {
    font-size: 0.875rem;
    font-weight: 500;
    color: #374151;
    margin-bottom: 0.5rem;
}

.filter-input {
    padding: 0.5rem;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 0.875rem;
    transition: all 0.2s ease;
}

.filter-input:focus {
    outline: none;
    border-color: #8b5cf6;
    box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
}

.filter-select {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 0.5rem center;
    background-repeat: no-repeat;
    background-size: 1.5em 1.5em;
    padding-right: 2.5rem;
}

.table-container {
    background: white;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    border: 1px solid #e5e7eb;
    overflow: hidden;
}

.table {
    width: 100%;
    border-collapse: collapse;
}

.table th {
    background: #f8fafc;
    padding: 1rem;
    text-align: left;
    font-weight: 600;
    color: #374151;
    border-bottom: 1px solid #e5e7eb;
}

.table td {
    padding: 1rem;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: top;
}

.table tbody tr:hover {
    background: #f8fafc;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.status-draft {
    background-color: #f3f4f6;
    color: #374151;
}

.status-ready {
    background-color: #dbeafe;
    color: #1e40af;
}

.status-running {
    background-color: #fef3c7;
    color: #92400e;
}

.status-passed {
    background-color: #d1fae5;
    color: #065f46;
}

.status-failed {
    background-color: #fecaca;
    color: #991b1b;
}

.priority-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.priority-low {
    background-color: #d1fae5;
    color: #065f46;
}

.priority-medium {
    background-color: #fed7aa;
    color: #9a3412;
}

.priority-high {
    background-color: #fecaca;
    color: #991b1b;
}

.priority-critical {
    background-color: #fecaca;
    color: #991b1b;
    animation: pulse 2s infinite;
}

.type-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.type-functional {
    background-color: #dbeafe;
    color: #1e40af;
}

.type-integration {
    background-color: #e9d5ff;
    color: #7c3aed;
}

.type-unit {
    background-color: #d1fae5;
    color: #065f46;
}

.type-regression {
    background-color: #fef3c7;
    color: #92400e;
}

.type-performance {
    background-color: #fecaca;
    color: #991b1b;
}

.btn {
    display: inline-flex;
    align-items: center;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
    border: none;
    cursor: pointer;
    font-size: 0.875rem;
}

.btn-primary {
    background-color: #8b5cf6;
    color: white;
}

.btn-primary:hover {
    background-color: #7c3aed;
}

.btn-outline {
    background-color: transparent;
    border: 1px solid #d1d5db;
    color: #374151;
}

.btn-outline:hover {
    background-color: #f9fafb;
}

.btn-sm {
    padding: 0.25rem 0.75rem;
    font-size: 0.75rem;
}

.empty-state {
    text-align: center;
    padding: 3rem;
    color: #6b7280;
}

.empty-state i {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 0.5rem;
    margin-top: 2rem;
}

.pagination a,
.pagination span {
    padding: 0.5rem 0.75rem;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    text-decoration: none;
    color: #374151;
    transition: all 0.2s ease;
}

.pagination a:hover {
    background: #f3f4f6;
}

.pagination .current {
    background: #8b5cf6;
    color: white;
    border-color: #8b5cf6;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

@media (max-width: 768px) {
    .testcases-title {
        font-size: 2rem;
    }
    
    .filters-grid {
        grid-template-columns: 1fr;
    }
    
    .table-container {
        overflow-x: auto;
    }
    
    .table {
        min-width: 600px;
    }
}
</style>
<?php $this->stop(); ?>

<?php $this->start('main_content'); ?>
<div class="p-6">
    <!-- Header Optimizado con Breadcrumb -->
    <div class="mb-8 relative overflow-hidden">
        <div class="bg-gradient-to-br from-purple-600 via-violet-600 to-fuchsia-700 rounded-2xl shadow-2xl p-8">
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="testcases-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                            <circle cx="20" cy="20" r="2" fill="white"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#testcases-pattern)"/>
                </svg>
            </div>
            
            <div class="relative z-10">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6 mb-6">
                    <div class="flex items-start space-x-4 flex-1">
                        <div class="hidden md:block p-4 bg-white/10 backdrop-blur-sm rounded-2xl">
                            <i class="bi bi-clipboard-check text-4xl text-white"></i>
                        </div>
                        
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">
                                    Casos de Prueba
                                </h1>
                                <span class="hidden md:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm">
                                    <i class="bi bi-database mr-1"></i>
                                    <?= $testCases->count() ?> casos
                                </span>
                            </div>
                            <p class="text-purple-100 text-base md:text-lg">
                                Administra todos los casos de prueba del sistema
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex flex-row gap-3 md:self-start">
                        <button onclick="exportTestCases()" 
                                class="inline-flex items-center justify-center px-5 py-3 bg-white/10 hover:bg-white/20 text-white rounded-xl font-medium transition-all duration-200 backdrop-blur-sm border border-white/20 hover:border-white/30 hover:scale-105 transform">
                            <i class="bi bi-download mr-2"></i>
                            <span class="hidden sm:inline">Exportar</span>
                        </button>
                        
                        <a href="<?= url('/issues/test-cases/create') ?>" 
                           class="inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-gray-50 text-purple-600 rounded-xl font-semibold transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105 transform">
                            <i class="bi bi-plus-circle-fill mr-2 text-lg"></i>
                            Nuevo
                        </a>
                    </div>
                </div>
                
                <div class="flex items-center text-sm text-purple-200">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Issues', 'url' => '/issues'],
                        ['text' => 'Casos de Prueba', 'url' => null]
                    ]) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Test Case Statistics Section - Diseño Creativo -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="relative overflow-hidden bg-gradient-to-br from-purple-50 via-violet-100 to-fuchsia-100 rounded-2xl shadow-sm border border-purple-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-400/20 to-violet-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-violet-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-clipboard-check text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-purple-800">Total Casos</p>
                                <p class="text-3xl font-bold text-purple-900"><?= $testCases->count() ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-purple-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-purple-800 font-medium">Todos los casos</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="relative overflow-hidden bg-gradient-to-br from-orange-50 via-amber-100 to-yellow-100 rounded-2xl shadow-sm border border-orange-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-orange-400/20 to-amber-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-amber-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-file-text text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-orange-800">Borradores</p>
                                <p class="text-3xl font-bold text-orange-900"><?= $testCases->where('status.name', 'Borrador')->count() ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-orange-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-orange-800 font-medium">En borrador</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="relative overflow-hidden bg-gradient-to-br from-blue-50 via-blue-100 to-indigo-100 rounded-2xl shadow-sm border border-blue-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-400/20 to-indigo-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-check-circle text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-blue-800">Listos</p>
                                <p class="text-3xl font-bold text-blue-900"><?= $testCases->where('status.name', 'Listo')->count() ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-blue-800 font-medium">Listos para ejecutar</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="relative overflow-hidden bg-gradient-to-br from-green-50 via-emerald-100 to-teal-100 rounded-2xl shadow-sm border border-green-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-400/20 to-emerald-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-check2-circle text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-green-800">Pasaron</p>
                                <p class="text-3xl font-bold text-green-900"><?= $testCases->where('status.name', 'Pasó')->count() ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-green-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-green-800 font-medium">Casos exitosos</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="filters-section">
        <div class="filters-title">
            <i class="bi bi-funnel"></i>
            Filtros y Búsqueda
        </div>
        <form method="GET" action="<?= url('/issues/test-cases') ?>">
            <div class="filters-grid">
                <div class="filter-group">
                    <label for="search" class="filter-label">Búsqueda</label>
                    <input type="text" 
                           id="search" 
                           name="search" 
                           value="<?= e($_GET['search'] ?? '') ?>"
                           class="filter-input" 
                           placeholder="Buscar por título...">
                </div>
                <div class="filter-group">
                    <label for="project_id" class="filter-label">Proyecto</label>
                    <select id="project_id" name="project_id" class="filter-input filter-select">
                        <option value="">Todos los proyectos</option>
                        <?php foreach ($projects as $project): ?>
                            <option value="<?= $project->id ?>" <?= ($_GET['project_id'] ?? '') == $project->id ? 'selected' : '' ?>>
                                <?= e($project->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="status_id" class="filter-label">Estado</label>
                    <select id="status_id" name="status_id" class="filter-input filter-select">
                        <option value="">Todos los estados</option>
                        <?php foreach ($statuses as $status): ?>
                            <option value="<?= $status->id ?>" <?= ($_GET['status_id'] ?? '') == $status->id ? 'selected' : '' ?>>
                                <?= e($status->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="priority" class="filter-label">Prioridad</label>
                    <select id="priority" name="priority" class="filter-input filter-select">
                        <option value="">Todas las prioridades</option>
                        <option value="low" <?= ($_GET['priority'] ?? '') === 'low' ? 'selected' : '' ?>>Baja</option>
                        <option value="medium" <?= ($_GET['priority'] ?? '') === 'medium' ? 'selected' : '' ?>>Media</option>
                        <option value="high" <?= ($_GET['priority'] ?? '') === 'high' ? 'selected' : '' ?>>Alta</option>
                        <option value="critical" <?= ($_GET['priority'] ?? '') === 'critical' ? 'selected' : '' ?>>Crítica</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="test_type" class="filter-label">Tipo</label>
                    <select id="test_type" name="test_type" class="filter-input filter-select">
                        <option value="">Todos los tipos</option>
                        <option value="functional" <?= ($_GET['test_type'] ?? '') === 'functional' ? 'selected' : '' ?>>Funcional</option>
                        <option value="integration" <?= ($_GET['test_type'] ?? '') === 'integration' ? 'selected' : '' ?>>Integración</option>
                        <option value="unit" <?= ($_GET['test_type'] ?? '') === 'unit' ? 'selected' : '' ?>>Unidad</option>
                        <option value="regression" <?= ($_GET['test_type'] ?? '') === 'regression' ? 'selected' : '' ?>>Regresión</option>
                        <option value="performance" <?= ($_GET['test_type'] ?? '') === 'performance' ? 'selected' : '' ?>>Rendimiento</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-between items-center">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search mr-2"></i>
                    Aplicar Filtros
                </button>
                <a href="<?= url('/issues/test-cases') ?>" class="btn btn-outline">
                    <i class="bi bi-x-circle mr-2"></i>
                    Limpiar Filtros
                </a>
            </div>
        </form>
    </div>

    <!-- Tabla de Casos de Prueba -->
    <div class="table-container">
        <?php if ($testCases->count() > 0): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Proyecto</th>
                        <th>Estado</th>
                        <th>Prioridad</th>
                        <th>Tipo</th>
                        <th>Tiempo</th>
                        <th>Creado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($testCases as $testCase): ?>
                        <tr>
                            <td>
                                <div class="font-medium text-gray-900"><?= e($testCase->title) ?></div>
                                <div class="text-sm text-gray-500"><?= e(substr($testCase->description, 0, 50)) ?><?= strlen($testCase->description) > 50 ? '...' : '' ?></div>
                            </td>
                            <td>
                                <span class="text-sm text-gray-600"><?= e($testCase->project->name ?? 'Sin proyecto') ?></span>
                            </td>
                            <td>
                                <span class="status-badge status-<?= strtolower(str_replace(' ', '_', $testCase->status->name ?? '')) ?>">
                                    <?= e($testCase->status->name ?? 'Sin estado') ?>
                                </span>
                            </td>
                            <td>
                                <span class="priority-badge priority-<?= $testCase->priority ?>">
                                    <?= ucfirst($testCase->priority) ?>
                                </span>
                            </td>
                            <td>
                                <span class="type-badge type-<?= $testCase->test_type ?>">
                                    <?= ucfirst($testCase->test_type) ?>
                                </span>
                            </td>
                            <td>
                                <span class="text-sm text-gray-600"><?= $testCase->estimated_time ?? 0 ?> min</span>
                            </td>
                            <td>
                                <span class="text-sm text-gray-600"><?= date('d/m/Y', strtotime($testCase->created_at)) ?></span>
                            </td>
                            <td>
                                <div class="flex space-x-2">
                                    <a href="<?= url('/issues/test-cases/' . $testCase->id) ?>" class="btn btn-outline btn-sm">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= url('/issues/test-cases/' . $testCase->id . '/edit') ?>" class="btn btn-outline btn-sm">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-check-square"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No hay casos de prueba</h3>
                <p class="text-gray-500 mb-4">No se encontraron casos de prueba con los filtros aplicados.</p>
                <a href="<?= url('/issues/test-cases/create') ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle mr-2"></i>
                    Crear Primer Caso de Prueba
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Paginación -->
    <?php if ($testCases->count() > 0): ?>
        <div class="pagination">
            <?php if ($testCases->currentPage() > 1): ?>
                <a href="<?= url('/issues/test-cases?page=' . ($testCases->currentPage() - 1)) ?>">
                    <i class="bi bi-chevron-left"></i>
                </a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $testCases->lastPage(); $i++): ?>
                <?php if ($i == $testCases->currentPage()): ?>
                    <span class="current"><?= $i ?></span>
                <?php else: ?>
                    <a href="<?= url('/issues/test-cases?page=' . $i) ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($testCases->currentPage() < $testCases->lastPage()): ?>
                <a href="<?= url('/issues/test-cases?page=' . ($testCases->currentPage() + 1)) ?>">
                    <i class="bi bi-chevron-right"></i>
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-aplicar filtros cuando cambien los selects
    const filterSelects = document.querySelectorAll('.filter-select');
    filterSelects.forEach(select => {
        select.addEventListener('change', function() {
            this.form.submit();
        });
    });
    
    // Auto-submit del formulario de búsqueda con debounce
    const searchInput = document.getElementById('search');
    let searchTimeout;
    
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            this.form.submit();
        }, 500);
    });
});

function exportTestCases(format = 'excel') {
    console.log(`📊 Exportando casos de prueba en formato ${format}...`);
    window.location.href = `/issues/test-cases/export?format=${format}`;
}
</script>
<?php $this->stop(); ?>