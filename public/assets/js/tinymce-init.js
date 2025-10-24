/**
 * Inicialización de TinyMCE para el editor de texto rico
 */
function initTinyMCE(selector = 'textarea.rich-editor', options = {}) {
    // Configuración por defecto
    const defaultConfig = {
        selector: selector,
        height: 400,
        menubar: false,
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'media', 'table', 'help', 'wordcount', 'emoticons',
            'codesample', 'template', 'quickbars'
        ],
        toolbar: 'undo redo | blocks | ' +
            'bold italic forecolor backcolor | alignleft aligncenter ' +
            'alignright alignjustify | bullist numlist outdent indent | ' +
            'removeformat | help | link image media | code preview | ' +
            'emoticons | codesample | table | template',
        content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; font-size: 14px; line-height: 1.6; }',
        skin: 'oxide',
        content_css: 'default',
        branding: false,
        promotion: false,
        resize: true,
        statusbar: true,
        elementpath: true,
        paste_data_images: true,
        automatic_uploads: true,
        file_picker_types: 'image',
        file_picker_callback: function (callback, value, meta) {
            if (meta.filetype === 'image') {
                const input = document.createElement('input');
                input.setAttribute('type', 'file');
                input.setAttribute('accept', 'image/*');
                
                input.onchange = function () {
                    const file = this.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function () {
                            callback(reader.result, {
                                alt: file.name
                            });
                        };
                        reader.readAsDataURL(file);
                    }
                };
                
                input.click();
            }
        },
        setup: function (editor) {
            // Eventos personalizados
            editor.on('change', function () {
                editor.save();
            });
            
            editor.on('init', function () {
                console.log('TinyMCE initialized');
            });
        },
        // Configuración de idioma
        language: 'es',
        // Configuración de templates
        templates: [
            {
                title: 'Plantilla de Artículo',
                description: 'Plantilla básica para artículos de blog',
                content: '<h2>Introducción</h2><p>Escribe aquí la introducción de tu artículo...</p><h2>Desarrollo</h2><p>Desarrolla aquí el contenido principal...</p><h2>Conclusión</h2><p>Concluye tu artículo aquí...</p>'
            },
            {
                title: 'Plantilla de Noticia',
                description: 'Plantilla para noticias',
                content: '<h2>Resumen</h2><p>Resumen de la noticia...</p><h2>Detalles</h2><p>Detalles de la noticia...</p><h2>Impacto</h2><p>Impacto de la noticia...</p>'
            }
        ],
        // Configuración de códigos de muestra
        codesample_languages: [
            { text: 'HTML/XML', value: 'markup' },
            { text: 'JavaScript', value: 'javascript' },
            { text: 'CSS', value: 'css' },
            { text: 'PHP', value: 'php' },
            { text: 'Python', value: 'python' },
            { text: 'Java', value: 'java' },
            { text: 'C++', value: 'cpp' },
            { text: 'C#', value: 'csharp' },
            { text: 'SQL', value: 'sql' },
            { text: 'JSON', value: 'json' }
        ],
        // Configuración de emoticones
        emoticons_database: 'emojiimages',
        // Configuración de tabla
        table_default_attributes: {
            border: '1'
        },
        table_default_styles: {
            'border-collapse': 'collapse',
            'width': '100%'
        },
        // Configuración de enlaces
        link_default_protocol: 'https',
        // Configuración de medios
        media_live_embeds: true,
        // Configuración de búsqueda y reemplazo
        searchreplace_shortcuts: true,
        // Configuración de barras rápidas
        quickbars_selection_toolbar: 'bold italic | quicklink h2 h3 blockquote quickimage quicktable',
        quickbars_insert_toolbar: 'quickimage quicktable',
        // Configuración de autoguardado
        autosave_ask_before_unload: true,
        autosave_interval: '30s',
        autosave_retention: '2m',
        // Configuración de conteo de palabras
        wordcount: {
            show_word_count: true,
            show_char_count: true,
            show_paragraphs: true,
            show_reading_time: true
        }
    };

    // Combinar configuración por defecto con opciones personalizadas
    const config = { ...defaultConfig, ...options };

    // Inicializar TinyMCE
    if (typeof tinymce !== 'undefined') {
        tinymce.init(config);
    } else {
        console.error('TinyMCE no está cargado. Asegúrate de incluir el script de TinyMCE.');
    }
}

/**
 * Destruir instancias de TinyMCE
 */
function destroyTinyMCE(selector = 'textarea.rich-editor') {
    if (typeof tinymce !== 'undefined') {
        tinymce.remove(selector);
    }
}

/**
 * Obtener contenido del editor
 */
function getTinyMCEContent(selector = 'textarea.rich-editor') {
    if (typeof tinymce !== 'undefined') {
        const editor = tinymce.get(selector);
        return editor ? editor.getContent() : '';
    }
    return '';
}

/**
 * Establecer contenido del editor
 */
function setTinyMCEContent(selector = 'textarea.rich-editor', content = '') {
    if (typeof tinymce !== 'undefined') {
        const editor = tinymce.get(selector);
        if (editor) {
            editor.setContent(content);
        }
    }
}

/**
 * Auto-inicializar TinyMCE en elementos con clase 'rich-editor'
 */
document.addEventListener('DOMContentLoaded', function() {
    // Verificar si TinyMCE está cargado
    if (typeof tinymce !== 'undefined') {
        initTinyMCE();
    } else {
        // Esperar a que TinyMCE se cargue
        const checkTinyMCE = setInterval(function() {
            if (typeof tinymce !== 'undefined') {
                clearInterval(checkTinyMCE);
                initTinyMCE();
            }
        }, 100);
        
        // Timeout después de 10 segundos
        setTimeout(function() {
            clearInterval(checkTinyMCE);
            console.error('TinyMCE no se pudo cargar en 10 segundos');
        }, 10000);
    }
});

// Exportar funciones para uso global
window.initTinyMCE = initTinyMCE;
window.destroyTinyMCE = destroyTinyMCE;
window.getTinyMCEContent = getTinyMCEContent;
window.setTinyMCEContent = setTinyMCEContent;
