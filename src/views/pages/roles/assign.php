<?php $this->layout('layouts/main'); ?>

<?php $this->start('main_content'); ?>
<div class="">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg shadow-lg p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Asignar Roles</h1>
                <p class="text-blue-100 mt-2">Gestiona la asignación de roles a usuarios del sistema</p>
            </div>
            <div class="flex space-x-3">
                <a href="<?= url('/roles') ?>" 
                   class="bg-white text-blue-600 px-4 py-2 rounded-lg font-medium hover:bg-blue-50 transition-colors duration-200 flex items-center">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Volver a Roles
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Left Panel - User Selection -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                        <i class="bi bi-people-fill text-blue-600 mr-2"></i>
                        Seleccionar Usuario
                    </h2>
                    <p class="text-gray-600 mt-1">Elige un usuario para asignar o remover roles</p>
                </div>
                
                <div class="p-6">
                    <!-- User Search -->
                    <div class="mb-4">
                        <label for="userSearch" class="block text-sm font-medium text-gray-700 mb-2">
                            Buscar Usuario
                        </label>
                        <div class="relative">
                            <input type="text" 
                                   id="userSearch" 
                                   placeholder="Buscar por nombre, email o ID..."
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <i class="bi bi-search absolute right-3 top-3 text-gray-400"></i>
                        </div>
                    </div>

                    <!-- User List -->
                    <div class="max-h-96 overflow-y-auto">
                        <div id="userList" class="space-y-2">
                            <?php foreach ($users as $user): ?>
                            <div class="user-item p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition-colors duration-200"
                                 data-user-id="<?= $user->id ?>"
                                 data-user-name="<?= e($user->nombre) ?>"
                                 data-user-email="<?= e($user->email) ?>">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                            <i class="bi bi-person text-blue-600"></i>
                                        </div>
                                        <div class="ml-3">
                                            <p class="font-medium text-gray-900"><?= e($user->nombre) ?></p>
                                            <p class="text-sm text-gray-500"><?= e($user->email) ?></p>
                                        </div>
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        ID: <?= $user->id ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Panel - Role Management -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                        <i class="bi bi-shield-check text-green-600 mr-2"></i>
                        Gestión de Roles
                    </h2>
                    <p class="text-gray-600 mt-1">Asigna o remueve roles del usuario seleccionado</p>
                </div>
                
                <div class="p-6">
                    <!-- Selected User Info -->
                    <div id="selectedUserInfo" class="hidden mb-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="bi bi-person text-blue-600"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="font-medium text-gray-900" id="selectedUserName"></h3>
                                <p class="text-sm text-gray-500" id="selectedUserEmail"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Available Roles -->
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-3">Roles Disponibles</h3>
                        <div class="space-y-2 max-h-64 overflow-y-auto">
                            <?php foreach ($roles as $role): ?>
                            <div class="role-item p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition-colors duration-200"
                                 data-role-id="<?= $role->id ?>"
                                 data-role-name="<?= e($role->nombre) ?>"
                                 data-role-description="<?= e($role->descripcion) ?>">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-900"><?= e($role->nombre) ?></p>
                                        <p class="text-sm text-gray-500"><?= e($role->descripcion) ?></p>
                                        <div class="flex items-center mt-1">
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                <?= $role->es_sistema ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' ?>">
                                                <?= $role->es_sistema ? 'Sistema' : 'Personalizado' ?>
                                            </span>
                                            <span class="ml-2 text-xs text-gray-500">
                                                Nivel: <?= $role->nivel_jerarquico ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <button class="assign-role-btn bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700 transition-colors duration-200"
                                                data-role-id="<?= $role->id ?>"
                                                data-role-name="<?= e($role->nombre) ?>">
                                            <i class="bi bi-plus-circle mr-1"></i>
                                            Asignar
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- User's Current Roles -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-3">Roles Asignados</h3>
                        <div id="userRolesList" class="space-y-2">
                            <p class="text-gray-500 text-center py-4">Selecciona un usuario para ver sus roles</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->stop(); ?>

