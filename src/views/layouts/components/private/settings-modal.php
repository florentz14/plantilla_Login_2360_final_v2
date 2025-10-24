<!-- Settings Modal (Alpine.js) -->
<div x-data="settingsModal()" x-init="init()" x-cloak>

  <!-- Trigger de ejemplo (opcional) -->
  <!-- <button @click="open()">Abrir Configuraciones</button> -->

  <!-- Overlay -->
  <div x-show="openSettingsModal" 
       x-transition:enter="transition ease-out duration-300"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       x-transition:leave="transition ease-in duration-200"
       x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0"
       class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[9998] flex items-center justify-center p-4 sm:p-6"
       @click="close()"
       @keydown.escape.window="close()"
       style="display:none;">
    
    <!-- Modal -->
    <div x-show="openSettingsModal"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform scale-95 translate-y-4"
         x-transition:enter-end="opacity-100 transform scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 transform scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 transform scale-95 translate-y-4"
         class="bg-white dark:bg-gray-900 rounded-3xl shadow-2xl ring-1 ring-black/10 w-full max-w-7xl max-h-[95vh] flex flex-col overflow-hidden z-[9999]"
         @click.stop
         role="dialog" aria-modal="true" aria-labelledby="settings-modal-title"
         style="display:none;">

      <!-- Header -->
      <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 px-6 sm:px-8 py-6 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%23ffffff&quot; fill-opacity=&quot;0.1&quot;%3E%3Ccircle cx=&quot;7&quot; cy=&quot;7&quot; r=&quot;1&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-30"></div>
        <div class="relative flex items-center justify-between">
          <div class="flex items-center space-x-4">
            <div class="bg-white/20 backdrop-blur-sm p-3 rounded-2xl shadow-lg">
              <i class="bi bi-gear-fill text-2xl sm:text-3xl"></i>
            </div>
            <div>
              <h2 id="settings-modal-title" class="text-2xl sm:text-3xl font-bold tracking-tight">Configuraciones</h2>
              <p class="text-blue-100 text-sm sm:text-base opacity-90">Personaliza tu experiencia en el dashboard</p>
            </div>
          </div>
          <div class="flex items-center space-x-2">
            <button @click="close()" 
                    class="hidden sm:flex bg-white/20 hover:bg-white/30 p-2 rounded-xl transition-all duration-200 hover:scale-105"
                    title="Minimizar" aria-label="Minimizar">
              <i class="bi bi-dash-lg text-lg"></i>
            </button>
            <button @click="close()" 
                    class="bg-white/20 hover:bg-white/30 p-2 rounded-xl transition-all duration-200 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-white/50"
                    title="Cerrar" aria-label="Cerrar">
              <i class="bi bi-x-lg text-lg sm:text-xl"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Content -->
      <div class="flex-1 overflow-hidden">
        <div class="h-full overflow-y-auto scrollbar-thin scrollbar-thumb-gray-300 scrollbar-track-gray-100 hover:scrollbar-thumb-gray-400">
          <div class="p-6 sm:p-8 grid grid-cols-1 xl:grid-cols-2 gap-8">

            <!-- Columna Izquierda -->
            <div class="space-y-8">
              <!-- Acciones Rápidas -->
              <div class="p-4 bg-gradient-to-r from-gray-50 to-blue-50 dark:from-gray-800 dark:to-blue-900/20 rounded-2xl border border-gray-200 dark:border-gray-700">
                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3 flex items-center">
                  <i class="bi bi-lightning-charge text-yellow-500 mr-2"></i>
                  Acciones rápidas
                </h3>
                <div class="flex flex-wrap gap-2">
                  <button @click="resetSettings" class="px-3 py-1.5 text-xs bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600">
                    <i class="bi bi-arrow-clockwise mr-1"></i> Resetear
                  </button>
                  <button @click="exportSettings" class="px-3 py-1.5 text-xs bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600">
                    <i class="bi bi-download mr-1"></i> Exportar
                  </button>
                  <button @click="triggerImport" class="px-3 py-1.5 text-xs bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600">
                    <i class="bi bi-upload mr-1"></i> Importar
                  </button>
                  <input type="file" class="hidden" x-ref="importFile" accept="application/json" @change="importSettings">
                </div>
              </div>

              <!-- Tema y Apariencia -->
              <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-6">
                  <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 flex items-center">
                    <div class="bg-blue-100 dark:bg-blue-900/30 p-2 rounded-xl mr-3">
                      <i class="bi bi-palette text-blue-600 dark:text-blue-400"></i>
                    </div>
                    Tema y apariencia
                  </h3>
                  <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300 text-xs rounded-full font-medium">Nuevo</span>
                </div>

                <div class="space-y-6">
                  <!-- Modo de tema -->
                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-4">Modo</label>
                    <div class="grid grid-cols-3 gap-3">
                      <label class="group cursor-pointer">
                        <input type="radio" name="theme" value="dark" x-model="settings.theme" class="sr-only">
                        <div :class="settings.theme==='dark' ? 'border-blue-300 bg-blue-50 dark:bg-blue-900/20 dark:border-blue-600' : 'border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700'"
                             class="relative p-4 rounded-xl border-2 transition-all duration-200">
                          <div class="w-full h-16 bg-gray-900 rounded-lg mb-3 flex items-center justify-center">
                            <i class="bi bi-moon-fill text-yellow-400 text-xl"></i>
                          </div>
                          <div class="text-center">
                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100">Oscuro</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">Ambientes con poca luz</div>
                          </div>
                        </div>
                      </label>

                      <label class="group cursor-pointer">
                        <input type="radio" name="theme" value="light" x-model="settings.theme" class="sr-only">
                        <div :class="settings.theme==='light' ? 'border-blue-300 bg-blue-50 dark:bg-blue-900/20 dark:border-blue-600' : 'border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700'"
                             class="relative p-4 rounded-xl border-2 transition-all duration-200">
                          <div class="w-full h-16 bg-gray-100 rounded-lg mb-3 flex items-center justify-center">
                            <i class="bi bi-sun-fill text-yellow-500 text-xl"></i>
                          </div>
                          <div class="text-center">
                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100">Claro</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">Clásico y limpio</div>
                          </div>
                        </div>
                      </label>

                      <label class="group cursor-pointer">
                        <input type="radio" name="theme" value="auto" x-model="settings.theme" class="sr-only">
                        <div :class="settings.theme==='auto' ? 'border-blue-300 bg-blue-50 dark:bg-blue-900/20 dark:border-blue-600' : 'border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700'"
                             class="relative p-4 rounded-xl border-2 transition-all duration-200">
                          <div class="w-full h-16 bg-gradient-to-r from-gray-900 via-gray-500 to-gray-100 rounded-lg mb-3 flex items-center justify-center">
                            <i class="bi bi-circle-half text-white text-xl"></i>
                          </div>
                          <div class="text-center">
                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100">Auto</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">Sigue el sistema</div>
                          </div>
                        </div>
                      </label>
                    </div>
                  </div>

                  <!-- Esquema de colores -->
                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-4">Esquema de colores</label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                      <template x-for="scheme in schemes" :key="scheme.value">
                        <button type="button"
                                @click="settings.scheme = scheme.value; previewSettings()"
                                class="group relative p-3 rounded-xl border-2 hover:shadow-md transition-all duration-200"
                                :class="settings.scheme===scheme.value ? 'border-blue-300 bg-blue-50 dark:bg-blue-900/20 dark:border-blue-600' : 'border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700'">
                          <div class="flex items-center justify-center mb-2">
                            <div class="w-8 h-8 rounded-full shadow-lg"
                                 :style="`background: linear-gradient(90deg, ${scheme.sample[0]}, ${scheme.sample[1]});`"></div>
                          </div>
                          <div class="text-xs font-medium text-center text-gray-700 dark:text-gray-300" x-text="scheme.label"></div>
                          <div class="absolute top-1 right-1 w-4 h-4 rounded-full flex items-center justify-center"
                               :class="settings.scheme===scheme.value ? 'bg-blue-500' : 'bg-transparent'">
                            <i class="bi bi-check text-white text-xs" x-show="settings.scheme===scheme.value"></i>
                          </div>
                        </button>
                      </template>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Opciones de Diseño -->
              <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-md transition-shadow">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-6 flex items-center">
                  <div class="bg-green-100 dark:bg-green-900/30 p-2 rounded-xl mr-3">
                    <i class="bi bi-layout-sidebar text-green-600 dark:text-green-400"></i>
                  </div>
                  Opciones de diseño
                </h3>
                <div class="space-y-6">
                  <template x-for="opt in layoutOptions" :key="opt.key">
                    <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                      <div class="flex items-center space-x-3">
                        <div class="p-2 rounded-lg" :class="opt.badgeBg">
                          <i :class="opt.icon" class="text-sm"></i>
                        </div>
                        <div>
                          <h4 class="font-medium text-gray-900 dark:text-gray-100" x-text="opt.title"></h4>
                          <p class="text-sm text-gray-500 dark:text-gray-400" x-text="opt.desc"></p>
                        </div>
                      </div>
                      <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer"
                               :checked="settings.layout[opt.key]"
                               @change="settings.layout[opt.key] = $event.target.checked; previewSettings()">
                        <div class="relative w-11 h-6 bg-gray-200 dark:bg-gray-600 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                      </label>
                    </div>
                  </template>
                </div>
              </div>
            </div>

            <!-- Columna Derecha -->
            <div class="space-y-8">
              <!-- Idioma y Región -->
              <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-md transition-shadow">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-6 flex items-center">
                  <div class="bg-purple-100 dark:bg-purple-900/30 p-2 rounded-xl mr-3">
                    <i class="bi bi-globe text-purple-600 dark:text-purple-400"></i>
                  </div>
                  Idioma y región
                </h3>

                <div class="space-y-6">
                  <!-- Idioma -->
                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-4">Idioma de interfaz</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                      <template x-for="lang in languages" :key="lang.value">
                        <label class="relative flex items-center space-x-3 p-4 border-2 rounded-xl cursor-pointer transition-all hover:shadow-md"
                               :class="settings.language===lang.value ? 'border-blue-300 bg-blue-50 dark:bg-blue-900/20 dark:border-blue-600' : 'border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700'">
                          <input type="radio" name="language" class="sr-only" :value="lang.value" x-model="settings.language">
                          <div class="flex items-center space-x-3">
                            <span class="text-2xl" x-text="lang.flag"></span>
                            <div>
                              <div class="text-sm font-medium text-gray-900 dark:text-gray-100" x-text="lang.label"></div>
                              <div class="text-xs text-gray-500 dark:text-gray-400" x-text="lang.sub"></div>
                            </div>
                          </div>
                          <div class="absolute top-2 right-2 w-5 h-5 bg-blue-500 rounded-full flex items-center justify-center" x-show="settings.language===lang.value">
                            <i class="bi bi-check text-white text-xs"></i>
                          </div>
                        </label>
                      </template>
                    </div>
                  </div>

                  <!-- Formatos -->
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Formato de fecha</label>
                      <select x-model="settings.dateFormat"
                              class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                        <option value="DD/MM/YYYY">DD/MM/YYYY</option>
                        <option value="MM/DD/YYYY">MM/DD/YYYY</option>
                        <option value="YYYY-MM-DD">YYYY-MM-DD</option>
                        <option value="DD-MM-YYYY">DD-MM-YYYY</option>
                      </select>
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Formato de hora</label>
                      <select x-model="settings.timeFormat"
                              class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                        <option value="12h">12 Horas (AM/PM)</option>
                        <option value="24h">24 Horas</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Notificaciones -->
              <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-md transition-shadow">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-6 flex items-center">
                  <div class="bg-orange-100 dark:bg-orange-900/30 p-2 rounded-xl mr-3">
                    <i class="bi bi-bell text-orange-600 dark:text-orange-400"></i>
                  </div>
                  Notificaciones
                </h3>

                <div class="space-y-6">
                  <template x-for="notif in notificationOptions" :key="notif.key">
                    <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                      <div class="flex items-center space-x-3">
                        <div class="p-2 rounded-lg" :class="notif.badgeBg">
                          <i :class="notif.icon" class="text-sm"></i>
                        </div>
                        <div>
                          <h4 class="font-medium text-gray-900 dark:text-gray-100" x-text="notif.title"></h4>
                          <p class="text-sm text-gray-500 dark:text-gray-400" x-text="notif.desc"></p>
                        </div>
                      </div>
                      <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer"
                               :checked="settings.notifications[notif.key]"
                               @change="toggleNotification(notif.key, $event.target.checked)">
                        <div class="relative w-11 h-6 bg-gray-200 dark:bg-gray-600 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                      </label>
                    </div>
                  </template>

                  <!-- Frecuencia -->
                  <div class="border-t border-gray-200 dark:border-gray-600 pt-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Frecuencia</label>
                    <div class="space-y-3">
                      <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="radio" name="frequency" value="instant" x-model="settings.notifications.frequency" class="text-blue-600 focus:ring-blue-500">
                        <div class="flex items-center space-x-2">
                          <i class="bi bi-lightning-charge text-yellow-500"></i>
                          <span class="text-sm font-medium text-gray-900 dark:text-gray-100">Instantáneo</span>
                        </div>
                      </label>
                      <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="radio" name="frequency" value="hourly" x-model="settings.notifications.frequency" class="text-blue-600 focus:ring-blue-500">
                        <div class="flex items-center space-x-2">
                          <i class="bi bi-clock text-blue-500"></i>
                          <span class="text-sm font-medium text-gray-900 dark:text-gray-100">Cada hora</span>
                        </div>
                      </label>
                      <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="radio" name="frequency" value="daily" x-model="settings.notifications.frequency" class="text-blue-600 focus:ring-blue-500">
                        <div class="flex items-center space-x-2">
                          <i class="bi bi-calendar-day text-green-500"></i>
                          <span class="text-sm font-medium text-gray-900 dark:text-gray-100">Diario</span>
                        </div>
                      </label>
                      <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="radio" name="frequency" value="weekly" x-model="settings.notifications.frequency" class="text-blue-600 focus:ring-blue-500">
                        <div class="flex items-center space-x-2">
                          <i class="bi bi-calendar-week text-purple-500"></i>
                          <span class="text-sm font-medium text-gray-900 dark:text-gray-100">Semanal</span>
                        </div>
                      </label>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Rendimiento -->
              <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-md transition-shadow">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-6 flex items-center">
                  <div class="bg-red-100 dark:bg-red-900/30 p-2 rounded-xl mr-3">
                    <i class="bi bi-speedometer2 text-red-600 dark:text-red-400"></i>
                  </div>
                  Rendimiento
                </h3>

                <div class="space-y-6">
                  <template x-for="perf in performanceOptions" :key="perf.key">
                    <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                      <div class="flex items-center space-x-3">
                        <div class="p-2 rounded-lg" :class="perf.badgeBg">
                          <i :class="perf.icon" class="text-sm"></i>
                        </div>
                        <div>
                          <h4 class="font-medium text-gray-900 dark:text-gray-100" x-text="perf.title"></h4>
                          <p class="text-sm text-gray-500 dark:text-gray-400" x-text="perf.desc"></p>
                        </div>
                      </div>
                      <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer"
                               :checked="settings.performance[perf.key]"
                               @change="settings.performance[perf.key] = $event.target.checked; previewSettings()">
                        <div class="relative w-11 h-6 bg-gray-200 dark:bg-gray-600 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                      </label>
                    </div>
                  </template>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>

      <!-- Footer -->
      <div class="bg-gray-50 dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 px-6 sm:px-8 py-4">
        <div class="flex flex-col sm:flex-row items-center justify-between space-y-3 sm:space-y-0">
          <button @click="resetSettings" 
                  class="flex items-center space-x-2 px-4 py-2 text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 font-medium transition-colors rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
            <i class="bi bi-arrow-clockwise"></i>
            <span>Resetear por defecto</span>
          </button>

          <div class="flex items-center space-x-3">
            <button @click="previewSettings" 
                    class="hidden sm:flex items-center space-x-2 px-4 py-2 text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 font-medium transition-colors rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
              <i class="bi bi-eye"></i>
              <span>Vista previa</span>
            </button>
            <button @click="close()" 
                    class="px-6 py-2.5 text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 font-medium transition-colors rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 border border-gray-300 dark:border-gray-600">
              Cancelar
            </button>
            <button @click="saveSettings" 
                    class="px-6 py-2.5 bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 hover:from-blue-700 hover:via-purple-700 hover:to-indigo-700 text-white rounded-lg font-medium transition-all shadow-lg hover:shadow-xl transform hover:scale-105 active:scale-95 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900">
              <i class="bi bi-check-lg mr-2"></i>
              Guardar configuraciones
            </button>
          </div>
        </div>

        <div class="mt-4 hidden" id="saving-progress">
          <div class="flex items-center space-x-3 text-sm text-gray-600 dark:text-gray-400">
            <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600"></div>
            <span>Guardando configuraciones...</span>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Custom Scrollbar Styles -->
