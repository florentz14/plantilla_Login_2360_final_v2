<?php
/**
 * Guías de Issue Tracking
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Guías de Issue Tracking'
]); ?>

<?php $this->start('main_content'); ?>

<!-- Header Section -->
<div class="bg-gradient-to-r from-purple-600 to-purple-700 rounded-lg shadow-sm">
    <div class="px-6 py-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl font-bold text-white">Guías de Issue Tracking</h1>
                <p class="mt-1 text-sm text-purple-100">
                    Aprende a usar el sistema de seguimiento de issues de manera efectiva
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="<?= url('/help') ?>"
                   class="inline-flex items-center justify-center px-4 py-2 bg-white text-purple-600 border border-transparent rounded-lg font-semibold text-sm hover:bg-purple-50 focus:bg-purple-50 active:bg-purple-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-purple-600 transition ease-in-out duration-150 shadow-sm">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Volver a Ayuda
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Start Guide -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Guía de Inicio Rápido</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="text-center p-4 bg-blue-50 rounded-lg">
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="bi bi-plus-circle text-blue-600 text-xl"></i>
            </div>
            <h3 class="font-semibold text-blue-800 mb-2">1. Crear Issue</h3>
            <p class="text-sm text-blue-700">Comienza creando tu primer issue con título y descripción clara</p>
        </div>
        
        <div class="text-center p-4 bg-green-50 rounded-lg">
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="bi bi-people text-green-600 text-xl"></i>
            </div>
            <h3 class="font-semibold text-green-800 mb-2">2. Asignar</h3>
            <p class="text-sm text-green-700">Asigna el issue a un miembro del equipo responsable</p>
        </div>
        
        <div class="text-center p-4 bg-purple-50 rounded-lg">
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="bi bi-check-circle text-purple-600 text-xl"></i>
            </div>
            <h3 class="font-semibold text-purple-800 mb-2">3. Resolver</h3>
            <p class="text-sm text-purple-700">Marca como resuelto cuando el problema esté solucionado</p>
        </div>
    </div>
</div>

<!-- Issue Types -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Tipos de Issues</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
            <div class="flex items-center mb-2">
                <i class="bi bi-bug text-red-600 mr-2"></i>
                <span class="font-semibold text-red-800">Bug</span>
            </div>
            <p class="text-sm text-red-700">Error o problema en el sistema que necesita corrección</p>
        </div>
        
        <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <div class="flex items-center mb-2">
                <i class="bi bi-lightbulb text-blue-600 mr-2"></i>
                <span class="font-semibold text-blue-800">Feature</span>
            </div>
            <p class="text-sm text-blue-700">Nueva funcionalidad o mejora solicitada</p>
        </div>
        
        <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
            <div class="flex items-center mb-2">
                <i class="bi bi-exclamation-triangle text-yellow-600 mr-2"></i>
                <span class="font-semibold text-yellow-800">Task</span>
            </div>
            <p class="text-sm text-yellow-700">Tarea específica que debe completarse</p>
        </div>
        
        <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
            <div class="flex items-center mb-2">
                <i class="bi bi-question-circle text-green-600 mr-2"></i>
                <span class="font-semibold text-green-800">Question</span>
            </div>
            <p class="text-sm text-green-700">Pregunta o consulta que necesita respuesta</p>
        </div>
    </div>
</div>

<!-- Priority Levels -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Niveles de Prioridad</h2>
    
    <div class="space-y-3">
        <div class="flex items-center p-3 bg-red-50 border border-red-200 rounded-lg">
            <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center mr-3">
                <span class="text-red-600 font-bold">1</span>
            </div>
            <div>
                <div class="font-semibold text-red-800">Crítica</div>
                <div class="text-sm text-red-700">Problema que impide el funcionamiento del sistema</div>
            </div>
        </div>
        
        <div class="flex items-center p-3 bg-orange-50 border border-orange-200 rounded-lg">
            <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center mr-3">
                <span class="text-orange-600 font-bold">2</span>
            </div>
            <div>
                <div class="font-semibold text-orange-800">Alta</div>
                <div class="text-sm text-orange-700">Problema importante que afecta funcionalidades principales</div>
            </div>
        </div>
        
        <div class="flex items-center p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
            <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center mr-3">
                <span class="text-yellow-600 font-bold">3</span>
            </div>
            <div>
                <div class="font-semibold text-yellow-800">Media</div>
                <div class="text-sm text-yellow-700">Problema moderado que puede esperar</div>
            </div>
        </div>
        
        <div class="flex items-center p-3 bg-green-50 border border-green-200 rounded-lg">
            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">
                <span class="text-green-600 font-bold">4</span>
            </div>
            <div>
                <div class="font-semibold text-green-800">Baja</div>
                <div class="text-sm text-green-700">Mejora menor o problema cosmético</div>
            </div>
        </div>
    </div>
</div>

<!-- Status Workflow -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Flujo de Estados</h2>
    
    <div class="flex flex-col md:flex-row items-center justify-between space-y-4 md:space-y-0 md:space-x-4">
        <div class="flex items-center p-3 bg-gray-50 border border-gray-200 rounded-lg">
            <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center mr-3">
                <i class="bi bi-plus text-gray-600"></i>
            </div>
            <div>
                <div class="font-semibold text-gray-800">Nuevo</div>
                <div class="text-sm text-gray-600">Issue recién creado</div>
            </div>
        </div>
        
        <div class="hidden md:block text-gray-400">
            <i class="bi bi-arrow-right text-xl"></i>
        </div>
        
        <div class="flex items-center p-3 bg-blue-50 border border-blue-200 rounded-lg">
            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                <i class="bi bi-play text-blue-600"></i>
            </div>
            <div>
                <div class="font-semibold text-blue-800">En Progreso</div>
                <div class="text-sm text-blue-600">Trabajando en el issue</div>
            </div>
        </div>
        
        <div class="hidden md:block text-gray-400">
            <i class="bi bi-arrow-right text-xl"></i>
        </div>
        
        <div class="flex items-center p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
            <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center mr-3">
                <i class="bi bi-pause text-yellow-600"></i>
            </div>
            <div>
                <div class="font-semibold text-yellow-800">En Revisión</div>
                <div class="text-sm text-yellow-600">Esperando aprobación</div>
            </div>
        </div>
        
        <div class="hidden md:block text-gray-400">
            <i class="bi bi-arrow-right text-xl"></i>
        </div>
        
        <div class="flex items-center p-3 bg-green-50 border border-green-200 rounded-lg">
            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">
                <i class="bi bi-check text-green-600"></i>
            </div>
            <div>
                <div class="font-semibold text-green-800">Resuelto</div>
                <div class="text-sm text-green-600">Issue completado</div>
            </div>
        </div>
    </div>
</div>

<!-- Best Practices -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Mejores Prácticas</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h3 class="text-lg font-medium text-gray-900 mb-3">✅ Hacer</h3>
            <ul class="space-y-2 text-sm text-gray-700">
                <li class="flex items-start">
                    <i class="bi bi-check-circle text-green-500 mr-2 mt-0.5"></i>
                    Usar títulos descriptivos y claros
                </li>
                <li class="flex items-start">
                    <i class="bi bi-check-circle text-green-500 mr-2 mt-0.5"></i>
                    Proporcionar pasos para reproducir el problema
                </li>
                <li class="flex items-start">
                    <i class="bi bi-check-circle text-green-500 mr-2 mt-0.5"></i>
                    Incluir capturas de pantalla cuando sea necesario
                </li>
                <li class="flex items-start">
                    <i class="bi bi-check-circle text-green-500 mr-2 mt-0.5"></i>
                    Asignar la prioridad correcta
                </li>
                <li class="flex items-start">
                    <i class="bi bi-check-circle text-green-500 mr-2 mt-0.5"></i>
                    Actualizar el estado regularmente
                </li>
            </ul>
        </div>
        
        <div>
            <h3 class="text-lg font-medium text-gray-900 mb-3">❌ Evitar</h3>
            <ul class="space-y-2 text-sm text-gray-700">
                <li class="flex items-start">
                    <i class="bi bi-x-circle text-red-500 mr-2 mt-0.5"></i>
                    Títulos vagos como "Error" o "Problema"
                </li>
                <li class="flex items-start">
                    <i class="bi bi-x-circle text-red-500 mr-2 mt-0.5"></i>
                    Crear issues duplicados
                </li>
                <li class="flex items-start">
                    <i class="bi bi-x-circle text-red-500 mr-2 mt-0.5"></i>
                    Dejar issues sin asignar por mucho tiempo
                </li>
                <li class="flex items-start">
                    <i class="bi bi-x-circle text-red-500 mr-2 mt-0.5"></i>
                    Usar el sistema para conversaciones generales
                </li>
                <li class="flex items-start">
                    <i class="bi bi-x-circle text-red-500 mr-2 mt-0.5"></i>
                    Cerrar issues sin verificar la solución
                </li>
            </ul>
        </div>
    </div>
</div>

<!-- Templates -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Plantillas de Issues</h2>
    
    <div class="space-y-4">
        <!-- Bug Report Template -->
        <div class="border border-gray-200 rounded-lg p-4">
            <h3 class="text-lg font-medium text-gray-900 mb-3">Reporte de Bug</h3>
            <div class="bg-gray-50 rounded-lg p-3 text-sm font-mono">
                <div><strong>Título:</strong> [Descripción breve del problema]</div>
                <div><strong>Descripción:</strong></div>
                <div>• ¿Qué pasó?</div>
                <div>• ¿Qué esperabas que pasara?</div>
                <div>• ¿Cuándo ocurrió?</div>
                <div><strong>Pasos para reproducir:</strong></div>
                <div>1. [Paso 1]</div>
                <div>2. [Paso 2]</div>
                <div>3. [Paso 3]</div>
                <div><strong>Información adicional:</strong></div>
                <div>• Navegador: [Chrome, Firefox, etc.]</div>
                <div>• Sistema operativo: [Windows, Mac, Linux]</div>
                <div>• Capturas de pantalla: [Si aplica]</div>
            </div>
        </div>

        <!-- Feature Request Template -->
        <div class="border border-gray-200 rounded-lg p-4">
            <h3 class="text-lg font-medium text-gray-900 mb-3">Solicitud de Feature</h3>
            <div class="bg-gray-50 rounded-lg p-3 text-sm font-mono">
                <div><strong>Título:</strong> [Nombre de la funcionalidad]</div>
                <div><strong>Descripción:</strong></div>
                <div>• ¿Qué funcionalidad necesitas?</div>
                <div>• ¿Por qué es importante?</div>
                <div>• ¿Cómo debería funcionar?</div>
                <div><strong>Casos de uso:</strong></div>
                <div>• [Escenario 1]</div>
                <div>• [Escenario 2]</div>
                <div><strong>Criterios de aceptación:</strong></div>
                <div>• [Criterio 1]</div>
                <div>• [Criterio 2]</div>
            </div>
        </div>
    </div>
</div>

<!-- Keyboard Shortcuts -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Atajos de Teclado</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="space-y-2">
            <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                <span class="text-sm font-medium">Crear nuevo issue</span>
                <kbd class="px-2 py-1 bg-gray-200 text-gray-800 text-xs rounded">Ctrl + N</kbd>
            </div>
            <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                <span class="text-sm font-medium">Buscar issues</span>
                <kbd class="px-2 py-1 bg-gray-200 text-gray-800 text-xs rounded">Ctrl + F</kbd>
            </div>
            <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                <span class="text-sm font-medium">Filtrar por estado</span>
                <kbd class="px-2 py-1 bg-gray-200 text-gray-800 text-xs rounded">Ctrl + S</kbd>
            </div>
        </div>
        
        <div class="space-y-2">
            <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                <span class="text-sm font-medium">Asignar a mí</span>
                <kbd class="px-2 py-1 bg-gray-200 text-gray-800 text-xs rounded">Ctrl + A</kbd>
            </div>
            <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                <span class="text-sm font-medium">Marcar como resuelto</span>
                <kbd class="px-2 py-1 bg-gray-200 text-gray-800 text-xs rounded">Ctrl + R</kbd>
            </div>
            <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                <span class="text-sm font-medium">Ayuda</span>
                <kbd class="px-2 py-1 bg-gray-200 text-gray-800 text-xs rounded">F1</kbd>
            </div>
        </div>
    </div>
</div>

<!-- Related Resources -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Recursos Relacionados</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <a href="<?= url('/help/api-docs') ?>" 
           class="flex items-center p-4 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition-colors">
            <i class="bi bi-code-slash text-blue-600 text-2xl mr-3"></i>
            <div>
                <div class="font-medium text-blue-800">Documentación API</div>
                <div class="text-sm text-blue-700">Integra issues con la API</div>
            </div>
        </a>
        
        <a href="<?= url('/help/support') ?>" 
           class="flex items-center p-4 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 transition-colors">
            <i class="bi bi-headset text-green-600 text-2xl mr-3"></i>
            <div>
                <div class="font-medium text-green-800">Soporte Técnico</div>
                <div class="text-sm text-green-700">Obtén ayuda personalizada</div>
            </div>
        </a>
        
        <a href="<?= url('/help/faq') ?>" 
           class="flex items-center p-4 bg-purple-50 border border-purple-200 rounded-lg hover:bg-purple-100 transition-colors">
            <i class="bi bi-patch-question text-purple-600 text-2xl mr-3"></i>
            <div>
                <div class="font-medium text-purple-800">Preguntas Frecuentes</div>
                <div class="text-sm text-purple-700">Respuestas a dudas comunes</div>
            </div>
        </a>
        
        <a href="<?= url('/tools/api-testing') ?>" 
           class="flex items-center p-4 bg-yellow-50 border border-yellow-200 rounded-lg hover:bg-yellow-100 transition-colors">
            <i class="bi bi-tools text-yellow-600 text-2xl mr-3"></i>
            <div>
                <div class="font-medium text-yellow-800">Herramientas de Prueba</div>
                <div class="text-sm text-yellow-700">Prueba la API en tiempo real</div>
            </div>
        </a>
    </div>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
// Copy templates to clipboard
document.querySelectorAll('.bg-gray-50').forEach(template => {
    template.addEventListener('click', function() {
        const text = this.textContent;
        navigator.clipboard.writeText(text).then(() => {
            // Show temporary success message
            const originalHTML = this.innerHTML;
            this.innerHTML = '<div class="text-green-600 font-semibold">¡Plantilla copiada al portapapeles!</div>';
            
            setTimeout(() => {
                this.innerHTML = originalHTML;
            }, 2000);
        });
    });
    
    template.style.cursor = 'pointer';
    template.title = 'Click para copiar plantilla';
});
</script>
<?php $this->stop(); ?>