<?php $this->start('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let selectedUserId = null;
    let selectedUserName = '';
    let selectedUserEmail = '';

    // User search functionality
    const userSearch = document.getElementById('userSearch');
    const userList = document.getElementById('userList');
    const userItems = document.querySelectorAll('.user-item');

    userSearch.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        userItems.forEach(item => {
            const userName = item.dataset.userName.toLowerCase();
            const userEmail = item.dataset.userEmail.toLowerCase();
            if (userName.includes(searchTerm) || userEmail.includes(searchTerm)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });

    // User selection
    userItems.forEach(item => {
        item.addEventListener('click', function() {
            // Remove previous selection
            userItems.forEach(u => u.classList.remove('ring-2', 'ring-blue-500', 'bg-blue-50'));
            
            // Add selection to current item
            this.classList.add('ring-2', 'ring-blue-500', 'bg-blue-50');
            
            // Set selected user
            selectedUserId = this.dataset.userId;
            selectedUserName = this.dataset.userName;
            selectedUserEmail = this.dataset.userEmail;
            
            // Show selected user info
            const selectedUserInfo = document.getElementById('selectedUserInfo');
            const selectedUserNameEl = document.getElementById('selectedUserName');
            const selectedUserEmailEl = document.getElementById('selectedUserEmail');
            
            selectedUserInfo.classList.remove('hidden');
            selectedUserNameEl.textContent = selectedUserName;
            selectedUserEmailEl.textContent = selectedUserEmail;
            
            // Load user roles
            loadUserRoles(selectedUserId);
        });
    });

    // Role assignment
    document.querySelectorAll('.assign-role-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            if (!selectedUserId) {
                showNotification('Por favor selecciona un usuario primero', 'warning');
                return;
            }
            
            const roleId = this.dataset.roleId;
            const roleName = this.dataset.roleName;
            
            assignRole(selectedUserId, roleId, roleName);
        });
    });

    // Load user roles
    function loadUserRoles(userId) {
        fetch(`/api/users/${userId}/roles`)
            .then(response => response.json())
            .then(data => {
                const userRolesList = document.getElementById('userRolesList');
                
                if (data.success && data.roles.length > 0) {
                    userRolesList.innerHTML = data.roles.map(role => `
                        <div class="p-3 border border-gray-200 rounded-lg bg-green-50">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-gray-900">${role.nombre}</p>
                                    <p class="text-sm text-gray-500">${role.descripcion}</p>
                                </div>
                                <button class="remove-role-btn bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700 transition-colors duration-200"
                                        data-role-id="${role.id}"
                                        data-role-name="${role.nombre}">
                                    <i class="bi bi-trash mr-1"></i>
                                    Remover
                                </button>
                            </div>
                        </div>
                    `).join('');
                    
                    // Add event listeners to remove buttons
                    document.querySelectorAll('.remove-role-btn').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const roleId = this.dataset.roleId;
                            const roleName = this.dataset.roleName;
                            
                            removeRole(selectedUserId, roleId, roleName);
                        });
                    });
                } else {
                    userRolesList.innerHTML = '<p class="text-gray-500 text-center py-4">Este usuario no tiene roles asignados</p>';
                }
            })
            .catch(error => {
                console.error('Error loading user roles:', error);
                showNotification('Error al cargar los roles del usuario', 'error');
            });
    }

    // Assign role function
    function assignRole(userId, roleId, roleName) {
        fetch('/roles/assign', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                user_id: userId,
                role_id: roleId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification(data.message, 'success');
                loadUserRoles(userId);
            } else {
                showNotification(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error assigning role:', error);
            showNotification('Error al asignar el rol', 'error');
        });
    }

    // Remove role function
    function removeRole(userId, roleId, roleName) {
        if (confirm(`¿Estás seguro de que quieres remover el rol "${roleName}" de este usuario?`)) {
            fetch('/roles/assign', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    user_id: userId,
                    role_id: roleId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.message, 'success');
                    loadUserRoles(userId);
                } else {
                    showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error removing role:', error);
                showNotification('Error al remover el rol', 'error');
            });
        }
    }

    // Notification function
    function showNotification(message, type) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: type === 'success' ? 'Éxito' : type === 'warning' ? 'Advertencia' : 'Error',
                text: message,
                icon: type,
                timer: 3000,
                showConfirmButton: false
            });
        } else {
            alert(message);
        }
    }
});
</script>
<?php $this->stop(); ?>
