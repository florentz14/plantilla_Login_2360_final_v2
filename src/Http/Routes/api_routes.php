<?php

declare(strict_types=1);

/**
 * API Routes - Rutas de API
 * 
 * Este archivo contiene las rutas de API de la aplicación.
 * 
 * @version 1.0.0
 */

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserGroupController;
use App\Http\Controllers\UserAddressController;
use App\Http\Controllers\UserCertificateController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\DepartamentoController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BlogCategoryController;
use App\Http\Controllers\BlogTagController;
use App\Http\Controllers\BlogCommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\TestCaseController;
use App\Http\Controllers\IterationController;
use App\Http\Controllers\NotificacionController;
use App\Http\Controllers\AuditoriaController;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;

return function(\App\Http\Core\Router $router) {
    
    // ==========================================
    // API VERSIONING
    // ==========================================
    
    // API v1 routes
    $router->group(['prefix' => 'api/v1', 'middleware' => ['api']], function($router) {
        
        // ==========================================
        // AUTHENTICATION ROUTES
        // ==========================================
        
        $router->group(['prefix' => 'auth'], function($router) {
            $router->post('/login', [AuthController::class, 'apiLogin'])->name('api.auth.login');
            $router->post('/register', [AuthController::class, 'apiRegister'])->name('api.auth.register');
            $router->post('/logout', [AuthController::class, 'apiLogout'])->middleware(['auth:api'])->name('api.auth.logout');
            $router->post('/refresh', [AuthController::class, 'apiRefresh'])->middleware(['auth:api'])->name('api.auth.refresh');
            $router->post('/forgot-password', [AuthController::class, 'apiForgotPassword'])->name('api.auth.forgot-password');
            $router->post('/reset-password', [AuthController::class, 'apiResetPassword'])->name('api.auth.reset-password');
            $router->post('/verify-email', [AuthController::class, 'apiVerifyEmail'])->middleware(['auth:api'])->name('api.auth.verify-email');
            $router->post('/resend-verification', [AuthController::class, 'apiResendVerification'])->middleware(['auth:api'])->name('api.auth.resend-verification');
        });
        
        // ==========================================
        // LANGUAGE ROUTES
        // ==========================================
        
        $router->group(['prefix' => 'language'], function($router) {
            $router->get('/available', [LanguageController::class, 'getAvailableLanguages'])->name('api.language.available');
            $router->get('/current', [LanguageController::class, 'getCurrentLanguage'])->name('api.language.current');
            $router->post('/change', [LanguageController::class, 'changeLanguage'])->name('api.language.change');
            $router->get('/detect', [LanguageController::class, 'detectBrowserLanguage'])->name('api.language.detect');
        });
        
        // ==========================================
        // USER ROUTES
        // ==========================================
        
        $router->group(['prefix' => 'users', 'middleware' => ['auth:api']], function($router) {
            $router->get('/me', [AuthController::class, 'apiGetCurrentUser'])->name('api.users.me');
            $router->put('/me', [AuthController::class, 'apiUpdateCurrentUser'])->name('api.users.update-me');
            $router->put('/me/password', [AuthController::class, 'apiChangePassword'])->name('api.users.change-password');
            $router->delete('/me', [AuthController::class, 'apiDeleteAccount'])->name('api.users.delete-me');
            $router->get('/{id}', [AuthController::class, 'apiGetUser'])->where('id', '[0-9]+')->name('api.users.show');
            $router->put('/{id}', [AuthController::class, 'apiUpdateUser'])->middleware(['admin'])->where('id', '[0-9]+')->name('api.users.update');
            $router->delete('/{id}', [AuthController::class, 'apiDeleteUser'])->middleware(['admin'])->where('id', '[0-9]+')->name('api.users.delete');
            $router->get('/', [UserController::class, 'apiIndex'])->middleware(['admin'])->name('api.users.index');
            $router->post('/', [UserController::class, 'apiStore'])->middleware(['admin'])->name('api.users.store');
        });
        
        // ==========================================
        // USER GROUPS ROUTES
        // ==========================================
        
        $router->group(['prefix' => 'users/groups', 'middleware' => ['auth:api']], function($router) {
            $router->get('/', [UserGroupController::class, 'index'])->name('api.users.groups.index');
            $router->post('/', [UserGroupController::class, 'store'])->name('api.users.groups.store');
            $router->get('/{id}', [UserGroupController::class, 'show'])->where('id', '[0-9]+')->name('api.users.groups.show');
            $router->put('/{id}', [UserGroupController::class, 'update'])->where('id', '[0-9]+')->name('api.users.groups.update');
            $router->delete('/{id}', [UserGroupController::class, 'destroy'])->where('id', '[0-9]+')->name('api.users.groups.destroy');
            $router->post('/{id}/assign-users', [UserGroupController::class, 'assignUsers'])->where('id', '[0-9]+')->name('api.users.groups.assign-users');
            $router->post('/{id}/remove-users', [UserGroupController::class, 'removeUsers'])->where('id', '[0-9]+')->name('api.users.groups.remove-users');
            $router->get('/stats', [UserGroupController::class, 'stats'])->name('api.users.groups.stats');
            $router->get('/export-csv', [UserGroupController::class, 'exportCsv'])->name('api.users.groups.export-csv');
        });
        
        // ==========================================
        // USER PROFILES ROUTES
        // ==========================================
        
        $router->group(['prefix' => 'users/profiles', 'middleware' => ['auth:api']], function($router) {
            $router->get('/', [ProfileController::class, 'apiIndex'])->name('api.users.profiles.index');
            $router->get('/{id}', [ProfileController::class, 'apiShow'])->where('id', '[0-9]+')->name('api.users.profiles.show');
            $router->put('/{id}', [ProfileController::class, 'apiUpdate'])->where('id', '[0-9]+')->name('api.users.profiles.update');
            $router->post('/{id}/upload-avatar', [ProfileController::class, 'apiUploadAvatar'])->where('id', '[0-9]+')->name('api.users.profiles.upload-avatar');
            $router->post('/{id}/update-avatar', [ProfileController::class, 'updateAvatar'])->where('id', '[0-9]+')->name('api.users.profiles.update-avatar');
            $router->put('/{id}/change-password', [ProfileController::class, 'apiChangePassword'])->where('id', '[0-9]+')->name('api.users.profiles.change-password');
            $router->get('/{id}/privacy', [ProfileController::class, 'apiPrivacy'])->where('id', '[0-9]+')->name('api.users.profiles.privacy');
            $router->put('/{id}/privacy', [ProfileController::class, 'apiUpdatePrivacy'])->where('id', '[0-9]+')->name('api.users.profiles.update-privacy');
        });
        
        // ==========================================
        // USER ADDRESS ROUTES
        // ==========================================
        
        $router->group(['prefix' => 'users/address', 'middleware' => ['auth:api']], function($router) {
            $router->get('/', [UserAddressController::class, 'apiIndex'])->name('api.users.address.index');
            $router->post('/', [UserAddressController::class, 'apiStore'])->name('api.users.address.store');
            $router->get('/{id}', [UserAddressController::class, 'apiShow'])->where('id', '[0-9]+')->name('api.users.address.show');
            $router->put('/{id}', [UserAddressController::class, 'apiUpdate'])->where('id', '[0-9]+')->name('api.users.address.update');
            $router->delete('/{id}', [UserAddressController::class, 'apiDestroy'])->where('id', '[0-9]+')->name('api.users.address.destroy');
            $router->post('/{id}/set-primary', [UserAddressController::class, 'apiSetPrimary'])->where('id', '[0-9]+')->name('api.users.address.set-primary');
            $router->get('/stats', [UserAddressController::class, 'apiStats'])->name('api.users.address.stats');
            $router->get('/export-csv', [UserAddressController::class, 'apiExportCsv'])->name('api.users.address.export-csv');
        });
        
        // ==========================================
        // USER CERTIFICATES ROUTES
        // ==========================================
        
        $router->group(['prefix' => 'users/certificates', 'middleware' => ['auth:api']], function($router) {
            $router->get('/', [UserCertificateController::class, 'apiIndex'])->name('api.users.certificates.index');
            $router->post('/', [UserCertificateController::class, 'apiStore'])->name('api.users.certificates.store');
            $router->get('/{id}', [UserCertificateController::class, 'apiShow'])->where('id', '[0-9]+')->name('api.users.certificates.show');
            $router->put('/{id}', [UserCertificateController::class, 'apiUpdate'])->where('id', '[0-9]+')->name('api.users.certificates.update');
            $router->delete('/{id}', [UserCertificateController::class, 'apiDestroy'])->where('id', '[0-9]+')->name('api.users.certificates.destroy');
            $router->post('/{id}/validate', [UserCertificateController::class, 'validateCertificate'])->where('id', '[0-9]+')->name('api.users.certificates.validate');
            $router->post('/{id}/revoke', [UserCertificateController::class, 'apiRevoke'])->where('id', '[0-9]+')->name('api.users.certificates.revoke');
            $router->get('/stats', [UserCertificateController::class, 'apiStats'])->name('api.users.certificates.stats');
            $router->get('/export-csv', [UserCertificateController::class, 'apiExportCsv'])->name('api.users.certificates.export-csv');
        });
        
        // ==========================================
        // POSITIONS ROUTES
        // ==========================================
        
        $router->group(['prefix' => 'positions', 'middleware' => ['auth:api']], function($router) {
            $router->get('/', [PositionController::class, 'apiIndex'])->name('api.positions.index');
            $router->post('/', [PositionController::class, 'apiStore'])->name('api.positions.store');
            $router->get('/{id}', [PositionController::class, 'apiShow'])->where('id', '[0-9]+')->name('api.positions.show');
            $router->put('/{id}', [PositionController::class, 'apiUpdate'])->where('id', '[0-9]+')->name('api.positions.update');
            $router->delete('/{id}', [PositionController::class, 'apiDestroy'])->where('id', '[0-9]+')->name('api.positions.destroy');
            $router->post('/{id}/assign-users', [PositionController::class, 'apiAssignUsers'])->where('id', '[0-9]+')->name('api.positions.assign-users');
            $router->post('/{id}/remove-users', [PositionController::class, 'apiRemoveUsers'])->where('id', '[0-9]+')->name('api.positions.remove-users');
            $router->get('/stats', [PositionController::class, 'apiStats'])->name('api.positions.stats');
            $router->get('/export-csv', [PositionController::class, 'apiExportCsv'])->name('api.positions.export-csv');
        });
        
        // ==========================================
        // DEPARTMENTS ROUTES
        // ==========================================
        
        $router->group(['prefix' => 'departments', 'middleware' => ['auth:api']], function($router) {
            $router->get('/', [DepartamentoController::class, 'apiIndex'])->name('api.departments.index');
            $router->post('/', [DepartamentoController::class, 'apiStore'])->name('api.departments.store');
            $router->get('/{id}', [DepartamentoController::class, 'apiShow'])->where('id', '[0-9]+')->name('api.departments.show');
            $router->put('/{id}', [DepartamentoController::class, 'apiUpdate'])->where('id', '[0-9]+')->name('api.departments.update');
            $router->delete('/{id}', [DepartamentoController::class, 'apiDestroy'])->where('id', '[0-9]+')->name('api.departments.destroy');
            $router->post('/{id}/assign-responsable', [DepartamentoController::class, 'apiAssignResponsable'])->where('id', '[0-9]+')->name('api.departments.assign-responsable');
            $router->get('/stats', [DepartamentoController::class, 'apiStats'])->name('api.departments.stats');
            $router->get('/export-csv', [DepartamentoController::class, 'apiExportCsv'])->name('api.departments.export-csv');
        });
        
        // ==========================================
        // SETTINGS ROUTES
        // ==========================================
        
        $router->group(['prefix' => 'settings', 'middleware' => ['auth:api']], function($router) {
            $router->get('/', [SettingsController::class, 'apiIndex'])->name('api.settings.index');
            $router->put('/system', [SettingsController::class, 'apiUpdateSystem'])->name('api.settings.update-system');
            $router->put('/email', [SettingsController::class, 'apiUpdateEmail'])->name('api.settings.update-email');
            $router->put('/security', [SettingsController::class, 'apiUpdateSecurity'])->name('api.settings.update-security');
            $router->put('/themes', [SettingsController::class, 'apiUpdateThemes'])->name('api.settings.update-themes');
            $router->put('/integrations', [SettingsController::class, 'apiUpdateIntegrations'])->name('api.settings.update-integrations');
            $router->put('/backup', [SettingsController::class, 'apiUpdateBackup'])->name('api.settings.update-backup');
            
            // Backup management
            $router->get('/backups', [SettingsController::class, 'apiGetBackups'])->name('api.settings.backups');
            $router->post('/backups', [SettingsController::class, 'apiCreateBackup'])->name('api.settings.create-backup');
            $router->delete('/backups/{id}', [SettingsController::class, 'apiDeleteBackup'])->where('id', '[0-9]+')->name('api.settings.delete-backup');
            $router->get('/backups/{id}/download', [SettingsController::class, 'apiDownloadBackup'])->where('id', '[0-9]+')->name('api.settings.download-backup');
            $router->post('/backups/clean-expired', [SettingsController::class, 'apiCleanExpiredBackups'])->name('api.settings.clean-expired-backups');
            $router->get('/backups/stats', [SettingsController::class, 'apiGetBackupStats'])->name('api.settings.backup-stats');
        });
        
        // ==========================================
        // ROLES AND PERMISSIONS ROUTES
        // ==========================================
        
        $router->group(['prefix' => 'roles', 'middleware' => ['auth:api', 'admin']], function($router) {
            $router->get('/', [RoleController::class, 'apiIndex'])->name('api.roles.index');
            $router->post('/', [RoleController::class, 'apiStore'])->name('api.roles.store');
            $router->get('/{id}', [RoleController::class, 'apiShow'])->where('id', '[0-9]+')->name('api.roles.show');
            $router->put('/{id}', [RoleController::class, 'apiUpdate'])->where('id', '[0-9]+')->name('api.roles.update');
            $router->delete('/{id}', [RoleController::class, 'apiDestroy'])->where('id', '[0-9]+')->name('api.roles.destroy');
            $router->post('/{id}/assign-permissions', [RoleController::class, 'apiAssignPermissions'])->where('id', '[0-9]+')->name('api.roles.assign-permissions');
            $router->post('/{id}/remove-permissions', [RoleController::class, 'apiRemovePermissions'])->where('id', '[0-9]+')->name('api.roles.remove-permissions');
        });
        
        $router->group(['prefix' => 'permissions', 'middleware' => ['auth:api', 'admin']], function($router) {
            $router->get('/', [PermissionController::class, 'apiIndex'])->name('api.permissions.index');
            $router->post('/', [PermissionController::class, 'apiStore'])->name('api.permissions.store');
            $router->get('/{id}', [PermissionController::class, 'apiShow'])->where('id', '[0-9]+')->name('api.permissions.show');
            $router->put('/{id}', [PermissionController::class, 'apiUpdate'])->where('id', '[0-9]+')->name('api.permissions.update');
            $router->delete('/{id}', [PermissionController::class, 'apiDestroy'])->where('id', '[0-9]+')->name('api.permissions.destroy');
        });
        
        // ==========================================
        // DASHBOARD ROUTES
        // ==========================================
        
        $router->group(['prefix' => 'dashboard', 'middleware' => ['auth:api']], function($router) {
            $router->get('/', [DashboardController::class, 'apiIndex'])->name('api.dashboard.index');
            $router->get('/stats', [DashboardController::class, 'apiStats'])->name('api.dashboard.stats');
            $router->get('/recent-activity', [DashboardController::class, 'apiRecentActivity'])->name('api.dashboard.recent-activity');
            $router->get('/notifications', [DashboardController::class, 'apiNotifications'])->name('api.dashboard.notifications');
        });
        
        // ==========================================
        // BLOG ROUTES
        // ==========================================
        
        $router->group(['prefix' => 'blog', 'middleware' => ['auth:api']], function($router) {
            $router->get('/posts', [PostController::class, 'apiIndex'])->name('api.blog.posts.index');
            $router->post('/posts', [PostController::class, 'apiStore'])->name('api.blog.posts.store');
            $router->get('/posts/{id}', [PostController::class, 'apiShow'])->where('id', '[0-9]+')->name('api.blog.posts.show');
            $router->put('/posts/{id}', [PostController::class, 'apiUpdate'])->where('id', '[0-9]+')->name('api.blog.posts.update');
            $router->delete('/posts/{id}', [PostController::class, 'apiDestroy'])->where('id', '[0-9]+')->name('api.blog.posts.destroy');
            
            $router->get('/categories', [BlogCategoryController::class, 'apiIndex'])->name('api.blog.categories.index');
            $router->post('/categories', [BlogCategoryController::class, 'apiStore'])->name('api.blog.categories.store');
            $router->get('/categories/{id}', [BlogCategoryController::class, 'apiShow'])->where('id', '[0-9]+')->name('api.blog.categories.show');
            $router->put('/categories/{id}', [BlogCategoryController::class, 'apiUpdate'])->where('id', '[0-9]+')->name('api.blog.categories.update');
            $router->delete('/categories/{id}', [BlogCategoryController::class, 'apiDestroy'])->where('id', '[0-9]+')->name('api.blog.categories.destroy');
            
            $router->get('/tags', [BlogTagController::class, 'apiIndex'])->name('api.blog.tags.index');
            $router->post('/tags', [BlogTagController::class, 'apiStore'])->name('api.blog.tags.store');
            $router->get('/tags/{id}', [BlogTagController::class, 'apiShow'])->where('id', '[0-9]+')->name('api.blog.tags.show');
            $router->put('/tags/{id}', [BlogTagController::class, 'apiUpdate'])->where('id', '[0-9]+')->name('api.blog.tags.update');
            $router->delete('/tags/{id}', [BlogTagController::class, 'apiDestroy'])->where('id', '[0-9]+')->name('api.blog.tags.destroy');
            
            $router->get('/comments', [BlogCommentController::class, 'apiIndex'])->name('api.blog.comments.index');
            $router->post('/comments', [BlogCommentController::class, 'apiStore'])->name('api.blog.comments.store');
            $router->get('/comments/{id}', [BlogCommentController::class, 'apiShow'])->where('id', '[0-9]+')->name('api.blog.comments.show');
            $router->put('/comments/{id}', [BlogCommentController::class, 'apiUpdate'])->where('id', '[0-9]+')->name('api.blog.comments.update');
            $router->delete('/comments/{id}', [BlogCommentController::class, 'apiDestroy'])->where('id', '[0-9]+')->name('api.blog.comments.destroy');
        });
        
        // ==========================================
        // PROJECT MANAGEMENT ROUTES
        // ==========================================
        
        $router->group(['prefix' => 'projects', 'middleware' => ['auth:api']], function($router) {
            $router->get('/', [ProjectController::class, 'apiIndex'])->name('api.projects.index');
            $router->post('/', [ProjectController::class, 'apiStore'])->name('api.projects.store');
            $router->get('/{id}', [ProjectController::class, 'apiShow'])->where('id', '[0-9]+')->name('api.projects.show');
            $router->put('/{id}', [ProjectController::class, 'apiUpdate'])->where('id', '[0-9]+')->name('api.projects.update');
            $router->delete('/{id}', [ProjectController::class, 'apiDestroy'])->where('id', '[0-9]+')->name('api.projects.destroy');
        });
        
        $router->group(['prefix' => 'tasks', 'middleware' => ['auth:api']], function($router) {
            $router->get('/', [TaskController::class, 'apiIndex'])->name('api.tasks.index');
            $router->post('/', [TaskController::class, 'apiStore'])->name('api.tasks.store');
            $router->get('/{id}', [TaskController::class, 'apiShow'])->where('id', '[0-9]+')->name('api.tasks.show');
            $router->put('/{id}', [TaskController::class, 'apiUpdate'])->where('id', '[0-9]+')->name('api.tasks.update');
            $router->delete('/{id}', [TaskController::class, 'apiDestroy'])->where('id', '[0-9]+')->name('api.tasks.destroy');
            
            // Kanban specific routes
            $router->get('/kanban', [TaskController::class, 'kanban'])->name('api.tasks.kanban');
            $router->put('/{id}/status', [TaskController::class, 'updateStatus'])->where('id', '[0-9]+')->name('api.tasks.update-status');
            $router->put('/{id}/assign', [TaskController::class, 'assign'])->where('id', '[0-9]+')->name('api.tasks.assign');
        });
        
        $router->group(['prefix' => 'incidents', 'middleware' => ['auth:api']], function($router) {
            $router->get('/', [IncidentController::class, 'apiIndex'])->name('api.incidents.index');
            $router->post('/', [IncidentController::class, 'apiStore'])->name('api.incidents.store');
            $router->get('/{id}', [IncidentController::class, 'apiShow'])->where('id', '[0-9]+')->name('api.incidents.show');
            $router->put('/{id}', [IncidentController::class, 'apiUpdate'])->where('id', '[0-9]+')->name('api.incidents.update');
            $router->delete('/{id}', [IncidentController::class, 'apiDestroy'])->where('id', '[0-9]+')->name('api.incidents.destroy');
        });
        
        $router->group(['prefix' => 'test-cases', 'middleware' => ['auth:api']], function($router) {
            $router->get('/', [TestCaseController::class, 'apiIndex'])->name('api.test-cases.index');
            $router->post('/', [TestCaseController::class, 'apiStore'])->name('api.test-cases.store');
            $router->get('/{id}', [TestCaseController::class, 'apiShow'])->where('id', '[0-9]+')->name('api.test-cases.show');
            $router->put('/{id}', [TestCaseController::class, 'apiUpdate'])->where('id', '[0-9]+')->name('api.test-cases.update');
            $router->delete('/{id}', [TestCaseController::class, 'apiDestroy'])->where('id', '[0-9]+')->name('api.test-cases.destroy');
        });
        
        $router->group(['prefix' => 'iterations', 'middleware' => ['auth:api']], function($router) {
            $router->get('/', [IterationController::class, 'apiIndex'])->name('api.iterations.index');
            $router->post('/', [IterationController::class, 'apiStore'])->name('api.iterations.store');
            $router->get('/{id}', [IterationController::class, 'apiShow'])->where('id', '[0-9]+')->name('api.iterations.show');
            $router->put('/{id}', [IterationController::class, 'apiUpdate'])->where('id', '[0-9]+')->name('api.iterations.update');
            $router->delete('/{id}', [IterationController::class, 'apiDestroy'])->where('id', '[0-9]+')->name('api.iterations.destroy');
        });
        
        // ==========================================
        // NOTIFICATIONS ROUTES
        // ==========================================
        
        $router->group(['prefix' => 'notifications', 'middleware' => ['auth:api']], function($router) {
            $router->get('/', [NotificacionController::class, 'apiIndex'])->name('api.notifications.index');
            $router->post('/', [NotificacionController::class, 'apiStore'])->name('api.notifications.store');
            $router->get('/{id}', [NotificacionController::class, 'apiShow'])->where('id', '[0-9]+')->name('api.notifications.show');
            $router->put('/{id}', [NotificacionController::class, 'apiUpdate'])->where('id', '[0-9]+')->name('api.notifications.update');
            $router->delete('/{id}', [NotificacionController::class, 'apiDestroy'])->where('id', '[0-9]+')->name('api.notifications.destroy');
            $router->post('/{id}/mark-read', [NotificacionController::class, 'apiMarkAsRead'])->where('id', '[0-9]+')->name('api.notifications.mark-read');
            $router->post('/mark-all-read', [NotificacionController::class, 'apiMarkAllAsRead'])->name('api.notifications.mark-all-read');
        });
        
        // ==========================================
        // AUDIT ROUTES
        // ==========================================
        
        $router->group(['prefix' => 'audit', 'middleware' => ['auth:api', 'admin']], function($router) {
            $router->get('/', [AuditoriaController::class, 'apiIndex'])->name('api.audit.index');
            $router->get('/{id}', [AuditoriaController::class, 'apiShow'])->where('id', '[0-9]+')->name('api.audit.show');
            $router->get('/export', [AuditoriaController::class, 'apiExport'])->name('api.audit.export');
        });
        
        // ==========================================
        // SESSION ROUTES
        // ==========================================
        
        $router->group(['prefix' => 'sessions', 'middleware' => ['auth:api']], function($router) {
            $router->get('/', [SesionController::class, 'apiIndex'])->name('api.sessions.index');
            $router->get('/{id}', [SesionController::class, 'apiShow'])->where('id', '[0-9]+')->name('api.sessions.show');
            $router->delete('/{id}', [SesionController::class, 'apiDestroy'])->where('id', '[0-9]+')->name('api.sessions.destroy');
            $router->post('/terminate-all', [SesionController::class, 'apiTerminateAll'])->name('api.sessions.terminate-all');
        });
        
        // ==========================================
        // CONTACT ROUTES
        // ==========================================
        
        $router->group(['prefix' => 'contact'], function($router) {
            $router->post('/', [ContactController::class, 'apiStore'])->name('api.contact.store');
            $router->get('/messages', [ContactController::class, 'apiIndex'])->middleware(['auth:api', 'admin'])->name('api.contact.messages');
            $router->get('/messages/{id}', [ContactController::class, 'apiShow'])->middleware(['auth:api', 'admin'])->where('id', '[0-9]+')->name('api.contact.messages.show');
            $router->put('/messages/{id}', [ContactController::class, 'apiUpdate'])->middleware(['auth:api', 'admin'])->where('id', '[0-9]+')->name('api.contact.messages.update');
            $router->delete('/messages/{id}', [ContactController::class, 'apiDestroy'])->middleware(['auth:api', 'admin'])->where('id', '[0-9]+')->name('api.contact.messages.destroy');
        });
    });
};
