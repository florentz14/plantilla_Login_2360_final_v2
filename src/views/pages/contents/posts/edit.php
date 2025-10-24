<?php
$title = 'Editar Post';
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
        <h1 class="text-3xl font-bold text-gray-900">Editar Post</h1>
        <p class="text-gray-600 mt-2">Modifica el contenido de tu post</p>
        <!-- Breadcrumb Manual -->
        <div class="flex items-center text-sm text-gray-500 mt-4">
            <?= breadcrumb_manual([
                ['text' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'bi-house'],
                ['text' => 'Contenidos', 'url' => '/contents'],
                ['text' => 'Posts', 'url' => '/contents/posts'],
                ['text' => 'Editar', 'url' => null]
            ]) ?>
        </div>
    </div>

    <form action="<?= url('/contents/posts/' . $post->id) ?>" method="POST" enctype="multipart/form-data" id="postForm">
        <input type="hidden" name="_method" value="PUT">
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Contenido Principal -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Título -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="100">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                        Título del Post *
                    </label>
                    <input type="text" 
                           id="title" 
                           name="title" 
                           required
                           value="<?= e($post->title) ?>"
                           placeholder="Escribe un título atractivo para tu post..."
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-lg">
                    
                    <!-- Generar slug automáticamente -->
                    <div class="mt-4">
                        <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">
                            URL del Post (Slug)
                        </label>
                        <div class="flex">
                            <span class="inline-flex items-center px-3 rounded-l-lg border border-r-0 border-gray-300 bg-gray-50 text-gray-500 text-sm">
                                /blog/
                            </span>
                            <input type="text" 
                                   id="slug" 
                                   name="slug" 
                                   value="<?= e($post->slug) ?>"
                                   placeholder="url-del-post"
                                   class="flex-1 px-4 py-2 border border-gray-300 rounded-r-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <button type="button" 
                                    onclick="generateSlug()"
                                    class="ml-2 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                                <i class="bi bi-arrow-clockwise"></i>
                            </button>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">La URL se generará automáticamente basada en el título</p>
                    </div>
                </div>

                <!-- Contenido -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="200">
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                        Contenido del Post *
                    </label>
                    <div class="border border-gray-300 rounded-lg overflow-hidden">
                        <!-- Toolbar del editor -->
                        <div class="bg-gray-50 border-b border-gray-300 p-3 flex items-center gap-2 flex-wrap">
                            <button type="button" onclick="formatText('bold')" class="p-2 hover:bg-gray-200 rounded" title="Negrita">
                                <i class="bi bi-type-bold"></i>
                            </button>
                            <button type="button" onclick="formatText('italic')" class="p-2 hover:bg-gray-200 rounded" title="Cursiva">
                                <i class="bi bi-type-italic"></i>
                            </button>
                            <button type="button" onclick="formatText('underline')" class="p-2 hover:bg-gray-200 rounded" title="Subrayado">
                                <i class="bi bi-type-underline"></i>
                            </button>
                            <div class="w-px h-6 bg-gray-300"></div>
                            <button type="button" onclick="insertHeading('h2')" class="p-2 hover:bg-gray-200 rounded" title="Encabezado 2">
                                <i class="bi bi-type-h2"></i>
                            </button>
                            <button type="button" onclick="insertHeading('h3')" class="p-2 hover:bg-gray-200 rounded" title="Encabezado 3">
                                <i class="bi bi-type-h3"></i>
                            </button>
                            <div class="w-px h-6 bg-gray-300"></div>
                            <button type="button" onclick="insertList('ul')" class="p-2 hover:bg-gray-200 rounded" title="Lista">
                                <i class="bi bi-list-ul"></i>
                            </button>
                            <button type="button" onclick="insertList('ol')" class="p-2 hover:bg-gray-200 rounded" title="Lista numerada">
                                <i class="bi bi-list-ol"></i>
                            </button>
                            <div class="w-px h-6 bg-gray-300"></div>
                            <button type="button" onclick="insertQuote()" class="p-2 hover:bg-gray-200 rounded" title="Cita">
                                <i class="bi bi-quote"></i>
                            </button>
                            <button type="button" onclick="insertCode()" class="p-2 hover:bg-gray-200 rounded" title="Código">
                                <i class="bi bi-code"></i>
                            </button>
                            <button type="button" onclick="insertLink()" class="p-2 hover:bg-gray-200 rounded" title="Enlace">
                                <i class="bi bi-link-45deg"></i>
                            </button>
                        </div>
                        
                        <!-- Área de texto -->
                        <textarea id="content" 
                                  name="content" 
                                  required
                                  rows="20"
                                  placeholder="Escribe el contenido de tu post aquí..."
                                  class="w-full px-4 py-3 border-0 focus:ring-0 resize-none rich-editor"><?= e($post->content) ?></textarea>
                    </div>
                </div>

                <!-- Extracto -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="300">
                    <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-2">
                        Extracto del Post
                    </label>
                    <textarea id="excerpt" 
                              name="excerpt" 
                              rows="4"
                              placeholder="Escribe un breve resumen del post (opcional)..."
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"><?= e($post->excerpt) ?></textarea>
                    <p class="text-xs text-gray-500 mt-1">Si no proporcionas un extracto, se generará automáticamente a partir del contenido</p>
                </div>

                <!-- SEO -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-up" data-aos-delay="400">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                        <i class="bi bi-search mr-2"></i>
                        SEO
                    </h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="meta_title" class="block text-sm font-medium text-gray-700 mb-2">
                                Meta Título
                            </label>
                            <input type="text" 
                                   id="meta_title" 
                                   name="meta_title" 
                                   value="<?= e($post->meta_title) ?>"
                                   placeholder="Título para motores de búsqueda..."
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <p class="text-xs text-gray-500 mt-1">Recomendado: 50-60 caracteres</p>
                        </div>
                        
                        <div>
                            <label for="meta_description" class="block text-sm font-medium text-gray-700 mb-2">
                                Meta Descripción
                            </label>
                            <textarea id="meta_description" 
                                      name="meta_description" 
                                      rows="3"
                                      placeholder="Descripción para motores de búsqueda..."
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"><?= e($post->meta_description) ?></textarea>
                            <p class="text-xs text-gray-500 mt-1">Recomendado: 150-160 caracteres</p>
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
                        Publicar
                    </h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                                Estado
                            </label>
                            <select id="status" name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="draft" <?= $post->status === 'draft' ? 'selected' : '' ?>>Borrador</option>
                                <option value="published" <?= $post->status === 'published' ? 'selected' : '' ?>>Publicado</option>
                                <option value="archived" <?= $post->status === 'archived' ? 'selected' : '' ?>>Archivado</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="visibility" class="block text-sm font-medium text-gray-700 mb-2">
                                Visibilidad
                            </label>
                            <select id="visibility" name="visibility" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="public" <?= $post->visibility === 'public' ? 'selected' : '' ?>>Público</option>
                                <option value="private" <?= $post->visibility === 'private' ? 'selected' : '' ?>>Privado</option>
                                <option value="password_protected" <?= $post->visibility === 'password_protected' ? 'selected' : '' ?>>Protegido por contraseña</option>
                            </select>
                        </div>
                        
                        <div id="passwordField" class="<?= $post->visibility === 'password_protected' ? '' : 'hidden' ?>">
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                Contraseña
                            </label>
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   value="<?= e($post->password) ?>"
                                   placeholder="Contraseña para acceder al post..."
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        
                        <div>
                            <label for="published_at" class="block text-sm font-medium text-gray-700 mb-2">
                                Fecha de Publicación
                            </label>
                            <input type="datetime-local" 
                                   id="published_at" 
                                   name="published_at" 
                                   value="<?= $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : '' ?>"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        
                        <div class="flex space-x-3">
                            <button type="submit" 
                                    class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="bi bi-save mr-2"></i>
                                Actualizar Post
                            </button>
                            <button type="button" 
                                    onclick="saveDraft()"
                                    class="flex-1 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                                <i class="bi bi-file-earmark mr-2"></i>
                                Borrador
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Imagen Destacada -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                        <i class="bi bi-image mr-2"></i>
                        Imagen Destacada
                    </h3>
                    
                    <div class="space-y-4">
                        <?php if ($post->featured_image): ?>
                            <div id="currentImage" class="mb-4">
                                <img src="<?= e($post->featured_image) ?>" alt="Imagen actual" class="w-full h-32 object-cover rounded-lg mb-2">
                                <p class="text-xs text-gray-500">Imagen actual</p>
                            </div>
                        <?php endif; ?>
                        
                        <div id="imagePreview" class="hidden">
                            <img id="previewImg" src="" alt="Preview" class="w-full h-32 object-cover rounded-lg mb-2">
                            <p class="text-xs text-gray-500">Nueva imagen</p>
                        </div>
                        
                        <input type="file" 
                               id="featured_image" 
                               name="featured_image" 
                               accept="image/*"
                               onchange="previewImage(this)"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        
                        <div>
                            <label for="featured_image_url" class="block text-sm font-medium text-gray-700 mb-2">
                                O URL de imagen
                            </label>
                            <input type="url" 
                                   id="featured_image_url" 
                                   name="featured_image_url" 
                                   value="<?= e($post->featured_image_url) ?>"
                                   placeholder="https://ejemplo.com/imagen.jpg"
                                   onchange="previewImageFromUrl(this.value)"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        
                        <p class="text-xs text-gray-500">Recomendado: 1200x630px, máximo 2MB</p>
                    </div>
                </div>

                <!-- Categorías -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="300">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                        <i class="bi bi-folder mr-2"></i>
                        Categorías
                    </h3>
                    
                    <div class="space-y-2 max-h-64 overflow-y-auto">
                        <?php foreach ($categories as $category): ?>
                            <label class="flex items-center p-2 hover:bg-gray-50 rounded-lg cursor-pointer">
                                <input type="checkbox" 
                                       name="categories[]" 
                                       value="<?= $category->id ?>"
                                       <?= $post->categories->contains($category->id) ? 'checked' : '' ?>
                                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 mr-3">
                                <div class="flex items-center">
                                    <?php if ($category->icon): ?>
                                        <i class="<?= e($category->icon) ?> mr-2 text-sm" style="color: <?= e($category->color) ?>"></i>
                                    <?php endif; ?>
                                    <span class="text-sm"><?= e($category->name) ?></span>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="mt-4">
                        <a href="<?= url('/contents/categories/create') ?>" 
                           class="text-sm text-blue-600 hover:text-blue-800 transition-colors">
                            <i class="bi bi-plus mr-1"></i>
                            Crear nueva categoría
                        </a>
                    </div>
                </div>

                <!-- Tags -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" data-aos="fade-left" data-aos-delay="400">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                        <i class="bi bi-tags mr-2"></i>
                        Tags
                    </h3>
                    
                    <div>
                        <label for="tags_input" class="block text-sm font-medium text-gray-700 mb-2">
                            Etiquetas
                        </label>
                        <input type="text" 
                               id="tags_input" 
                               placeholder="Escribe tags separados por comas..."
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <input type="hidden" id="tags" name="tags" value="<?= e($post->tags->pluck('name')->join(',')) ?>">
                        
                        <div id="tagsDisplay" class="mt-3 flex flex-wrap gap-2">
                            <!-- Tags seleccionados aparecerán aquí -->
                        </div>
                        
                        <div class="mt-4">
                            <p class="text-sm font-medium text-gray-700 mb-2">Tags populares:</p>
                            <div class="flex flex-wrap gap-2">
                                <?php foreach ($tags->take(10) as $tag): ?>
                                    <button type="button" 
                                            onclick="addTag('<?= e($tag->name) ?>')"
                                            class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium hover:opacity-80 transition-opacity"
                                            style="background-color: <?= e($tag->color) ?>; color: white;">
                                        <?= e($tag->name) ?>
                                    </button>
                                <?php endforeach; ?>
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
// Funcionalidades del editor (mismas que en create.php)
function formatText(command) {
    document.execCommand(command, false, null);
    document.getElementById('content').focus();
}

