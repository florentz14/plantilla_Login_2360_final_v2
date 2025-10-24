<?php
$title = 'Crear Nueva Categoría';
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
        <h1 class="text-3xl font-bold text-gray-900">Crear Nueva Categoría</h1>
        <p class="text-gray-600 mt-2">Crea una nueva categoría para organizar tus posts</p>
        <!-- Breadcrumb Manual -->
        <div class="flex items-center text-sm text-gray-500 mt-4">
            <?= breadcrumb_manual([
                ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                ['text' => 'Contenidos', 'url' => '/contents'],
                ['text' => 'Categorías', 'url' => '/contents/categories'],
                ['text' => 'Crear', 'url' => null]
            ]) ?>
        </div>
    </div>

    <form action="<?= url('/contents/categories') ?>" method="POST" id="categoryForm">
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
                                Nombre de la Categoría *
                            </label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   required
                                   value="<?= e($_POST['name'] ?? '') ?>"
                                   placeholder="Ej: Tecnología, Deportes, Viajes..."
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-lg">
                        </div>
                        
                        <div>
                            <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">
                                URL de la Categoría (Slug)
                            </label>
                            <div class="flex">
                                <span class="inline-flex items-center px-3 rounded-l-lg border border-r-0 border-gray-300 bg-gray-50 text-gray-500 text-sm">
                                    /categoria/
                                </span>
                                <input type="text" 
                                       id="slug" 
                                       name="slug" 
                                       value="<?= e($_POST['slug'] ?? '') ?>"
                                       placeholder="tecnologia"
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
                                      placeholder="Describe brevemente qué tipo de contenido pertenece a esta categoría..."
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"><?= e($_POST['description'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Configuración Avanzada -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                        <i class="bi bi-gear mr-2"></i>
                        Configuración Avanzada
                    </h3>
                    
                    <div class="space-y-6">
                        <div>
                            <label for="parent_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Categoría Padre
                            </label>
                            <select id="parent_id" name="parent_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Sin categoría padre (categoría principal)</option>
                                <?php foreach ($parentCategories as $parent): ?>
                                    <option value="<?= $parent->id ?>" <?= ($_POST['parent_id'] ?? '') == $parent->id ? 'selected' : '' ?>>
                                        <?= e($parent->name) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Selecciona una categoría padre para crear una subcategoría</p>
                        </div>
                        
                        <div>
                            <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">
                                Orden de Visualización
                            </label>
                            <input type="number" 
                                   id="sort_order" 
                                   name="sort_order" 
                                   value="<?= e($_POST['sort_order'] ?? '0') ?>"
                                   min="0"
                                   placeholder="0"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <p class="text-xs text-gray-500 mt-1">Número menor = aparece primero (0 es el primero)</p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                
                <!-- Publicar -->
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
                                <option value="active" <?= ($_POST['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Activa</option>
                                <option value="inactive" <?= ($_POST['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactiva</option>
                            </select>
                        </div>
                        
                        <div class="flex space-x-3">
                            <button type="submit" 
                                    class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="bi bi-save mr-2"></i>
                                Crear Categoría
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
                                       value="<?= e($_POST['color'] ?? '#3b82f6') ?>"
                                       class="w-12 h-10 border border-gray-300 rounded-lg cursor-pointer">
                                <input type="text" 
                                       id="color_text" 
                                       value="<?= e($_POST['color'] ?? '#3b82f6') ?>"
                                       placeholder="#3b82f6"
                                       class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Color que se usará para identificar la categoría</p>
                        </div>
                        
                        <div>
                            <label for="icon" class="block text-sm font-medium text-gray-700 mb-2">
                                Icono
                            </label>
                            <div class="flex items-center space-x-3">
                                <div id="iconPreview" class="w-10 h-10 rounded-lg flex items-center justify-center bg-gray-100">
                                    <i id="previewIcon" class="bi bi-folder text-gray-500 text-lg"></i>
                                </div>
                                <input type="text" 
                                       id="icon" 
                                       name="icon" 
                                       value="<?= e($_POST['icon'] ?? '') ?>"
                                       placeholder="bi bi-folder"
                                       class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Clase de Bootstrap Icons (ej: bi bi-folder)</p>
                        </div>
                        
                        <div class="grid grid-cols-4 gap-2">
                            <button type="button" onclick="setIcon('bi bi-folder')" class="p-2 border border-gray-300 rounded hover:bg-gray-50 text-center">
                                <i class="bi bi-folder text-lg"></i>
                            </button>
                            <button type="button" onclick="setIcon('bi bi-laptop')" class="p-2 border border-gray-300 rounded hover:bg-gray-50 text-center">
                                <i class="bi bi-laptop text-lg"></i>
                            </button>
                            <button type="button" onclick="setIcon('bi bi-heart')" class="p-2 border border-gray-300 rounded hover:bg-gray-50 text-center">
                                <i class="bi bi-heart text-lg"></i>
                            </button>
                            <button type="button" onclick="setIcon('bi bi-star')" class="p-2 border border-gray-300 rounded hover:bg-gray-50 text-center">
                                <i class="bi bi-star text-lg"></i>
                            </button>
                            <button type="button" onclick="setIcon('bi bi-camera')" class="p-2 border border-gray-300 rounded hover:bg-gray-50 text-center">
                                <i class="bi bi-camera text-lg"></i>
                            </button>
                            <button type="button" onclick="setIcon('bi bi-music-note')" class="p-2 border border-gray-300 rounded hover:bg-gray-50 text-center">
                                <i class="bi bi-music-note text-lg"></i>
                            </button>
                            <button type="button" onclick="setIcon('bi bi-book')" class="p-2 border border-gray-300 rounded hover:bg-gray-50 text-center">
                                <i class="bi bi-book text-lg"></i>
                            </button>
                            <button type="button" onclick="setIcon('bi bi-gamepad')" class="p-2 border border-gray-300 rounded hover:bg-gray-50 text-center">
                                <i class="bi bi-gamepad text-lg"></i>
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
                    
                    <div id="categoryPreview" class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                        <div class="flex items-center">
                            <div id="previewIconContainer" class="w-10 h-10 rounded-lg flex items-center justify-center mr-3" style="background-color: #3b82f620">
                                <i id="previewIconDisplay" class="bi bi-folder text-lg" style="color: #3b82f6"></i>
                            </div>
                            <div>
                                <h4 id="previewName" class="font-medium text-gray-900">Nombre de la categoría</h4>
                                <p id="previewSlug" class="text-xs text-gray-500">slug-de-la-categoria</p>
                            </div>
                        </div>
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

// Establecer icono
function setIcon(iconClass) {
    document.getElementById('icon').value = iconClass;
    updatePreview();
}

// Actualizar preview
function updatePreview() {
    const name = document.getElementById('name').value || 'Nombre de la categoría';
    const slug = document.getElementById('slug').value || 'slug-de-la-categoria';
    const color = document.getElementById('color').value || '#3b82f6';
    const icon = document.getElementById('icon').value || 'bi bi-folder';
    
    document.getElementById('previewName').textContent = name;
    document.getElementById('previewSlug').textContent = slug;
    document.getElementById('previewIconDisplay').className = icon + ' text-lg';
    document.getElementById('previewIconDisplay').style.color = color;
    document.getElementById('previewIconContainer').style.backgroundColor = color + '20';
}

// Inicializar preview
document.addEventListener('DOMContentLoaded', function() {
    updatePreview();
});
</script>
<?php $this->stop() ?>
