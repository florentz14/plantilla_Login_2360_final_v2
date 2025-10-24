<?php
$title = 'Crear Nuevo Tag';
$active = 'contents';
?>

<?php $this->layout('layouts/main', [
    'title' => $title,
    'active' => $active
]); ?>

<?php $this->start('main_content'); ?>

<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8" data-aos="fade-up">
        <h1 class="text-3xl font-bold text-gray-900">Crear Nuevo Tag</h1>
        <p class="text-gray-600 mt-2">Crea una nueva etiqueta para organizar tus posts</p>
        <!-- Breadcrumb Manual -->
        <div class="flex items-center text-sm text-gray-500 mt-4">
            <?= breadcrumb_manual([
                ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                ['text' => 'Contenidos', 'url' => '/contents'],
                ['text' => 'Tags', 'url' => '/contents/tags'],
                ['text' => 'Crear', 'url' => null]
            ]) ?>
        </div>
    </div>

    <form action="<?= url('/contents/tags') ?>" method="POST" id="tagForm">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Contenido Principal -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Información Básica -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                        <i class="bi bi-info-circle mr-2"></i>
                        Información Básica
                    </h3>
                    
                    <div class="space-y-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Nombre del Tag *
                            </label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   required
                                   value="<?= e($_POST['name'] ?? '') ?>"
                                   placeholder="Ej: JavaScript, React, PHP, Laravel..."
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-lg">
                        </div>
                        
                        <div>
                            <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">
                                URL del Tag (Slug)
                            </label>
                            <div class="flex">
                                <span class="inline-flex items-center px-3 rounded-l-lg border border-r-0 border-gray-300 bg-gray-50 text-gray-500 text-sm">
                                    /tag/
                                </span>
                                <input type="text" 
                                       id="slug" 
                                       name="slug" 
                                       value="<?= e($_POST['slug'] ?? '') ?>"
                                       placeholder="javascript"
                                       class="flex-1 px-4 py-2 border border-gray-300 rounded-r-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <button type="button" 
                                        onclick="generateSlug()"
                                        class="ml-2 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                                    <i class="bi bi-arrow-clockwise"></i>
                                </button>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">La URL se generará automáticamente basada en el nombre</p>
                        </div>
                        
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                Descripción
                            </label>
                            <textarea id="description" 
                                      name="description" 
                                      rows="4"
                                      placeholder="Describe brevemente qué tipo de contenido se etiqueta con este tag..."
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"><?= e($_POST['description'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                
                <!-- Estado -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="100">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                        <i class="bi bi-send mr-2"></i>
                        Estado
                    </h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                                Estado
                            </label>
                            <select id="status" name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="active" <?= ($_POST['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Activo</option>
                                <option value="inactive" <?= ($_POST['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactivo</option>
                            </select>
                        </div>
                        
                        <div class="flex space-x-3">
                            <button type="submit" 
                                    class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="bi bi-save mr-2"></i>
                                Crear Tag
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Apariencia -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                        <i class="bi bi-palette mr-2"></i>
                        Apariencia
                    </h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="color" class="block text-sm font-medium text-gray-700 mb-2">
                                Color
                            </label>
                            <div class="flex items-center space-x-3">
                                <input type="color" 
                                       id="color" 
                                       name="color" 
                                       value="<?= e($_POST['color'] ?? '#6b7280') ?>"
                                       class="w-12 h-10 border border-gray-300 rounded-lg cursor-pointer">
                                <input type="text" 
                                       id="color_text" 
                                       value="<?= e($_POST['color'] ?? '#6b7280') ?>"
                                       placeholder="#6b7280"
                                       class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Color que se usará para identificar el tag</p>
                        </div>
                        
                        <div class="grid grid-cols-5 gap-2">
                            <button type="button" onclick="setColor('#6b7280')" class="p-2 border border-gray-300 rounded hover:bg-gray-50 text-center" style="background-color: #6b7280; color: white;">
                                <i class="bi bi-circle-fill text-lg"></i>
                            </button>
                            <button type="button" onclick="setColor('#3b82f6')" class="p-2 border border-gray-300 rounded hover:bg-gray-50 text-center" style="background-color: #3b82f6; color: white;">
                                <i class="bi bi-circle-fill text-lg"></i>
                            </button>
                            <button type="button" onclick="setColor('#10b981')" class="p-2 border border-gray-300 rounded hover:bg-gray-50 text-center" style="background-color: #10b981; color: white;">
                                <i class="bi bi-circle-fill text-lg"></i>
                            </button>
                            <button type="button" onclick="setColor('#f59e0b')" class="p-2 border border-gray-300 rounded hover:bg-gray-50 text-center" style="background-color: #f59e0b; color: white;">
                                <i class="bi bi-circle-fill text-lg"></i>
                            </button>
                            <button type="button" onclick="setColor('#ef4444')" class="p-2 border border-gray-300 rounded hover:bg-gray-50 text-center" style="background-color: #ef4444; color: white;">
                                <i class="bi bi-circle-fill text-lg"></i>
                            </button>
                            <button type="button" onclick="setColor('#8b5cf6')" class="p-2 border border-gray-300 rounded hover:bg-gray-50 text-center" style="background-color: #8b5cf6; color: white;">
                                <i class="bi bi-circle-fill text-lg"></i>
                            </button>
                            <button type="button" onclick="setColor('#06b6d4')" class="p-2 border border-gray-300 rounded hover:bg-gray-50 text-center" style="background-color: #06b6d4; color: white;">
                                <i class="bi bi-circle-fill text-lg"></i>
                            </button>
                            <button type="button" onclick="setColor('#ec4899')" class="p-2 border border-gray-300 rounded hover:bg-gray-50 text-center" style="background-color: #ec4899; color: white;">
                                <i class="bi bi-circle-fill text-lg"></i>
                            </button>
                            <button type="button" onclick="setColor('#84cc16')" class="p-2 border border-gray-300 rounded hover:bg-gray-50 text-center" style="background-color: #84cc16; color: white;">
                                <i class="bi bi-circle-fill text-lg"></i>
                            </button>
                            <button type="button" onclick="setColor('#f97316')" class="p-2 border border-gray-300 rounded hover:bg-gray-50 text-center" style="background-color: #f97316; color: white;">
                                <i class="bi bi-circle-fill text-lg"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Vista Previa -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="300">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                        <i class="bi bi-eye mr-2"></i>
                        Vista Previa
                    </h3>
                    
                    <div id="tagPreview" class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                        <div class="flex items-center justify-center">
                            <span id="previewTag" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium text-white" style="background-color: #6b7280">
                                Nombre del tag
                            </span>
                        </div>
                        <p id="previewSlug" class="text-xs text-gray-500 text-center mt-2">slug-del-tag</p>
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts') ?>
<script>
// Generar slug automáticamente
function generateSlug() {
    const name = document.getElementById('name').value;
    const slug = name
        .toLowerCase()
        .replace(/[^a-z0-9 -]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .trim('-');
    document.getElementById('slug').value = slug;
    updatePreview();
}

// Auto-generar slug cuando cambie el nombre
document.getElementById('name').addEventListener('input', function() {
    if (!document.getElementById('slug').value) {
        generateSlug();
    } else {
        updatePreview();
    }
});

// Actualizar slug cuando cambie manualmente
document.getElementById('slug').addEventListener('input', updatePreview);

// Sincronizar color picker con input de texto
document.getElementById('color').addEventListener('input', function() {
    document.getElementById('color_text').value = this.value;
    updatePreview();
});

document.getElementById('color_text').addEventListener('input', function() {
    if (this.value.match(/^#[0-9A-Fa-f]{6}$/)) {
        document.getElementById('color').value = this.value;
        updatePreview();
    }
});

// Establecer color
function setColor(color) {
    document.getElementById('color').value = color;
    document.getElementById('color_text').value = color;
    updatePreview();
}

// Actualizar preview
function updatePreview() {
    const name = document.getElementById('name').value || 'Nombre del tag';
    const slug = document.getElementById('slug').value || 'slug-del-tag';
    const color = document.getElementById('color').value || '#6b7280';
    
    document.getElementById('previewTag').textContent = name;
    document.getElementById('previewTag').style.backgroundColor = color;
    document.getElementById('previewSlug').textContent = slug;
}

// Inicializar preview
document.addEventListener('DOMContentLoaded', function() {
    updatePreview();
});
</script>
<?php $this->stop() ?>