function insertHeading(level) {
    const selection = window.getSelection();
    if (selection.rangeCount > 0) {
        const range = selection.getRangeAt(0);
        const heading = document.createElement(level);
        heading.textContent = 'Nuevo encabezado';
        range.insertNode(heading);
        range.setStartAfter(heading);
        range.setEndAfter(heading);
        selection.removeAllRanges();
        selection.addRange(range);
    }
    document.getElementById('content').focus();
}

function insertList(type) {
    const selection = window.getSelection();
    if (selection.rangeCount > 0) {
        const range = selection.getRangeAt(0);
        const list = document.createElement(type);
        const item = document.createElement('li');
        item.textContent = 'Elemento de lista';
        list.appendChild(item);
        range.insertNode(list);
    }
    document.getElementById('content').focus();
}

function insertQuote() {
    const selection = window.getSelection();
    if (selection.rangeCount > 0) {
        const range = selection.getRangeAt(0);
        const quote = document.createElement('blockquote');
        quote.textContent = 'Texto de la cita';
        range.insertNode(quote);
    }
    document.getElementById('content').focus();
}

function insertCode() {
    const selection = window.getSelection();
    if (selection.rangeCount > 0) {
        const range = selection.getRangeAt(0);
        const code = document.createElement('code');
        code.textContent = 'código';
        range.insertNode(code);
    }
    document.getElementById('content').focus();
}

