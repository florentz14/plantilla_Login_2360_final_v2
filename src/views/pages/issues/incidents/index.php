<?php
/**
 * Vista de Lista de Incidentes
 * Muestra todos los incidentes con filtros y búsqueda
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Gestión de Incidentes',
    'active' => 'issues'
]); ?>

<?php $this->start('styles'); ?>
<style>
/* Estilos para lista de incidentes */
.incidents-header {
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    color: white;
    border-radius: 12px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.incidents-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.incidents-subtitle {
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
    border-color: #dc2626;
    box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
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

.status-open {
    background-color: #fef3c7;
    color: #92400e;
}

.status-in_progress {
    background-color: #dbeafe;
    color: #1e40af;
}

.status-resolved {
    background-color: #d1fae5;
    color: #065f46;
}

.status-closed {
    background-color: #f3f4f6;
    color: #374151;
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

.priority-high {
    background-color: #fecaca;
    color: #991b1b;
}

.priority-medium {
    background-color: #fed7aa;
    color: #9a3412;
}

.priority-low {
    background-color: #d1fae5;
    color: #065f46;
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
    background-color: #dc2626;
    color: white;
}

.btn-primary:hover {
    background-color: #b91c1c;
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
    background: #dc2626;
    color: white;
    border-color: #dc2626;
}

@media (max-width: 768px) {
    .incidents-title {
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
        <div class="bg-gradient-to-br from-red-600 via-rose-600 to-pink-700 rounded-2xl shadow-2xl p-8">
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="incidents-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                            <circle cx="20" cy="20" r="2" fill="white"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#incidents-pattern)"/>
                </svg>
            </div>
            
            <div class="relative z-10">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6 mb-6">
                    <div class="flex items-start space-x-4 flex-1">
                        <div class="hidden md:block p-4 bg-white/10 backdrop-blur-sm rounded-2xl">
                            <i class="bi bi-exclamation-triangle-fill text-4xl text-white"></i>
                        </div>
                        
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">
                                    Gestión de Incidentes
                                </h1>
                                <span class="hidden md:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm">
                                    <i class="bi bi-database mr-1"></i>
                                    <?= $incidents->count() ?> incidentes
                                </span>
                            </div>
                            <p class="text-red-100 text-base md:text-lg">
                                Monitorea y gestiona todos los incidentes del sistema
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex flex-row gap-3 md:self-start">
                        <button onclick="exportIncidents()" 
                                class="inline-flex items-center justify-center px-5 py-3 bg-white/10 hover:bg-white/20 text-white rounded-xl font-medium transition-all duration-200 backdrop-blur-sm border border-white/20 hover:border-white/30 hover:scale-105 transform">
                            <i class="bi bi-download mr-2"></i>
                            <span class="hidden sm:inline">Exportar</span>
                        </button>
                        
                        <a href="<?= url('/issues/incidents/create') ?>" 
                           class="inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-gray-50 text-red-600 rounded-xl font-semibold transition-all duration-200 shadow-xl hover:shadow-2xl hover:scale-105 transform">
                            <i class="bi bi-plus-circle-fill mr-2 text-lg"></i>
                            Nuevo
                        </a>
                    </div>
                </div>
                
                <div class="flex items-center text-sm text-red-200">
                    <?= breadcrumb_manual([
                        ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                        ['text' => 'Issues', 'url' => '/issues'],
                        ['text' => 'Incidentes', 'url' => null]
                    ]) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Incident Statistics Section - Diseño Creativo -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="relative overflow-hidden bg-gradient-to-br from-red-50 via-rose-100 to-pink-100 rounded-2xl shadow-sm border border-red-200/50 backdrop-blur-sm">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-red-400/20 to-rose-400/20 rounded-full -translate-y-16 translate-x-16"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-rose-600 rounded-xl flex items-center justify-center shadow-sm">
                                <i class="bi bi-exclamation-triangle-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-red-800">Total Incidentes</p>
                                <p class="text-3xl font-bold text-red-900"><?= $incidents->count() ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-red-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-red-800 font-medium">Todos los incidentes</span>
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
                                <i class="bi bi-clock-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-orange-800">Abiertos</p>
                                <p class="text-3xl font-bold text-orange-900"><?= $incidents->where('status.name', 'Abierto')->count() ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-orange-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-orange-800 font-medium">Incidentes abiertos</span>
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
                                <i class="bi bi-gear-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-blue-800">En Progreso</p>
                                <p class="text-3xl font-bold text-blue-900"><?= $incidents->where('status.name', 'En Progreso')->count() ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-blue-800 font-medium">En proceso</span>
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
                                <i class="bi bi-check-circle-fill text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-green-800">Resueltos</p>
                                <p class="text-3xl font-bold text-green-900"><?= $incidents->where('status.name', 'Resuelto')->count() ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 mt-3">
                            <div class="w-2 h-2 bg-green-600 rounded-full animate-pulse"></div>
                            <span class="text-xs text-green-800 font-medium">Incidentes resueltos</span>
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
        <form method="GET" action="<?= url('/issues/incidents') ?>">
            <div class="filters-grid">
                <div class="filter-group">
                    <label for="search" class="filter-label">Búsqueda</label>
                    <input type="text" 
                           id="search" 
                           name="search" 
                           value="<?= e($_GET['search'] ?? '') ?>"
                           class="filter-input" 
                           placeholder="Buscar por título o descripción...">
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
                    <label for="priority_id" class="filter-label">Prioridad</label>
                    <select id="priority_id" name="priority_id" class="filter-input filter-select">
                        <option value="">Todas las prioridades</option>
                        <?php foreach ($priorities as $priority): ?>
                            <option value="<?= $priority->id ?>" <?= ($_GET['priority_id'] ?? '') == $priority->id ? 'selected' : '' ?>>
                                <?= e($priority->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="assigned_to" class="filter-label">Asignado a</label>
                    <select id="assigned_to" name="assigned_to" class="filter-input filter-select">
                        <option value="">Todos los usuarios</option>
                        <?php foreach ($users as $user): ?>
                            <option value="<?= $user->id ?>" <?= ($_GET['assigned_to'] ?? '') == $user->id ? 'selected' : '' ?>>
                                <?= e($user->nombre) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="flex justify-between items-center">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search mr-2"></i>
                    Aplicar Filtros
                </button>
                <a href="<?= url('/issues/incidents') ?>" class="btn btn-outline">
                    <i class="bi bi-x-circle mr-2"></i>
                    Limpiar Filtros
                </a>
            </div>
        </form>
    </div>

    <!-- Tabla de Incidentes -->
    <div class="table-container">
        <?php if ($incidents->count() > 0): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Proyecto</th>
                        <th>Estado</th>
                        <th>Prioridad</th>
                        <th>Asignado a</th>
                        <th>Creado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($incidents as $incident): ?>
                        <tr>
                            <td>
                                <span class="font-mono text-sm text-gray-600">#<?= $incident->id ?></span>
                            </td>
                            <td>
                                <div class="font-medium text-gray-900"><?= e($incident->title) ?></div>
                                <div class="text-sm text-gray-500"><?= e(substr($incident->description, 0, 50)) ?><?= strlen($incident->description) > 50 ? '...' : '' ?></div>
                            </td>
                            <td>
                                <span class="text-sm text-gray-600"><?= e($incident->project->name ?? 'Sin proyecto') ?></span>
                            </td>
                            <td>
                                <span class="status-badge status-<?= strtolower(str_replace(' ', '_', $incident->status->name ?? '')) ?>">
                                    <?= e($incident->status->name ?? 'Sin estado') ?>
                                </span>
                            </td>
                            <td>
                                <span class="priority-badge priority-<?= strtolower($incident->priority->name ?? '') ?>">
                                    <?= e($incident->priority->name ?? 'Sin prioridad') ?>
                                </span>
                            </td>
                            <td>
                                <span class="text-sm text-gray-600"><?= e($incident->assignedTo->nombre ?? 'Sin asignar') ?></span>
                            </td>
                            <td>
                                <span class="text-sm text-gray-600"><?= date('d/m/Y', strtotime($incident->created_at)) ?></span>
                            </td>
                            <td>
                                <div class="flex space-x-2">
                                    <a href="<?= url('/issues/incidents/' . $incident->id) ?>" class="btn btn-outline btn-sm">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= url('/issues/incidents/' . $incident->id . '/edit') ?>" class="btn btn-outline btn-sm">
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
                <i class="bi bi-bug"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No hay incidentes</h3>
                <p class="text-gray-500 mb-4">No se encontraron incidentes con los filtros aplicados.</p>
                <a href="<?= url('/issues/incidents/create') ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle mr-2"></i>
                    Crear Primer Incidente
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Paginación -->
    <?php if ($incidents->count() > 0): ?>
        <div class="pagination">
            <?php if ($incidents->currentPage() > 1): ?>
                <a href="<?= url('/issues/incidents?page=' . ($incidents->currentPage() - 1)) ?>">
                    <i class="bi bi-chevron-left"></i>
                </a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $incidents->lastPage(); $i++): ?>
                <?php if ($i == $incidents->currentPage()): ?>
                    <span class="current"><?= $i ?></span>
                <?php else: ?>
                    <a href="<?= url('/issues/incidents?page=' . $i) ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($incidents->currentPage() < $incidents->lastPage()): ?>
                <a href="<?= url('/issues/incidents?page=' . ($incidents->currentPage() + 1)) ?>">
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

function exportIncidents(format = 'excel') {
    console.log(`📊 Exportando incidentes en formato ${format}...`);
    window.location.href = `/issues/incidents/export?format=${format}`;
}
</script>
<?php $this->stop(); ?>