<?php
$title = 'Editar Documento';
$active = 'documents';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>

<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8" data-aos="fade-up">
        <h1 class="text-3xl font-bold text-gray-900">Editar Documento</h1>
        <p class="text-gray-600 mt-2">Modifica la información del documento</p>
        <!-- Breadcrumb Manual -->
        <div class="flex items-center text-sm text-gray-500 mt-4">
            <?= breadcrumb_manual([
                ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                ['text' => 'Documentos', 'url' => '/documents'],
                ['text' => 'Editar', 'url' => null]
            ]) ?>
        </div>
    </div>

    <form action="<?= url('/documents/' . $document->id) ?>" method="POST" enctype="multipart/form-data" class="max-w-4xl mx-auto">
        <input type="hidden" name="_method" value="PUT">
        
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Título del Documento</label>
                    <input type="text" id="title" name="title" value="<?= old('title', $document->title) ?>" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Categoría</label>
                    <select id="category" name="category" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Seleccionar categoría</option>
                        <option value="manual" <?= old('category', $document->category) === 'manual' ? 'selected' : '' ?>>Manual</option>
                        <option value="reporte" <?= old('category', $document->category) === 'reporte' ? 'selected' : '' ?>>Reporte</option>
                        <option value="contrato" <?= old('category', $document->category) === 'contrato' ? 'selected' : '' ?>>Contrato</option>
                        <option value="otro" <?= old('category', $document->category) === 'otro' ? 'selected' : '' ?>>Otro</option>
                    </select>
                </div>
                
                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Descripción</label>
                    <textarea id="description" name="description" rows="4"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"><?= old('description', $document->description) ?></textarea>
                </div>
                
                <div class="md:col-span-2">
                    <label for="file" class="block text-sm font-medium text-gray-700 mb-2">Archivo (opcional)</label>
                    <input type="file" id="file" name="file" accept=".pdf,.doc,.docx,.txt"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <p class="text-sm text-gray-500 mt-1">Archivo actual: <?= $document->filename ?? 'Ninguno' ?></p>
                </div>
            </div>
            
            <div class="flex justify-end gap-4 mt-8">
                <a href="<?= url('/documents') ?>" 
                   class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                    Cancelar
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Actualizar Documento
                </button>
            </div>
        </div>
    </form>
</div>

<?php $this->end('main_content'); ?>