function insertLink() {
    const url = prompt('Ingresa la URL:');
    if (url) {
        const selection = window.getSelection();
        if (selection.rangeCount > 0) {
            const range = selection.getRangeAt(0);
            const link = document.createElement('a');
            link.href = url;
            link.textContent = selection.toString() || url;
            range.insertNode(link);
        }
    }
    document.getElementById('content').focus();
}

// Generar slug automáticamente
function generateSlug() {
    const title = document.getElementById('title').value;
    const slug = title
        .toLowerCase()
        .replace(/[^a-z0-9 -]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .trim('-');
    document.getElementById('slug').value = slug;
}

// Auto-generar slug cuando cambie el título
document.getElementById('title').addEventListener('input', function() {
    if (!document.getElementById('slug').value) {
        generateSlug();
    }
});

// Manejar visibilidad
document.getElementById('visibility').addEventListener('change', function() {
    const passwordField = document.getElementById('passwordField');
    if (this.value === 'password_protected') {
        passwordField.classList.remove('hidden');
        document.getElementById('password').required = true;
    } else {
        passwordField.classList.add('hidden');
        document.getElementById('password').required = false;
    }
});

// Preview de imagen
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imagePreview').classList.remove('hidden');
            document.getElementById('currentImage').classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function previewImageFromUrl(url) {
    if (url) {
        document.getElementById('previewImg').src = url;
        document.getElementById('imagePreview').classList.remove('hidden');
        document.getElementById('currentImage').classList.add('hidden');
    }
}

// Manejo de tags
const selectedTags = new Set();

function addTag(tagName) {
    if (!selectedTags.has(tagName)) {
        selectedTags.add(tagName);
        updateTagsDisplay();
    }
}

function removeTag(tagName) {
    selectedTags.delete(tagName);
    updateTagsDisplay();
}

function updateTagsDisplay() {
    const display = document.getElementById('tagsDisplay');
    const hiddenInput = document.getElementById('tags');
    
    display.innerHTML = '';
    const tagsArray = Array.from(selectedTags);
    
    tagsArray.forEach(tag => {
        const tagElement = document.createElement('span');
        tagElement.className = 'inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800';
        tagElement.innerHTML = `
            ${tag}
            <button type="button" onclick="removeTag('${tag}')" class="ml-2 text-blue-600 hover:text-blue-800">
                <i class="bi bi-x"></i>
            </button>
        `;
        display.appendChild(tagElement);
    });
    
    hiddenInput.value = tagsArray.join(',');
}

// Agregar tags desde input
document.getElementById('tags_input').addEventListener('keypress', function(e) {
    if (e.key === 'Enter' || e.key === ',') {
        e.preventDefault();
        const tags = this.value.split(',').map(tag => tag.trim()).filter(tag => tag);
        tags.forEach(tag => addTag(tag));
        this.value = '';
    }
});

// Guardar como borrador
function saveDraft() {
    document.getElementById('status').value = 'draft';
    document.getElementById('postForm').submit();
}

// Inicializar tags con los valores existentes
document.addEventListener('DOMContentLoaded', function() {
    const tagsInput = document.getElementById('tags');
    if (tagsInput.value) {
        const tags = tagsInput.value.split(',');
        tags.forEach(tag => {
            if (tag.trim()) {
                selectedTags.add(tag.trim());
            }
        });
        updateTagsDisplay();
    }
});
</script>
<?php $this->stop() ?>
