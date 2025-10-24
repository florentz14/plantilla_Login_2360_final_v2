<?php $this->layout('layouts/main'); ?>

<?php $this->start('main_content'); ?>
<div class="">
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-lg shadow-lg p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Asignar Permisos</h1>
                <p class="text-purple-100 mt-2">Gestiona la asignación de permisos a roles del sistema</p>
            </div>
            <div class="flex space-x-3">
                <a href="<?= url('/permissions') ?>" 
                   class="bg-white text-purple-600 px-4 py-2 rounded-lg font-medium hover:bg-purple-50 transition-colors duration-200 flex items-center">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Volver a Permisos
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Left Panel - Role Selection -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                    <i class="bi bi-shield-fill text-purple-600 mr-2"></i>
                    Seleccionar Rol
                </h2>
                <p class="text-gray-600 mt-1">Elige un rol para asignar o remover permisos</p>
            </div>
            
            <div class="p-6">
                <!-- Role Search -->
                <div class="mb-4">
                    <label for="roleSearch" class="block text-sm font-medium text-gray-700 mb-2">
                        Buscar Rol
                    </label>
                    <div class="relative">
                        <input type="text" 
                               id="roleSearch" 
                               placeholder="Buscar por nombre, código..."
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                        <i class="bi bi-search absolute right-3 top-3 text-gray-400"></i>
                    </div>
                </div>

                <!-- Role List -->
                <div class="max-h-96 overflow-y-auto">
                    <div id="roleList" class="space-y-2">
                        <?php foreach ($roles as $role): ?>
                        <div class="role-item p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition-colors duration-200"
                             data-role-id="<?= $role->id ?>"
                             data-role-name="<?= e($role->nombre) ?>"
                             data-role-code="<?= e($role->codigo) ?>">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                                        <i class="bi bi-shield-check text-purple-600"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="font-medium text-gray-900"><?= e($role->nombre) ?></p>
                                        <p class="text-sm text-gray-500"><?= e($role->codigo) ?></p>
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
                                </div>
                                <div class="text-sm text-gray-500">
                                    ID: <?= $role->id ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Panel - Permission Management -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                    <i class="bi bi-key-fill text-indigo-600 mr-2"></i>
                    Gestión de Permisos
                </h2>
                <p class="text-gray-600 mt-1">Asigna o remueve permisos del rol seleccionado</p>
            </div>
            
            <div class="p-6">
                <!-- Selected Role Info -->
                <div id="selectedRoleInfo" class="hidden mb-6 p-4 bg-purple-50 rounded-lg border border-purple-200">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="bi bi-shield-check text-purple-600"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="font-medium text-gray-900" id="selectedRoleName"></h3>
                            <p class="text-sm text-gray-500" id="selectedRoleCode"></p>
                        </div>
                    </div>
                </div>

                <!-- Available Permissions by Module -->
                <div class="mb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-3">Permisos Disponibles</h3>
                    <div class="space-y-4 max-h-96 overflow-y-auto">
                        <?php foreach ($permissionsByModule as $module => $modulePermissions): ?>
                        <div class="border border-gray-200 rounded-lg">
                            <div class="bg-gray-50 px-4 py-2 border-b border-gray-200">
                                <h4 class="font-medium text-gray-900 flex items-center">
                                    <i class="bi bi-folder text-indigo-600 mr-2"></i>
                                    <?= e($module ?: 'General') ?>
                                    <span class="ml-2 text-xs text-gray-500">(<?= count($modulePermissions) ?>)</span>
                                </h4>
                            </div>
                            <div class="p-3 space-y-2">
                                <?php foreach ($modulePermissions as $permission): ?>
                                <div class="permission-item flex items-center justify-between p-2 hover:bg-gray-50 rounded">
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-900"><?= e($permission->nombre) ?></p>
                                        <p class="text-xs text-gray-500"><?= e($permission->codigo) ?></p>
                                    </div>
                                    <button class="assign-permission-btn bg-purple-600 text-white px-3 py-1 rounded text-xs hover:bg-purple-700 transition-colors duration-200"
                                            data-permission-id="<?= $permission->id ?>"
                                            data-permission-name="<?= e($permission->nombre) ?>">
                                        <i class="bi bi-plus-circle mr-1"></i>
                                        Asignar
                                    </button>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Role's Current Permissions -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-3">Permisos Asignados</h3>
                    <div id="rolePermissionsList" class="space-y-2">
                        <p class="text-gray-500 text-center py-4">Selecciona un rol para ver sus permisos</p>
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
    let selectedRoleId = null;
    let selectedRoleName = '';
    let selectedRoleCode = '';

    // Role search functionality
    const roleSearch = document.getElementById('roleSearch');
    const roleList = document.getElementById('roleList');
    const roleItems = document.querySelectorAll('.role-item');

    roleSearch.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        roleItems.forEach(item => {
            const roleName = item.dataset.roleName.toLowerCase();
            const roleCode = item.dataset.roleCode.toLowerCase();
            if (roleName.includes(searchTerm) || roleCode.includes(searchTerm)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });

    // Role selection
    roleItems.forEach(item => {
        item.addEventListener('click', function() {
            // Remove previous selection
            roleItems.forEach(r => r.classList.remove('ring-2', 'ring-purple-500', 'bg-purple-50'));
            
            // Add selection to current item
            this.classList.add('ring-2', 'ring-purple-500', 'bg-purple-50');
            
            // Set selected role
            selectedRoleId = this.dataset.roleId;
            selectedRoleName = this.dataset.roleName;
            selectedRoleCode = this.dataset.roleCode;
            
            // Show selected role info
            const selectedRoleInfo = document.getElementById('selectedRoleInfo');
            const selectedRoleNameEl = document.getElementById('selectedRoleName');
            const selectedRoleCodeEl = document.getElementById('selectedRoleCode');
            
            selectedRoleInfo.classList.remove('hidden');
            selectedRoleNameEl.textContent = selectedRoleName;
            selectedRoleCodeEl.textContent = selectedRoleCode;
            
            // Load role permissions
            loadRolePermissions(selectedRoleId);
        });
    });

    // Permission assignment
    document.querySelectorAll('.assign-permission-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            if (!selectedRoleId) {
                showNotification('Por favor selecciona un rol primero', 'warning');
                return;
            }
            
            const permissionId = this.dataset.permissionId;
            const permissionName = this.dataset.permissionName;
            
            assignPermission(selectedRoleId, permissionId, permissionName);
        });
    });

    // Load role permissions
    function loadRolePermissions(roleId) {
        fetch(`/api/roles/${roleId}/permissions`)
            .then(response => response.json())
            .then(data => {
                const rolePermissionsList = document.getElementById('rolePermissionsList');
                
                if (data.success && data.permissions && data.permissions.length > 0) {
                    rolePermissionsList.innerHTML = data.permissions.map(permission => `
                        <div class="p-3 border border-gray-200 rounded-lg bg-green-50">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-gray-900">${permission.nombre}</p>
                                    <p class="text-sm text-gray-500">${permission.codigo}</p>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 mt-1">
                                        ${permission.modulo || 'General'}
                                    </span>
                                </div>
                                <button class="remove-permission-btn bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700 transition-colors duration-200"
                                        data-permission-id="${permission.id}"
                                        data-permission-name="${permission.nombre}">
                                    <i class="bi bi-trash mr-1"></i>
                                    Remover
                                </button>
                            </div>
                        </div>
                    `).join('');
                    
                    // Add event listeners to remove buttons
                    document.querySelectorAll('.remove-permission-btn').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const permissionId = this.dataset.permissionId;
                            const permissionName = this.dataset.permissionName;
                            
                            removePermission(selectedRoleId, permissionId, permissionName);
                        });
                    });
                } else {
                    rolePermissionsList.innerHTML = '<p class="text-gray-500 text-center py-4">Este rol no tiene permisos asignados</p>';
                }
            })
            .catch(error => {
                console.error('Error loading role permissions:', error);
                showNotification('Error al cargar los permisos del rol', 'error');
            });
    }

    // Assign permission function
    function assignPermission(roleId, permissionId, permissionName) {
        fetch('/permissions/assign', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                role_id: roleId,
                permission_id: permissionId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification(data.message, 'success');
                loadRolePermissions(roleId);
            } else {
                showNotification(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error assigning permission:', error);
            showNotification('Error al asignar el permiso', 'error');
        });
    }

    // Remove permission function
    function removePermission(roleId, permissionId, permissionName) {
        if (confirm(`¿Estás seguro de que quieres remover el permiso "${permissionName}" de este rol?`)) {
            fetch('/permissions/assign', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    role_id: roleId,
                    permission_id: permissionId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.message, 'success');
                    loadRolePermissions(roleId);
                } else {
                    showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error removing permission:', error);
                showNotification('Error al remover el permiso', 'error');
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
