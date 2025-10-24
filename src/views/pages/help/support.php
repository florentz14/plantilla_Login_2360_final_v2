<?php
/**
 * Soporte Técnico
 */
?>

<?php $this->layout('layouts/main', [
    'title' => 'Soporte Técnico'
]) ?>

<?php $this->start('main_content') ?>
<div class="space-y-8">
    <!-- Información de contacto -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Soporte por Email -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl hover:bg-white/15 transition-all duration-300">
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-envelope text-blue-400 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-2">Email</h3>
                <p class="text-white/70 mb-4">Respuesta en 24 horas</p>
                <a href="mailto:soporte@novasolutions.com" 
                   class="inline-flex items-center bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                    <i class="bi bi-envelope mr-2"></i>
                    Enviar Email
                </a>
            </div>
        </div>

        <!-- Soporte por Teléfono -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl hover:bg-white/15 transition-all duration-300">
            <div class="text-center">
                <div class="w-16 h-16 bg-green-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-telephone text-green-400 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-2">Teléfono</h3>
                <p class="text-white/70 mb-4">Lunes a Viernes 9:00 - 18:00</p>
                <a href="tel:+1234567890" 
                   class="inline-flex items-center bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                    <i class="bi bi-telephone mr-2"></i>
                    Llamar Ahora
                </a>
            </div>
        </div>

        <!-- Chat en Vivo -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl hover:bg-white/15 transition-all duration-300">
            <div class="text-center">
                <div class="w-16 h-16 bg-purple-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-chat-dots text-purple-400 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-2">Chat en Vivo</h3>
                <p class="text-white/70 mb-4">Respuesta inmediata</p>
                <button class="inline-flex items-center bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                    <i class="bi bi-chat-dots mr-2"></i>
                    Iniciar Chat
                </button>
            </div>
        </div>
    </div>

    <!-- Formulario de soporte -->
    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl">
        <h2 class="text-2xl font-bold text-white mb-6">Enviar Solicitud de Soporte</h2>
        
        <form class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-white font-semibold mb-2">Nombre Completo</label>
                    <input type="text" 
                           class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-lg text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Tu nombre completo">
                </div>
                
                <div>
                    <label class="block text-white font-semibold mb-2">Email</label>
                    <input type="email" 
                           class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-lg text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="tu@email.com">
                </div>
            </div>

            <div>
                <label class="block text-white font-semibold mb-2">Tipo de Problema</label>
                <select class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Selecciona un tipo</option>
                    <option value="login">Problema de inicio de sesión</option>
                    <option value="permissions">Problema de permisos</option>
                    <option value="performance">Problema de rendimiento</option>
                    <option value="bug">Error en el sistema</option>
                    <option value="feature">Solicitud de funcionalidad</option>
                    <option value="other">Otro</option>
                </select>
            </div>

            <div>
                <label class="block text-white font-semibold mb-2">Prioridad</label>
                <div class="flex space-x-4">
                    <label class="flex items-center">
                        <input type="radio" name="priority" value="low" class="text-blue-500">
                        <span class="ml-2 text-white/70">Baja</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="priority" value="medium" class="text-blue-500" checked>
                        <span class="ml-2 text-white/70">Media</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="priority" value="high" class="text-blue-500">
                        <span class="ml-2 text-white/70">Alta</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="priority" value="urgent" class="text-blue-500">
                        <span class="ml-2 text-white/70">Urgente</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-white font-semibold mb-2">Descripción del Problema</label>
                <textarea rows="6" 
                          class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-lg text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                          placeholder="Describe detalladamente el problema que estás experimentando..."></textarea>
            </div>

            <div>
                <label class="block text-white font-semibold mb-2">Pasos para Reproducir</label>
                <textarea rows="4" 
                          class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-lg text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                          placeholder="1. Paso uno...&#10;2. Paso dos...&#10;3. Paso tres..."></textarea>
            </div>

            <div>
                <label class="block text-white font-semibold mb-2">Información Adicional</label>
                <textarea rows="3" 
                          class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-lg text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                          placeholder="Información adicional que pueda ser útil..."></textarea>
            </div>

            <div class="flex items-center">
                <input type="checkbox" id="urgent" class="text-blue-500">
                <label for="urgent" class="ml-2 text-white/70">
                    Marcar como urgente (solo para problemas críticos)
                </label>
            </div>

            <div class="flex justify-end">
                <button type="submit" 
                        class="bg-blue-500 hover:bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold transition-colors duration-200">
                    <i class="bi bi-send mr-2"></i>
                    Enviar Solicitud
                </button>
            </div>
        </form>
    </div>

    <!-- Preguntas frecuentes rápidas -->
    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 shadow-xl">
        <h2 class="text-2xl font-bold text-white mb-6">Preguntas Frecuentes</h2>
        
        <div class="space-y-4">
            <div class="bg-white/5 rounded-lg p-4">
                <h3 class="text-lg font-semibold text-white mb-2">¿Cuánto tiempo toma resolver un problema?</h3>
                <p class="text-white/70">El tiempo de respuesta depende de la prioridad del problema. Los problemas urgentes se resuelven en menos de 2 horas, mientras que los problemas de baja prioridad pueden tomar hasta 48 horas.</p>
            </div>

            <div class="bg-white/5 rounded-lg p-4">
                <h3 class="text-lg font-semibold text-white mb-2">¿Qué información necesito proporcionar?</h3>
                <p class="text-white/70">Para resolver tu problema más rápidamente, incluye: descripción detallada, pasos para reproducir, capturas de pantalla si es posible, y tu información de usuario.</p>
            </div>

            <div class="bg-white/5 rounded-lg p-4">
                <h3 class="text-lg font-semibold text-white mb-2">¿Puedo cancelar una solicitud de soporte?</h3>
                <p class="text-white/70">Sí, puedes cancelar una solicitud de soporte enviando un email a soporte@novasolutions.com con el número de ticket.</p>
            </div>

            <div class="bg-white/5 rounded-lg p-4">
                <h3 class="text-lg font-semibold text-white mb-2">¿Hay soporte disponible los fines de semana?</h3>
                <p class="text-white/70">El soporte por email está disponible 24/7, pero el soporte por teléfono y chat solo está disponible de lunes a viernes de 9:00 a 18:00.</p>
            </div>
        </div>
    </div>

    <!-- Información de contacto adicional -->
    <div class="bg-gradient-to-r from-indigo-500/20 to-purple-500/20 backdrop-blur-sm rounded-2xl p-6 shadow-xl border border-indigo-500/30">
        <div class="text-center">
            <h3 class="text-xl font-semibold text-white mb-4">Información de Contacto</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-white/70">
                <div>
                    <i class="bi bi-envelope text-2xl text-blue-400 mb-2"></i>
                    <p class="font-semibold">Email</p>
                    <p>soporte@novasolutions.com</p>
                </div>
                <div>
                    <i class="bi bi-telephone text-2xl text-green-400 mb-2"></i>
                    <p class="font-semibold">Teléfono</p>
                    <p>+1 (555) 123-4567</p>
                </div>
                <div>
                    <i class="bi bi-clock text-2xl text-purple-400 mb-2"></i>
                    <p class="font-semibold">Horario</p>
                    <p>Lun - Vie: 9:00 - 18:00</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->stop() ?>
