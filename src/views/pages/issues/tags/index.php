<?php
$title = 'Gestión de Tags';
$active = 'tags';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>
<div class="space-y-6">
    
    <!-- Header con acciones -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Tags</h1>
            <p class="mt-1 text-sm text-gray-500">
                Gestiona los tags del sistema
            </p>
        </div>
        <div class="flex space-x-3">
            <a href="<?= url('/admin/tags/create') ?>" 
               class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <i class="bi bi-plus-lg mr-2"></i>
                Nuevo Tag
            </a>
        </div>
    </div>

    <!-- Lista de tags -->
    <div class="bg-white shadow-sm rounded-lg border border-gray-200">
        <?php if (isset($tags) && $tags && count($tags) > 0): ?>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                ID
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Nombre
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Descripción
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Color
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Uso
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Fecha
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Acciones
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($tags as $tag): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    #<?= $tag->id ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">
                                        <?= e($tag->name) ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">
                                        <?= e($tag->description ?? 'Sin descripción') ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-4 h-4 rounded-full mr-2" style="background-color: <?= e($tag->color ?? '#6b7280') ?>"></div>
                                        <span class="text-sm text-gray-900"><?= e($tag->color ?? '#6b7280') ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        <?= $tag->usage_count ?? 0 ?> usos
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div><?= date('d/m/Y', strtotime($tag->created_at)) ?></div>
                                    <div class="text-xs text-gray-400"><?= time_ago($tag->created_at) ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end space-x-2">
                                        <a href="<?= url('/admin/tags/' . $tag->id . '/edit') ?>" 
                                           class="text-indigo-600 hover:text-indigo-900" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="<?= url('/admin/tags/' . $tag->id) ?>" 
                                              class="inline" onsubmit="return confirm('¿Eliminar este tag? Esta acción no se puede deshacer.')">
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button type="submit" class="text-red-600 hover:text-red-900" title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <!-- Estado vacío -->
            <div class="px-6 py-12 text-center">
                <div class="mx-auto h-12 w-12 text-gray-400">
                    <i class="bi bi-tag text-4xl"></i>
                </div>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No hay tags</h3>
                <p class="mt-1 text-sm text-gray-500">
                    Comienza creando tu primer tag.
                </p>
                <div class="mt-6">
                    <a href="<?= url('/admin/tags/create') ?>" 
                       class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <i class="bi bi-plus-lg mr-2"></i>
                        Nuevo Tag
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $this->stop(); ?>