<?php
/**
 * Reportar Bug
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Reportar Bug'
]); ?>

<?php $this->start('main_content'); ?>

<!-- Header Section -->
<div class="bg-gradient-to-r from-red-600 to-red-700 rounded-lg shadow-sm">
    <div class="px-6 py-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl font-bold text-white">Reportar Bug</h1>
                <p class="mt-1 text-sm text-red-100">
                    Ayúdanos a mejorar el sistema reportando problemas
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="<?= url('/help') ?>"
                   class="inline-flex items-center justify-center px-4 py-2 bg-white text-red-600 border border-transparent rounded-lg font-semibold text-sm hover:bg-red-50 focus:bg-red-50 active:bg-red-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-red-600 transition ease-in-out duration-150 shadow-sm">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Volver a Ayuda
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Bug Report Form -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <form id="bugReportForm" class="space-y-6">
        <!-- Basic Information -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Información Básica</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Título del Bug *</label>
                    <input type="text" name="title" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                           placeholder="Descripción breve del problema">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Severidad *</label>
                    <select name="severity" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        <option value="">Seleccionar severidad</option>
                        <option value="critical">Crítica - Sistema no funciona</option>
                        <option value="high">Alta - Funcionalidad principal afectada</option>
                        <option value="medium">Media - Funcionalidad secundaria afectada</option>
                        <option value="low">Baja - Problema cosmético</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Bug Description -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Descripción Detallada *</label>
            <textarea name="description" rows="6" required
                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                      placeholder="Describe el problema en detalle. Incluye qué esperabas que pasara y qué pasó realmente."></textarea>
        </div>

        <!-- Steps to Reproduce -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Pasos para Reproducir *</label>
            <div class="space-y-2">
                <div class="flex items-center">
                    <span class="w-6 h-6 bg-red-100 text-red-600 rounded-full flex items-center justify-center text-sm font-semibold mr-3">1</span>
                    <input type="text" name="step1" required
                           class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                           placeholder="Primer paso">
                </div>
                <div class="flex items-center">
                    <span class="w-6 h-6 bg-red-100 text-red-600 rounded-full flex items-center justify-center text-sm font-semibold mr-3">2</span>
                    <input type="text" name="step2" required
                           class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                           placeholder="Segundo paso">
                </div>
                <div class="flex items-center">
                    <span class="w-6 h-6 bg-red-100 text-red-600 rounded-full flex items-center justify-center text-sm font-semibold mr-3">3</span>
                    <input type="text" name="step3" required
                           class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                           placeholder="Tercer paso">
                </div>
                <button type="button" onclick="addStep()" 
                        class="ml-9 text-sm text-red-600 hover:text-red-800 font-medium">
                    + Agregar otro paso
                </button>
            </div>
        </div>

        <!-- Expected vs Actual -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Resultado Esperado *</label>
                <textarea name="expected_result" rows="3" required
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                          placeholder="¿Qué esperabas que pasara?"></textarea>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Resultado Actual *</label>
                <textarea name="actual_result" rows="3" required
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                          placeholder="¿Qué pasó realmente?"></textarea>
            </div>
        </div>

        <!-- Environment Information -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Información del Entorno</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Navegador *</label>
                    <select name="browser" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        <option value="">Seleccionar navegador</option>
                        <option value="chrome">Google Chrome</option>
                        <option value="firefox">Mozilla Firefox</option>
                        <option value="safari">Safari</option>
                        <option value="edge">Microsoft Edge</option>
                        <option value="other">Otro</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Versión del Navegador</label>
                    <input type="text" name="browser_version"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                           placeholder="Ej: 91.0.4472.124">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sistema Operativo *</label>
                    <select name="operating_system" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        <option value="">Seleccionar SO</option>
                        <option value="windows">Windows</option>
                        <option value="macos">macOS</option>
                        <option value="linux">Linux</option>
                        <option value="android">Android</option>
                        <option value="ios">iOS</option>
                        <option value="other">Otro</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Dispositivo</label>
                    <select name="device"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        <option value="">Seleccionar dispositivo</option>
                        <option value="desktop">Escritorio</option>
                        <option value="laptop">Laptop</option>
                        <option value="tablet">Tablet</option>
                        <option value="mobile">Móvil</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Additional Information -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Información Adicional</h3>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">URL donde ocurrió el problema</label>
                    <input type="url" name="url"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                           placeholder="https://ejemplo.com/pagina">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Capturas de Pantalla</label>
                    <input type="file" name="screenshots" multiple accept="image/*"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                    <p class="text-sm text-gray-500 mt-1">Puedes subir múltiples imágenes (PNG, JPG, GIF)</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Información Adicional</label>
                    <textarea name="additional_info" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                              placeholder="Cualquier información adicional que pueda ser útil..."></textarea>
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Información de Contacto</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                    <input type="email" name="email" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                           placeholder="tu@email.com">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nombre</label>
                    <input type="text" name="name"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                           placeholder="Tu nombre">
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
            <button type="button" onclick="resetForm()"
                    class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-colors">
                <i class="bi bi-arrow-clockwise mr-2"></i>
                Limpiar Formulario
            </button>
            <button type="submit"
                    class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors">
                <i class="bi bi-bug mr-2"></i>
                Reportar Bug
            </button>
        </div>
    </form>
</div>

<!-- Bug Report Guidelines -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Guías para Reportar Bugs</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h3 class="text-lg font-medium text-gray-900 mb-3">✅ Incluir</h3>
            <ul class="space-y-2 text-sm text-gray-700">
                <li class="flex items-start">
                    <i class="bi bi-check-circle text-green-500 mr-2 mt-0.5"></i>
                    Descripción clara y detallada del problema
                </li>
                <li class="flex items-start">
                    <i class="bi bi-check-circle text-green-500 mr-2 mt-0.5"></i>
                    Pasos exactos para reproducir el bug
                </li>
                <li class="flex items-start">
                    <i class="bi bi-check-circle text-green-500 mr-2 mt-0.5"></i>
                    Capturas de pantalla o videos
                </li>
                <li class="flex items-start">
                    <i class="bi bi-check-circle text-green-500 mr-2 mt-0.5"></i>
                    Información del navegador y sistema
                </li>
                <li class="flex items-start">
                    <i class="bi bi-check-circle text-green-500 mr-2 mt-0.5"></i>
                    URL donde ocurrió el problema
                </li>
            </ul>
        </div>
        
        <div>
            <h3 class="text-lg font-medium text-gray-900 mb-3">❌ Evitar</h3>
            <ul class="space-y-2 text-sm text-gray-700">
                <li class="flex items-start">
                    <i class="bi bi-x-circle text-red-500 mr-2 mt-0.5"></i>
                    Reportes vagos como "no funciona"
                </li>
                <li class="flex items-start">
                    <i class="bi bi-x-circle text-red-500 mr-2 mt-0.5"></i>
                    Múltiples problemas en un solo reporte
                </li>
                <li class="flex items-start">
                    <i class="bi bi-x-circle text-red-500 mr-2 mt-0.5"></i>
                    Información personal sensible
                </li>
                <li class="flex items-start">
                    <i class="bi bi-x-circle text-red-500 mr-2 mt-0.5"></i>
                    Reportes duplicados
                </li>
                <li class="flex items-start">
                    <i class="bi bi-x-circle text-red-500 mr-2 mt-0.5"></i>
                    Usar el sistema para solicitudes de features
                </li>
            </ul>
        </div>
    </div>
</div>

<!-- Recent Bug Reports -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-4">Bugs Reportados Recientemente</h2>
    
    <div class="space-y-3">
        <div class="flex items-center p-3 bg-red-50 border border-red-200 rounded-lg">
            <i class="bi bi-bug text-red-600 mr-3"></i>
            <div class="flex-1">
                <div class="font-medium text-red-800">Error en validación de formularios</div>
                <div class="text-sm text-red-700">Reportado hace 2 horas - Severidad: Alta</div>
            </div>
            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">En Revisión</span>
        </div>
        
        <div class="flex items-center p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
            <i class="bi bi-bug text-yellow-600 mr-3"></i>
            <div class="flex-1">
                <div class="font-medium text-yellow-800">Problema con carga de imágenes</div>
                <div class="text-sm text-yellow-700">Reportado hace 1 día - Severidad: Media</div>
            </div>
            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Asignado</span>
        </div>
        
        <div class="flex items-center p-3 bg-green-50 border border-green-200 rounded-lg">
            <i class="bi bi-bug text-green-600 mr-3"></i>
            <div class="flex-1">
                <div class="font-medium text-green-800">Error en menú de navegación</div>
                <div class="text-sm text-green-700">Reportado hace 3 días - Severidad: Baja</div>
            </div>
            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Resuelto</span>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div id="successModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100">
                <i class="bi bi-check text-green-600 text-xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mt-4">¡Bug Reportado!</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500">Tu reporte ha sido enviado exitosamente. Te contactaremos pronto.</p>
            </div>
            <div class="items-center px-4 py-3">
                <button onclick="closeSuccessModal()" 
                        class="px-4 py-2 bg-green-600 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-300">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
let stepCount = 3;

function addStep() {
    stepCount++;
    const stepsContainer = document.querySelector('.space-y-2');
    const addButton = document.querySelector('button[onclick="addStep()"]');
    
    const newStep = document.createElement('div');
    newStep.className = 'flex items-center';
    newStep.innerHTML = `
        <span class="w-6 h-6 bg-red-100 text-red-600 rounded-full flex items-center justify-center text-sm font-semibold mr-3">${stepCount}</span>
        <input type="text" name="step${stepCount}" required
               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
               placeholder="Paso ${stepCount}">
    `;
    
    stepsContainer.insertBefore(newStep, addButton.parentNode);
}

function resetForm() {
    if (confirm('¿Estás seguro de que quieres limpiar el formulario?')) {
        document.getElementById('bugReportForm').reset();
        // Reset steps to 3
        const steps = document.querySelectorAll('.space-y-2 > div');
        for (let i = 3; i < steps.length - 1; i++) {
            steps[i].remove();
        }
        stepCount = 3;
    }
}

function closeSuccessModal() {
    document.getElementById('successModal').classList.add('hidden');
}

document.getElementById('bugReportForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Show loading state
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="bi bi-arrow-clockwise animate-spin mr-2"></i>Enviando...';
    submitBtn.disabled = true;
    
    // Simulate form submission
    setTimeout(() => {
        // Show success modal
        document.getElementById('successModal').classList.remove('hidden');
        
        // Reset form
        this.reset();
        stepCount = 3;
        
        // Reset button
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 2000);
});

// Auto-save functionality
let autoSaveTimeout;
document.getElementById('bugReportForm').addEventListener('change', function() {
    clearTimeout(autoSaveTimeout);
    autoSaveTimeout = setTimeout(() => {
        // Auto-save form data to localStorage
        const formData = new FormData(this);
        const data = Object.fromEntries(formData);
        localStorage.setItem('bugReportDraft', JSON.stringify(data));
        console.log('Draft saved');
    }, 2000);
});

// Load draft on page load
window.addEventListener('load', function() {
    const draft = localStorage.getItem('bugReportDraft');
    if (draft) {
        const data = JSON.parse(draft);
        // Populate form with draft data
        Object.keys(data).forEach(key => {
            const element = document.querySelector(`[name="${key}"]`);
            if (element) {
                element.value = data[key];
            }
        });
    }
});

// Clear draft on successful submission
document.getElementById('bugReportForm').addEventListener('submit', function() {
    localStorage.removeItem('bugReportDraft');
});
</script>
<?php $this->stop(); ?>
