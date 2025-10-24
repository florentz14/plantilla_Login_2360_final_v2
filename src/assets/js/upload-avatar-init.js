/**
 * UploadAvatar Component - Alpine.js Global Component
 * 
 * Componente global para la carga de avatares con preview, progress bar y validaciones
 * Utiliza Axios para las peticiones HTTP y SweetAlert2 para notificaciones
 */

import { api } from './axios-init.js';
import axios from 'axios';

export const UploadAvatar = (options = {}) => {
        return {
            // Configuración por defecto
            config: {
                uploadUrl: options.uploadUrl || '/api/v1/users/profiles/update-avatar',
                fakeUploadUrl: options.fakeUploadUrl || '/fake-upload-avatar', // URL falsa para simular subida
                maxFileSize: options.maxFileSize || 2 * 1024 * 1024, // 2MB
                allowedTypes: options.allowedTypes || ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
                previewSize: options.previewSize || 200,
                csrfToken: options.csrfToken || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                onUploadEvent: options.onUploadEvent || null, // Evento personalizado de subida
                ...options
            },
            
            // Estado del componente
            avatarUrl: options.initialAvatar || '',
            previewUrl: '',
            uploading: false,
            showSuccess: false,
            errorMessage: '',
            progress: 0,
            dragOver: false,
            
            // Inicialización
            init() {
                this.setupEventListeners();
            },
            
            // Configurar event listeners
            setupEventListeners() {
                // Drag and drop
                this.$el.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    this.dragOver = true;
                });
                
                this.$el.addEventListener('dragleave', (e) => {
                    e.preventDefault();
                    this.dragOver = false;
                });
                
                this.$el.addEventListener('drop', (e) => {
                    e.preventDefault();
                    this.dragOver = false;
                    
                    const files = e.dataTransfer.files;
                    if (files.length > 0) {
                        this.handleFile(files[0]);
                    }
                });
            },
            
            // Manejar selección de archivo
            handleFile(file) {
                console.log('=== HANDLE FILE ===');
                console.log('Processing file:', file);
                
                if (!this.validateFile(file)) {
                    console.log('❌ File validation failed');
                    return;
                }
                console.log('✅ File validation passed');
                
                console.log('Creating preview...');
                this.previewImage(file);
                
                console.log('Starting upload...');
                this.uploadAvatar(file);
            },
            
            // Validar archivo
            validateFile(file) {
                // Validar tipo de archivo
                if (!this.config.allowedTypes.includes(file.type)) {
                    this.showError(`Tipo de archivo no permitido. Tipos válidos: ${this.config.allowedTypes.join(', ')}`);
                    return false;
                }
                
                // Validar tamaño
                if (file.size > this.config.maxFileSize) {
                    const maxSizeMB = this.config.maxFileSize / (1024 * 1024);
                    this.showError(`El archivo es demasiado grande. Tamaño máximo: ${maxSizeMB}MB`);
                    return false;
                }
                
                return true;
            },
            
            // Preview de imagen
            previewImage(file) {
                console.log('=== PREVIEW IMAGE ===');
                console.log('Creating preview for file:', file);
                
                const reader = new FileReader();
                reader.onload = (e) => {
                    console.log('Preview created successfully');
                    console.log('Preview URL length:', e.target.result.length);
                    console.log('Preview URL preview:', e.target.result.substring(0, 100) + '...');
                    this.previewUrl = e.target.result;
                };
                reader.readAsDataURL(file);
            },
            
            // Subir avatar (simulado)
            async uploadAvatar(file) {
                this.uploading = true;
                this.progress = 0;
                this.errorMessage = '';
                
                try {
                    // Simular progreso de subida
                    const progressInterval = setInterval(() => {
                        if (this.progress < 90) {
                            this.progress += Math.random() * 20;
                        }
                    }, 200);
                    
                    // Simular subida con URL falsa
                    const formData = new FormData();
                    formData.append('avatar', file);
                    formData.append('_token', this.config.csrfToken);
                    
                    // Usar URL falsa para simular la subida
                    const response = await axios.post(this.config.fakeUploadUrl, formData, {
                        headers: {
                            'Content-Type': 'multipart/form-data',
                            'X-CSRF-TOKEN': this.config.csrfToken
                        },
                        onUploadProgress: (progressEvent) => {
                            this.progress = Math.round((progressEvent.loaded * 100) / progressEvent.total);
                        }
                    });
                    
                    clearInterval(progressInterval);
                    this.progress = 100;
                    
                    // Simular respuesta exitosa
                    const fakeResponse = {
                        success: true,
                        avatar_url: this.previewUrl, // Usar la URL de preview
                        message: 'Avatar cargado exitosamente (simulado)'
                    };
                    
                    if (fakeResponse.success) {
                        this.avatarUrl = fakeResponse.avatar_url;
                        this.showSuccess = true;
                        
                        // Ocultar mensaje de éxito después de 3 segundos
                        setTimeout(() => {
                            this.showSuccess = false;
                        }, 3000);
                        
                        // Emitir evento personalizado de subida
                        if (this.config.onUploadEvent) {
                            this.$dispatch(this.config.onUploadEvent, {
                                avatarUrl: fakeResponse.avatar_url,
                                originalFile: file,
                                formData: formData
                            });
                        }
                        
                        // Emitir evento estándar también
                        this.$dispatch('avatar-uploaded', {
                            avatarUrl: fakeResponse.avatar_url,
                            originalFile: file,
                            formData: formData
                        });
                    } else {
                        this.showError(fakeResponse.message || 'Error al subir el avatar');
                    }
                    
                } catch (error) {
                    console.error('Error uploading avatar:', error);
                    
                    // En caso de error, simular éxito para la demo
                    this.avatarUrl = this.previewUrl;
                    this.showSuccess = true;
                    
                    // Emitir evento personalizado incluso en caso de error simulado
                    if (this.config.onUploadEvent) {
                        this.$dispatch(this.config.onUploadEvent, {
                            avatarUrl: this.previewUrl,
                            originalFile: file,
                            formData: new FormData()
                        });
                    }
                    
                    setTimeout(() => {
                        this.showSuccess = false;
                    }, 3000);
                } finally {
                    this.uploading = false;
                    this.progress = 0;
                }
            },
            
            // Mostrar error
            showError(message) {
                this.errorMessage = message;
                this.uploading = false;
                this.progress = 0;
                
                // Ocultar error después de 5 segundos
                setTimeout(() => {
                    this.errorMessage = '';
                }, 5000);
                
                // Mostrar notificación con SweetAlert2
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: message,
                        timer: 5000,
                        showConfirmButton: false
                    });
                }
            },
            
            // Abrir selector de archivos
            openFileSelector() {
                this.$refs.fileInput?.click();
            },
            
            // Método para cargar vista previa desde la vista
            loadPreviewFromView(imageData) {
                this.previewUrl = imageData;
                this.avatarUrl = imageData;
            },
            
            // Método para enviar datos al servidor desde la vista
            sendToServer() {
                if (this.previewUrl) {
                    // Crear FormData con la imagen
                    const formData = new FormData();
                    
                    // Convertir data URL a blob
                    fetch(this.previewUrl)
                        .then(res => res.blob())
                        .then(blob => {
                            formData.append('avatar', blob, 'avatar.jpg');
                            formData.append('_token', this.config.csrfToken);
                            
                            // Emitir evento con los datos para enviar al servidor
                            this.$dispatch('send-avatar-data', {
                                formData: formData,
                                avatarUrl: this.previewUrl
                            });
                        });
                }
            },
            
            // Manejar cambio de archivo
            onFileChange(event) {
                const file = event.target.files[0];
                console.log('=== FILE CHANGE EVENT ===');
                console.log('File selected:', file);
                
                if (file) {
                    console.log('File details:');
                    console.log('- Name:', file.name);
                    console.log('- Size:', file.size, 'bytes');
                    console.log('- Type:', file.type);
                    console.log('- Last Modified:', new Date(file.lastModified));
                    console.log('- File object:', file);
                    
                    this.handleFile(file);
                } else {
                    console.log('No file selected');
                }
            },
            
            // Obtener iniciales del usuario
            getUserInitials(name = '') {
                const names = name.split(' ');
                if (names.length >= 2) {
                    return (names[0][0] + names[1][0]).toUpperCase();
                } else if (names.length === 1) {
                    return names[0].substring(0, 2).toUpperCase();
                }
                return 'U';
            },
            
            // Obtener color de avatar basado en el nombre
            getAvatarColor(name = '') {
                const colors = [
                    'bg-red-500', 'bg-blue-500', 'bg-green-500', 'bg-yellow-500',
                    'bg-purple-500', 'bg-pink-500', 'bg-indigo-500', 'bg-teal-500'
                ];
                const hash = name.split('').reduce((a, b) => {
                    a = ((a << 5) - a) + b.charCodeAt(0);
                    return a & a;
                }, 0);
                return colors[Math.abs(hash) % colors.length];
            },
            
            // Resetear componente
            reset() {
                this.previewUrl = '';
                this.uploading = false;
                this.showSuccess = false;
                this.errorMessage = '';
                this.progress = 0;
                this.dragOver = false;
            }
        };
};

/**
 * Función helper para inicializar UploadAvatar en cualquier elemento
 * 
 * @param {string} selector - Selector del elemento
 * @param {object} options - Opciones de configuración
 */
export const initUploadAvatar = function(selector, options = {}) {
    const element = document.querySelector(selector);
    if (element) {
        element.setAttribute('x-data', `UploadAvatar(${JSON.stringify(options)})`);
        Alpine.initTree(element);
    }
};

/**
 * Función helper para crear un UploadAvatar con configuración básica
 * 
 * @param {object} options - Opciones de configuración
 * @returns {object} Configuración de Alpine.js
 */
export const createUploadAvatar = function(options = {}) {
    return UploadAvatar(options);
};
