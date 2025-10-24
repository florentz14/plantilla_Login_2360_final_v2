<?php
$title = 'Gestión de Documentos';
$active = 'documents';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>

<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8" data-aos="fade-up">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Gestión de Documentos</h1>
            <p class="text-gray-600 mt-2">Administra y organiza todos los documentos del sistema</p>
            <!-- Breadcrumb Manual -->
            <div class="flex items-center text-sm text-gray-500 mt-4">
                <?= breadcrumb_manual([
                    ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                    ['text' => 'Documentos', 'url' => null]
                ]) ?>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <a href="<?= url('/documents/create') ?>" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="bi bi-plus-circle mr-2"></i>
                Nuevo Documento
            </a>
        </div>
    </div>

    <!-- Contenido principal -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="text-center py-12">
            <i class="bi bi-file-earmark-text text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">No hay documentos disponibles</h3>
            <p class="text-gray-500 mb-6">Comienza creando tu primer documento</p>
            <a href="<?= url('/documents/create') ?>" 
               class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="bi bi-plus-circle mr-2"></i>
                Crear Documento
            </a>
        </div>
    </div>
</div>

<?php $this->end('main_content'); ?>
