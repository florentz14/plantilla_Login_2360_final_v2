<?php $this->layout('layouts/main'); ?>

<?php $this->start('main_content'); ?>
<div class="">
    <!-- Header -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-lg shadow-lg p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Grupos de Permisos</h1>
                <p class="text-indigo-100 mt-2">Visualiza y gestiona permisos organizados por módulos</p>
            </div>
            <div class="flex space-x-3">
                <a href="<?= url('/permissions') ?>" 
                   class="bg-white text-indigo-600 px-4 py-2 rounded-lg font-medium hover:bg-indigo-50 transition-colors duration-200 flex items-center">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Volver a Permisos
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-indigo-100 rounded-lg p-3">
                    <i class="bi bi-key-fill text-indigo-600 text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Permisos</p>
                    <p class="text-2xl font-bold text-gray-900"><?= $stats['total_permissions'] ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-purple-100 rounded-lg p-3">
                    <i class="bi bi-folder-fill text-purple-600 text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Módulos</p>
                    <p class="text-2xl font-bold text-gray-900"><?= $stats['total_modules'] ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-red-100 rounded-lg p-3">
                    <i class="bi bi-shield-lock-fill text-red-600 text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Sistema</p>
                    <p class="text-2xl font-bold text-gray-900"><?= $stats['system_permissions'] ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                    <i class="bi bi-gear-fill text-green-600 text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Personalizados</p>
                    <p class="text-2xl font-bold text-gray-900"><?= $stats['custom_permissions'] ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Permission Groups -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php 
        $moduleColors = [
            'users' => ['bg' => 'bg-blue-50', 'border' => 'border-blue-200', 'icon' => 'text-blue-600', 'badge' => 'bg-blue-100 text-blue-800'],
            'blog' => ['bg' => 'bg-green-50', 'border' => 'border-green-200', 'icon' => 'text-green-600', 'badge' => 'bg-green-100 text-green-800'],
            'issues' => ['bg' => 'bg-red-50', 'border' => 'border-red-200', 'icon' => 'text-red-600', 'badge' => 'bg-red-100 text-red-800'],
            'projects' => ['bg' => 'bg-purple-50', 'border' => 'border-purple-200', 'icon' => 'text-purple-600', 'badge' => 'bg-purple-100 text-purple-800'],
            'roles' => ['bg' => 'bg-orange-50', 'border' => 'border-orange-200', 'icon' => 'text-orange-600', 'badge' => 'bg-orange-100 text-orange-800'],
        ];
        
        foreach ($modules as $module): 
            $moduleName = strtolower($module['name']);
            $colors = $moduleColors[$moduleName] ?? ['bg' => 'bg-gray-50', 'border' => 'border-gray-200', 'icon' => 'text-gray-600', 'badge' => 'bg-gray-100 text-gray-800'];
        ?>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 hover:shadow-lg transition-shadow duration-200">
            <div class="p-6 border-b border-gray-200 <?= $colors['bg'] ?> <?= $colors['border'] ?>">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="bi bi-folder-fill <?= $colors['icon'] ?> text-2xl mr-3"></i>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900"><?= e($module['name']) ?></h3>
                            <p class="text-sm text-gray-500"><?= $module['count'] ?> permiso<?= $module['count'] != 1 ? 's' : '' ?></p>
                        </div>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?= $colors['badge'] ?>">
                        <?= $module['count'] ?>
                    </span>
                </div>
            </div>
            
            <div class="p-6">
                <div class="space-y-2 max-h-64 overflow-y-auto">
                    <?php foreach ($module['permissions'] as $permission): ?>
                    <div class="p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900"><?= e($permission->nombre) ?></p>
                                <p class="text-xs text-gray-500 mt-1"><?= e($permission->codigo) ?></p>
                                <?php if ($permission->descripcion): ?>
                                <p class="text-xs text-gray-400 mt-1"><?= e($permission->descripcion) ?></p>
                                <?php endif; ?>
                                <div class="flex items-center mt-2">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                        <?= $permission->es_sistema ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' ?>">
                                        <?= $permission->es_sistema ? 'Sistema' : 'Personalizado' ?>
                                    </span>
                                </div>
                            </div>
                            <div class="ml-3 flex-shrink-0">
                                <a href="<?= url('/permissions/' . $permission->id . '/edit') ?>" 
                                   class="text-indigo-600 hover:text-indigo-900"
                                   title="Editar permiso">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ Vista de grupos de permisos cargada');
    
    // Add smooth scroll to permission cards
    const permissionCards = document.querySelectorAll('.max-h-64');
    permissionCards.forEach(card => {
        card.style.scrollBehavior = 'smooth';
    });
});
</script>
<?php $this->stop(); ?>