<style>
[x-cloak]{display:none!important;}
.scrollbar-thin{scrollbar-width:thin;}
.scrollbar-thin::-webkit-scrollbar{width:8px;}
.scrollbar-thumb-gray-300::-webkit-scrollbar-thumb{background-color:rgb(209 213 219);border-radius:.5rem;}
.scrollbar-track-gray-100::-webkit-scrollbar-track{background-color:rgb(243 244 246);}
.hover\:scrollbar-thumb-gray-400:hover::-webkit-scrollbar-thumb{background-color:rgb(156 163 175);}
</style>

<script>
function settingsModal() {
  const STORAGE_KEY = 'app:settings:v1';

  const DEFAULTS = {
    theme: 'light',            // 'light' | 'dark' | 'auto'
    scheme: 'blue-purple',     // ver mapping más abajo
    language: 'es',            // 'es','en','fr','de'
    dateFormat: 'DD/MM/YYYY',
    timeFormat: '24h',
    layout: {
      compact: false,
      sidebar: true,
      breadcrumbs: true,
      animations: true,
    },
    notifications: {
      email: true,
      push: false,
      sound: true,
      desktop: false,
      frequency: 'instant',    // instant|hourly|daily|weekly
    },
    performance: {
      lazyLoading: true,
      browserCache: true,
    }
  };

  const SCHEME_MAP = {
    'blue-purple':   { primary: '#6366F1', accent: '#A855F7', gradient: ['#3B82F6', '#8B5CF6'] },
    'green-emerald': { primary: '#10B981', accent: '#059669', gradient: ['#10B981', '#34D399'] },
    'orange-red':    { primary: '#F59E0B', accent: '#EF4444', gradient: ['#F97316', '#EF4444'] },
    'purple-pink':   { primary: '#A855F7', accent: '#EC4899', gradient: ['#8B5CF6', '#EC4899'] },
    'teal-cyan':     { primary: '#14B8A6', accent: '#06B6D4', gradient: ['#14B8A6', '#06B6D4'] },
    'indigo-violet': { primary: '#4F46E5', accent: '#7C3AED', gradient: ['#4F46E5', '#7C3AED'] },
  };

  return {
    openSettingsModal: false,
    settings: structuredClone(DEFAULTS),

    schemes: [
      { value: 'blue-purple',   label: 'Blue-Purple',   sample: SCHEME_MAP['blue-purple'].gradient },
      { value: 'green-emerald', label: 'Green-Emerald', sample: SCHEME_MAP['green-emerald'].gradient },
      { value: 'orange-red',    label: 'Orange-Red',    sample: SCHEME_MAP['orange-red'].gradient },
      { value: 'purple-pink',   label: 'Purple-Pink',   sample: SCHEME_MAP['purple-pink'].gradient },
      { value: 'teal-cyan',     label: 'Teal-Cyan',     sample: SCHEME_MAP['teal-cyan'].gradient },
      { value: 'indigo-violet', label: 'Indigo-Violet', sample: SCHEME_MAP['indigo-violet'].gradient },
    ],

    languages: [
      { value: 'es', label: 'Español',  sub: 'Spanish', flag: '🇪🇸' },
      { value: 'en', label: 'English',  sub: 'English', flag: '🇺🇸' },
      { value: 'fr', label: 'Français', sub: 'French',  flag: '🇫🇷' },
      { value: 'de', label: 'Deutsch',  sub: 'German',  flag: '🇩🇪' },
    ],

    layoutOptions: [
      { key: 'compact',    title: 'Modo Compacto',          desc: 'Reduce el espaciado para ver más contenido', badgeBg: 'bg-blue-100 dark:bg-blue-900/30', icon: 'bi bi-arrows-collapse text-blue-600 dark:text-blue-400' },
      { key: 'sidebar',    title: 'Sidebar Fijo',           desc: 'Mantener sidebar siempre visible',            badgeBg: 'bg-green-100 dark:bg-green-900/30', icon: 'bi bi-pin-angle-fill text-green-600 dark:text-green-400' },
      { key: 'breadcrumbs',title: 'Mostrar Breadcrumbs',    desc: 'Mostrar navegación de rutas',                badgeBg: 'bg-purple-100 dark:bg-purple-900/30', icon: 'bi bi-signpost-2 text-purple-600 dark:text-purple-400' },
      { key: 'animations', title: 'Animaciones',            desc: 'Efectos de transición suaves',               badgeBg: 'bg-orange-100 dark:bg-orange-900/30', icon: 'bi bi-magic text-orange-600 dark:text-orange-400' },
    ],

    notificationOptions: [
      { key: 'email',   title: 'Notificaciones por Email',   desc: 'Recibir actualizaciones por correo electrónico', badgeBg: 'bg-blue-100 dark:bg-blue-900/30', icon: 'bi bi-envelope text-blue-600 dark:text-blue-400' },
      { key: 'push',    title: 'Notificaciones Push',        desc: 'Notificaciones del navegador',                badgeBg: 'bg-green-100 dark:bg-green-900/30', icon: 'bi bi-phone-vibrate text-green-600 dark:text-green-400' },
      { key: 'sound',   title: 'Alertas de Sonido',          desc: 'Reproducir sonidos para notificaciones',      badgeBg: 'bg-purple-100 dark:bg-purple-900/30', icon: 'bi bi-volume-up text-purple-600 dark:text-purple-400' },
      { key: 'desktop', title: 'Notificaciones de Escritorio', desc: 'Notificaciones del sistema operativo',       badgeBg: 'bg-red-100 dark:bg-red-900/30', icon: 'bi bi-laptop text-red-600 dark:text-red-400' },
    ],

    performanceOptions: [
      { key: 'lazyLoading',  title: 'Carga Diferida de Imágenes', desc: 'Mejora el tiempo de carga', badgeBg: 'bg-green-100 dark:bg-green-900/30', icon: 'bi bi-image text-green-600 dark:text-green-400' },
      { key: 'browserCache', title: 'Caché del Navegador',        desc: 'Almacena datos localmente', badgeBg: 'bg-blue-100 dark:bg-blue-900/30', icon: 'bi bi-memory text-blue-600 dark:text-blue-400' },
    ],

    init() {
      // Cargar desde localStorage o defaults
      const saved = localStorage.getItem(STORAGE_KEY);
      if (saved) {
        try { this.settings = Object.assign({}, DEFAULTS, JSON.parse(saved)); }
        catch { this.settings = structuredClone(DEFAULTS); }
      }
      // Aplicar configuraciones actuales
      this.applyTheme();
      this.applyScheme();
      this.applyLayoutAttributes();
      this.applyLangAttributes();
    },

    open() { this.openSettingsModal = true; },
    close() { this.openSettingsModal = false; },

    // Guardar
    async saveSettings() {
      document.getElementById('saving-progress')?.classList.remove('hidden');
      try {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(this.settings));
        this.applyTheme();
        this.applyScheme();
        this.applyLayoutAttributes();
        this.applyLangAttributes();
        // Avisar a la app
        window.dispatchEvent(new CustomEvent('settings:changed', { detail: this.settings }));
      } finally {
        setTimeout(() => {
          document.getElementById('saving-progress')?.classList.add('hidden');
          this.close();
        }, 500);
      }
    },

    // Vista previa sin guardar
    previewSettings() {
      this.applyTheme();
      this.applyScheme();
      this.applyLayoutAttributes();
      this.applyLangAttributes();
      window.dispatchEvent(new CustomEvent('settings:preview', { detail: this.settings }));
    },

    // Reset
    resetSettings() {
      this.settings = structuredClone(DEFAULTS);
      this.previewSettings();
    },

    // Exportar/Importar
    exportSettings() {
      const blob = new Blob([JSON.stringify(this.settings, null, 2)], { type: 'application/json' });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url; a.download = 'settings.json'; a.click();
      URL.revokeObjectURL(url);
    },
    triggerImport() { this.$refs.importFile.click(); },
    importSettings(e) {
      const file = e.target.files?.[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = () => {
        try {
          const json = JSON.parse(reader.result);
          this.settings = Object.assign({}, DEFAULTS, json);
          this.previewSettings();
        } catch {
          alert('Archivo de configuración inválido.');
        }
        e.target.value = '';
      };
      reader.readAsText(file);
    },

    // Aplicadores
    applyTheme() {
      const html = document.documentElement;
      if (this.settings.theme === 'auto') {
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        html.classList.toggle('dark', prefersDark);
        html.setAttribute('data-theme', prefersDark ? 'dark' : 'light');
      } else {
        const isDark = this.settings.theme === 'dark';
        html.classList.toggle('dark', isDark);
        html.setAttribute('data-theme', isDark ? 'dark' : 'light');
      }
    },

    applyScheme() {
      const scheme = SCHEME_MAP[this.settings.scheme] || SCHEME_MAP['blue-purple'];
      const root = document.documentElement;
      root.style.setProperty('--color-primary', scheme.primary);
      root.style.setProperty('--color-accent', scheme.accent);
      root.style.setProperty('--gradient-start', scheme.gradient[0]);
      root.style.setProperty('--gradient-end',   scheme.gradient[1]);
      // Evento para que tu app reaccione si lo necesita
      window.dispatchEvent(new CustomEvent('settings:scheme', { detail: this.settings.scheme }));
    },

    applyLayoutAttributes() {
      const html = document.documentElement;
      html.toggleAttribute('data-compact', this.settings.layout.compact);
      html.toggleAttribute('data-sidebar-fixed', this.settings.layout.sidebar);
      html.toggleAttribute('data-breadcrumbs', this.settings.layout.breadcrumbs);
      html.toggleAttribute('data-animations', this.settings.layout.animations);
    },

    applyLangAttributes() {
      document.documentElement.setAttribute('lang', this.settings.language || 'es');
      document.documentElement.setAttribute('data-date-format', this.settings.dateFormat);
      document.documentElement.setAttribute('data-time-format', this.settings.timeFormat);
    },

    async toggleNotification(key, enabled) {
      this.settings.notifications[key] = enabled;
      // Permisos especiales
      if ((key === 'push' || key === 'desktop') && enabled && 'Notification' in window) {
        try {
          const perm = await Notification.requestPermission();
          if (perm !== 'granted') {
            this.settings.notifications[key] = false;
            alert('Permiso de notificaciones denegado por el usuario.');
          }
        } catch {
          this.settings.notifications[key] = false;
        }
      }
      if (key === 'sound' && enabled) {
        // Disparar un sonido de muestra (opcional, aquí solo evento)
        window.dispatchEvent(new CustomEvent('settings:test-sound'));
      }
      this.previewSettings();
    },
  };
}
</script>
