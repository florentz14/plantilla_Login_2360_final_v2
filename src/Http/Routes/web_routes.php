<?php

declare(strict_types=1);

/**
 * Web Routes - Rutas Públicas
 * 
 * Este archivo contiene todas las rutas web públicas de la aplicación.
 * Incluye páginas estáticas, autenticación y rutas públicas.
 * 
 * @version 1.0.0
 */

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserGroupController;
use App\Http\Controllers\UserAddressController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PerformanceController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\ToolsController;
use App\Http\Controllers\UserCertificateController;
use App\Http\Controllers\PosicionController;
use App\Http\Controllers\DepartamentoController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\BlogPostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\BlogCommentController;
use App\Http\Controllers\BlogCategoryController;
use App\Http\Controllers\BlogTagController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\TestCaseController;
use App\Http\Controllers\IterationController;
use App\Http\Controllers\NotificacionController;
use App\Http\Controllers\AuditoriaController;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\ContentController;

return function(\App\Http\Core\Router $router) {
    
    // ==========================================
    // RUTAS PÚBLICAS
    // ==========================================
    
    // Home page
    $router->get('/', [HomeController::class, 'index'])->name('home');
    
    // Ruta de prueba del layout
    $router->get('/layout-test', function() {
        $container = $GLOBALS['container'] ?? null;
        if (!$container) {
            echo 'Container not available';
            return;
        }
        
        if (!$container->has('view')) {
            echo 'View not available in container';
            return;
        }
        
        try {
            $view = $container->get('view');
            echo $view->render('pages/layout-test');
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    })->name('layout-test');
    
    // Ruta de prueba simple
    $router->get('/simple-test', function() {
        $container = $GLOBALS['container'] ?? null;
        if (!$container) {
            echo 'Container not available';
            return;
        }
        
        if (!$container->has('view')) {
            echo 'View not available in container';
            return;
        }
        
        try {
            $view = $container->get('view');
            echo $view->render('pages/simple-layout-test');
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    })->name('simple-test');
    
    // Ruta de prueba del sistema de secciones
    $router->get('/section-test', function() {
        $container = $GLOBALS['container'] ?? null;
        if (!$container) {
            echo 'Container not available';
            return;
        }
        
        if (!$container->has('view')) {
            echo 'View not available in container';
            return;
        }
        
        try {
            $view = $container->get('view');
            echo $view->render('pages/section-test');
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    })->name('section-test');
    
    // Ruta de prueba de contenido simple
    $router->get('/content-test', function() {
        $container = $GLOBALS['container'] ?? null;
        if (!$container) {
            echo 'Container not available';
            return;
        }
        
        if (!$container->has('view')) {
            echo 'View not available in container';
            return;
        }
        
        try {
            $view = $container->get('view');
            echo $view->render('pages/simple-content-test');
        } catch (Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    })->name('content-test');
    
    // Static pages
    $router->get('/about', function() {
        return view('pages/static/about');
    })->name('about');
    
    $router->get('/contact', function() {
        return view('pages/static/contact');
    })->name('contact');
    
    $router->get('/services', function() {
        return view('pages/static/services');
    })->name('services');
    
    $router->get('/documentation', function() {
        return view('pages/static/doc');
    })->name('documentation');
    
    $router->get('/faq', function() {
        return view('pages/static/faq');
    })->name('faq');
    
    $router->get('/privacy-policy', function() {
        return view('pages/static/privacy');
    })->name('privacy-policy');
    
    $router->get('/terms', function() {
        return view('pages/static/terms');
    })->name('terms');


// ==========================================
    // RUTAS DE AUTENTICACIÓN
// ==========================================

    $router->get('/login', [AuthController::class, 'showLogin'])->name('login');
    $router->post('/login', [AuthController::class, 'login'])->name('login.post');
    
    $router->get('/register', [AuthController::class, 'showRegister'])->name('register');
    $router->post('/register', [AuthController::class, 'register'])->name('register.post');
    
    $router->get('/logout', [AuthController::class, 'logout'])->name('logout');
    $router->post('/logout', [AuthController::class, 'logout'])->name('logout.post');
    
    // Password reset
    $router->get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('forgot-password');
    $router->post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot-password.post');
    
    $router->get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('reset-password');
    $router->post('/reset-password', [AuthController::class, 'resetPassword'])->name('reset-password.post');
    
    // Email verification
    $router->get('/verify-email/{token}', [AuthController::class, 'verifyEmail'])->name('verify-email');

// ==========================================
    // RUTAS PROTEGIDAS
// ==========================================

    // Dashboard (protected)
    $router->get('/dashboard', [DashboardController::class, 'index'])
           ->middleware(['auth'])
           ->name('dashboard');
           
    // Dashboard sub-routes
    $router->get('/dashboard/overview', [DashboardController::class, 'overview'])
           ->middleware(['auth'])
           ->name('dashboard.overview');
           
    $router->get('/dashboard/users', [DashboardController::class, 'users'])
           ->middleware(['auth'])
           ->name('dashboard.users');
           
    $router->get('/dashboard/issues', [DashboardController::class, 'issues'])
           ->middleware(['auth'])
           ->name('dashboard.issues');
           
    $router->get('/dashboard/blog', [DashboardController::class, 'blog'])
           ->middleware(['auth'])
           ->name('dashboard.blog');
           
    $router->get('/dashboard/activity', [DashboardController::class, 'activity'])
           ->middleware(['auth'])
           ->name('dashboard.activity');
           
    $router->get('/dashboard/performance', [DashboardController::class, 'performance'])
           ->middleware(['auth'])
           ->name('dashboard.performance');
           
    $router->get('/dashboard/projects', [DashboardController::class, 'projects'])
           ->middleware(['auth'])
           ->name('dashboard.projects');
           
    $router->get('/dashboard/tasks', [DashboardController::class, 'tasks'])
           ->middleware(['auth'])
           ->name('dashboard.tasks');

// ==========================================
    // USER MANAGEMENT ROUTES
// ==========================================

    $router->group(['middleware' => ['auth']], function($router) {
        // User Profiles
        $router->get('/users/profiles', [ProfileController::class, 'index'])->name('users.profiles.index');
        $router->get('/users/profiles/{id}', [ProfileController::class, 'show'])->where('id', '[0-9]+')->name('users.profiles.show');
        $router->get('/users/profiles/{id}/edit', [ProfileController::class, 'edit'])->where('id', '[0-9]+')->name('users.profiles.edit');
        $router->put('/users/profiles/{id}', [ProfileController::class, 'update'])->where('id', '[0-9]+')->name('users.profiles.update');
        
        // User Settings
        $router->get('/users/settings', [SettingsController::class, 'index'])->name('users.settings.index');
        $router->post('/users/settings', [SettingsController::class, 'update'])->name('users.settings.update');
        
        // User Groups
        $router->get('/users/groups', [UserGroupController::class, 'index'])->name('users.groups.index');
        $router->get('/users/groups/create', [UserGroupController::class, 'create'])->name('users.groups.create');
        $router->post('/users/groups', [UserGroupController::class, 'store'])->name('users.groups.store');
        $router->get('/users/groups/{id}', [UserGroupController::class, 'show'])->where('id', '[0-9]+')->name('users.groups.show');
        $router->get('/users/groups/{id}/edit', [UserGroupController::class, 'edit'])->where('id', '[0-9]+')->name('users.groups.edit');
        $router->put('/users/groups/{id}', [UserGroupController::class, 'update'])->where('id', '[0-9]+')->name('users.groups.update');
        $router->delete('/users/groups/{id}', [UserGroupController::class, 'destroy'])->where('id', '[0-9]+')->name('users.groups.destroy');
        
        // User Addresses
        $router->get('/users/address', [UserAddressController::class, 'index'])->name('users.address.index');
        $router->get('/users/address/create', [UserAddressController::class, 'create'])->name('users.address.create');
        $router->post('/users/address', [UserAddressController::class, 'store'])->name('users.address.store');
        $router->get('/users/address/{id}', [UserAddressController::class, 'show'])->where('id', '[0-9]+')->name('users.address.show');
        $router->get('/users/address/{id}/edit', [UserAddressController::class, 'edit'])->where('id', '[0-9]+')->name('users.address.edit');
        $router->put('/users/address/{id}', [UserAddressController::class, 'update'])->where('id', '[0-9]+')->name('users.address.update');
        $router->delete('/users/address/{id}', [UserAddressController::class, 'destroy'])->where('id', '[0-9]+')->name('users.address.destroy');
        
        // User Certificates
        $router->get('/users/certificates', [UserCertificateController::class, 'index'])->name('users.certificates.index');
        $router->get('/users/certificates/create', [UserCertificateController::class, 'create'])->name('users.certificates.create');
        $router->post('/users/certificates', [UserCertificateController::class, 'store'])->name('users.certificates.store');
        $router->get('/users/certificates/{id}', [UserCertificateController::class, 'show'])->where('id', '[0-9]+')->name('users.certificates.show');
        $router->get('/users/certificates/{id}/edit', [UserCertificateController::class, 'edit'])->where('id', '[0-9]+')->name('users.certificates.edit');
        $router->put('/users/certificates/{id}', [UserCertificateController::class, 'update'])->where('id', '[0-9]+')->name('users.certificates.update');
        $router->delete('/users/certificates/{id}', [UserCertificateController::class, 'destroy'])->where('id', '[0-9]+')->name('users.certificates.destroy');
        
        // Additional user routes from sidebar
        $router->get('/users/dashboard', [UserController::class, 'dashboard'])->name('users.dashboard');
        $router->get('/users', [UserController::class, 'index'])->name('users.index');
        $router->get('/users/create', [UserController::class, 'create'])->name('users.create');
        $router->post('/users', [UserController::class, 'store'])->name('users.store');
        $router->get('/users/{id}', [UserController::class, 'show'])->where('id', '[0-9]+')->name('users.show');
        $router->get('/users/{id}/edit', [UserController::class, 'edit'])->where('id', '[0-9]+')->name('users.edit');
        $router->put('/users/{id}', [UserController::class, 'update'])->where('id', '[0-9]+')->name('users.update');
        $router->delete('/users/{id}', [UserController::class, 'destroy'])->where('id', '[0-9]+')->name('users.destroy');
        $router->get('/users/import', [UserController::class, 'import'])->name('users.import');
        $router->post('/users/import', [UserController::class, 'importStore'])->name('users.import.store');
        $router->get('/users/activity', [UserController::class, 'activity'])->name('users.activity');
        
        // Positions
        $router->get('/positions', [PosicionController::class, 'index'])->name('positions.index');
        $router->get('/positions/create', [PosicionController::class, 'create'])->name('positions.create');
        $router->post('/positions', [PosicionController::class, 'store'])->name('positions.store');
        $router->get('/positions/{id}', [PosicionController::class, 'show'])->where('id', '[0-9]+')->name('positions.show');
        $router->get('/positions/{id}/edit', [PosicionController::class, 'edit'])->where('id', '[0-9]+')->name('positions.edit');
        $router->put('/positions/{id}', [PosicionController::class, 'update'])->where('id', '[0-9]+')->name('positions.update');
        $router->delete('/positions/{id}', [PosicionController::class, 'destroy'])->where('id', '[0-9]+')->name('positions.destroy');
        
        // Departments
        $router->get('/departments', [DepartamentoController::class, 'index'])->name('departments.index');
        $router->get('/departments/create', [DepartamentoController::class, 'create'])->name('departments.create');
        $router->post('/departments', [DepartamentoController::class, 'store'])->name('departments.store');
        $router->get('/departments/{id}', [DepartamentoController::class, 'show'])->where('id', '[0-9]+')->name('departments.show');
        $router->get('/departments/{id}/edit', [DepartamentoController::class, 'edit'])->where('id', '[0-9]+')->name('departments.edit');
        $router->put('/departments/{id}', [DepartamentoController::class, 'update'])->where('id', '[0-9]+')->name('departments.update');
        $router->delete('/departments/{id}', [DepartamentoController::class, 'destroy'])->where('id', '[0-9]+')->name('departments.destroy');
        
        // Roles
        $router->get('/roles', [RoleController::class, 'index'])->name('roles.index');
        $router->get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
        $router->post('/roles', [RoleController::class, 'store'])->name('roles.store');
        $router->get('/roles/{id}', [RoleController::class, 'show'])->where('id', '[0-9]+')->name('roles.show');
        $router->get('/roles/{id}/edit', [RoleController::class, 'edit'])->where('id', '[0-9]+')->name('roles.edit');
        $router->put('/roles/{id}', [RoleController::class, 'update'])->where('id', '[0-9]+')->name('roles.update');
        $router->delete('/roles/{id}', [RoleController::class, 'destroy'])->where('id', '[0-9]+')->name('roles.destroy');
        
        // Role Assignment
        $router->get('/roles/assign', [RoleController::class, 'assign'])->name('roles.assign');
        $router->post('/roles/assign', [RoleController::class, 'assignRole'])->name('roles.assign-role');
        $router->delete('/roles/assign', [RoleController::class, 'removeRole'])->name('roles.remove-role');
        
        // User Groups
        $router->get('/user-groups', [UserGroupController::class, 'index'])->name('user-groups.index');
        $router->get('/user-groups/create', [UserGroupController::class, 'create'])->name('user-groups.create');
        $router->post('/user-groups', [UserGroupController::class, 'store'])->name('user-groups.store');
        $router->get('/user-groups/{id}', [UserGroupController::class, 'show'])->where('id', '[0-9]+')->name('user-groups.show');
        $router->get('/user-groups/{id}/edit', [UserGroupController::class, 'edit'])->where('id', '[0-9]+')->name('user-groups.edit');
        $router->put('/user-groups/{id}', [UserGroupController::class, 'update'])->where('id', '[0-9]+')->name('user-groups.update');
        $router->delete('/user-groups/{id}', [UserGroupController::class, 'destroy'])->where('id', '[0-9]+')->name('user-groups.destroy');
        $router->post('/user-groups/{id}/assign-users', [UserGroupController::class, 'assignUsers'])->where('id', '[0-9]+')->name('user-groups.assign-users');
        $router->post('/user-groups/{id}/remove-users', [UserGroupController::class, 'removeUsers'])->where('id', '[0-9]+')->name('user-groups.remove-users');
        $router->get('/user-groups/export-csv', [UserGroupController::class, 'exportCsv'])->name('user-groups.export-csv');
        $router->get('/user-groups/export-pdf', [UserGroupController::class, 'exportPdf'])->name('user-groups.export-pdf');
        
        // Permissions
        $router->get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
        $router->get('/permissions/create', [PermissionController::class, 'create'])->name('permissions.create');
        $router->post('/permissions', [PermissionController::class, 'store'])->name('permissions.store');
        $router->get('/permissions/{id}', [PermissionController::class, 'show'])->where('id', '[0-9]+')->name('permissions.show');
        $router->get('/permissions/{id}/edit', [PermissionController::class, 'edit'])->where('id', '[0-9]+')->name('permissions.edit');
        $router->put('/permissions/{id}', [PermissionController::class, 'update'])->where('id', '[0-9]+')->name('permissions.update');
        $router->delete('/permissions/{id}', [PermissionController::class, 'destroy'])->where('id', '[0-9]+')->name('permissions.destroy');
        
        // Permission Assignment
        $router->get('/permissions/assign', [PermissionController::class, 'assign'])->name('permissions.assign');
        $router->post('/permissions/assign', [PermissionController::class, 'assignPermission'])->name('permissions.assign-permission');
        $router->delete('/permissions/assign', [PermissionController::class, 'removePermission'])->name('permissions.remove-permission');
        
        // Permission Groups
        $router->get('/permissions/groups', [PermissionController::class, 'groups'])->name('permissions.groups');
        
        
        // Blog Categories
        $router->get('/blog/categories', [BlogCategoryController::class, 'index'])->name('blog.categories.index');
        $router->get('/blog/categories/create', [BlogCategoryController::class, 'create'])->name('blog.categories.create');
        $router->post('/blog/categories', [BlogCategoryController::class, 'store'])->name('blog.categories.store');
        $router->get('/blog/categories/{id}', [BlogCategoryController::class, 'show'])->where('id', '[0-9]+')->name('blog.categories.show');
        $router->get('/blog/categories/{id}/edit', [BlogCategoryController::class, 'edit'])->where('id', '[0-9]+')->name('blog.categories.edit');
        $router->put('/blog/categories/{id}', [BlogCategoryController::class, 'update'])->where('id', '[0-9]+')->name('blog.categories.update');
        
        // Content Management (Private)
        $router->get('/contents', [ContentController::class, 'index'])->name('contents.index');
        $router->get('/contents/posts', [BlogPostController::class, 'index'])->name('contents.posts.index');
        $router->get('/contents/posts/create', [BlogPostController::class, 'create'])->name('contents.posts.create');
        $router->post('/contents/posts', [BlogPostController::class, 'store'])->name('contents.posts.store');
        $router->get('/contents/posts/{id}', [BlogPostController::class, 'show'])->where('id', '[0-9]+')->name('contents.posts.show');
        $router->get('/contents/posts/{id}/edit', [BlogPostController::class, 'edit'])->where('id', '[0-9]+')->name('contents.posts.edit');
        $router->put('/contents/posts/{id}', [BlogPostController::class, 'update'])->where('id', '[0-9]+')->name('contents.posts.update');
        $router->delete('/contents/posts/{id}', [BlogPostController::class, 'destroy'])->where('id', '[0-9]+')->name('contents.posts.destroy');
        $router->post('/contents/posts/{id}/publish', [BlogPostController::class, 'publish'])->where('id', '[0-9]+')->name('contents.posts.publish');
        $router->post('/contents/posts/{id}/unpublish', [BlogPostController::class, 'unpublish'])->where('id', '[0-9]+')->name('contents.posts.unpublish');
        $router->post('/contents/posts/{id}/duplicate', [BlogPostController::class, 'duplicate'])->where('id', '[0-9]+')->name('contents.posts.duplicate');
        
        // Content Categories
        $router->get('/contents/categories', [BlogCategoryController::class, 'contentsIndex'])->name('contents.categories.index');
        $router->get('/contents/categories/create', [BlogCategoryController::class, 'contentsCreate'])->name('contents.categories.create');
        $router->post('/contents/categories', [BlogCategoryController::class, 'contentsStore'])->name('contents.categories.store');
        $router->get('/contents/categories/{id}', [BlogCategoryController::class, 'contentsShow'])->where('id', '[0-9]+')->name('contents.categories.show');
        $router->get('/contents/categories/{id}/edit', [BlogCategoryController::class, 'contentsEdit'])->where('id', '[0-9]+')->name('contents.categories.edit');
        $router->put('/contents/categories/{id}', [BlogCategoryController::class, 'contentsUpdate'])->where('id', '[0-9]+')->name('contents.categories.update');
        $router->delete('/contents/categories/{id}', [BlogCategoryController::class, 'contentsDestroy'])->where('id', '[0-9]+')->name('contents.categories.destroy');
        
        // Content Tags
        $router->get('/contents/tags', [BlogTagController::class, 'contentsIndex'])->name('contents.tags.index');
        $router->get('/contents/tags/create', [BlogTagController::class, 'contentsCreate'])->name('contents.tags.create');
        $router->post('/contents/tags', [BlogTagController::class, 'contentsStore'])->name('contents.tags.store');
        $router->get('/contents/tags/{id}', [BlogTagController::class, 'contentsShow'])->where('id', '[0-9]+')->name('contents.tags.show');
        $router->get('/contents/tags/{id}/edit', [BlogTagController::class, 'contentsEdit'])->where('id', '[0-9]+')->name('contents.tags.edit');
        $router->put('/contents/tags/{id}', [BlogTagController::class, 'contentsUpdate'])->where('id', '[0-9]+')->name('contents.tags.update');
        $router->delete('/contents/tags/{id}', [BlogTagController::class, 'contentsDestroy'])->where('id', '[0-9]+')->name('contents.tags.destroy');
        
        // Content Comments
        $router->get('/contents/comments', [BlogCommentController::class, 'contentsIndex'])->name('contents.comments.index');
        $router->get('/contents/comments/{id}', [BlogCommentController::class, 'contentsShow'])->where('id', '[0-9]+')->name('contents.comments.show');
        $router->post('/contents/comments/{id}/approve', [BlogCommentController::class, 'approve'])->where('id', '[0-9]+')->name('contents.comments.approve');
        $router->post('/contents/comments/{id}/reject', [BlogCommentController::class, 'reject'])->where('id', '[0-9]+')->name('contents.comments.reject');
        $router->delete('/contents/comments/{id}', [BlogCommentController::class, 'contentsDestroy'])->where('id', '[0-9]+')->name('contents.comments.destroy');
        
        // Content Media
        $router->get('/contents/media', [MediaController::class, 'contentsIndex'])->name('contents.media.index');
        $router->get('/contents/media/create', [MediaController::class, 'contentsCreate'])->name('contents.media.create');
        $router->post('/contents/media', [MediaController::class, 'contentsStore'])->name('contents.media.store');
        $router->get('/contents/media/{id}', [MediaController::class, 'contentsShow'])->where('id', '[0-9]+')->name('contents.media.show');
        $router->get('/contents/media/{id}/edit', [MediaController::class, 'contentsEdit'])->where('id', '[0-9]+')->name('contents.media.edit');
        $router->put('/contents/media/{id}', [MediaController::class, 'contentsUpdate'])->where('id', '[0-9]+')->name('contents.media.update');
        $router->delete('/contents/media/{id}', [MediaController::class, 'contentsDestroy'])->where('id', '[0-9]+')->name('contents.media.destroy');
        $router->delete('/blog/categories/{id}', [BlogCategoryController::class, 'destroy'])->where('id', '[0-9]+')->name('blog.categories.destroy');
        
        // Blog Media (Public)
        $router->get('/blog/media', [MediaController::class, 'index'])->name('blog.media.index');
        
        // Blog Tags
        $router->get('/blog/tags', [BlogTagController::class, 'index'])->name('blog.tags.index');
        $router->get('/blog/tags/create', [BlogTagController::class, 'create'])->name('blog.tags.create');
        $router->post('/blog/tags', [BlogTagController::class, 'store'])->name('blog.tags.store');
        $router->get('/blog/tags/{id}', [BlogTagController::class, 'show'])->where('id', '[0-9]+')->name('blog.tags.show');
        $router->get('/blog/tags/{id}/edit', [BlogTagController::class, 'edit'])->where('id', '[0-9]+')->name('blog.tags.edit');
        $router->put('/blog/tags/{id}', [BlogTagController::class, 'update'])->where('id', '[0-9]+')->name('blog.tags.update');
        $router->delete('/blog/tags/{id}', [BlogTagController::class, 'destroy'])->where('id', '[0-9]+')->name('blog.tags.destroy');
        
        // Projects
        $router->get('/projects', [ProjectController::class, 'index'])->name('projects.index');
        $router->get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
        $router->post('/projects', [ProjectController::class, 'store'])->name('projects.store');
        $router->get('/projects/{id}', [ProjectController::class, 'show'])->where('id', '[0-9]+')->name('projects.show');
        $router->get('/projects/{id}/edit', [ProjectController::class, 'edit'])->where('id', '[0-9]+')->name('projects.edit');
        $router->put('/projects/{id}', [ProjectController::class, 'update'])->where('id', '[0-9]+')->name('projects.update');
        $router->delete('/projects/{id}', [ProjectController::class, 'destroy'])->where('id', '[0-9]+')->name('projects.destroy');
        
        // Tasks
        $router->get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
        $router->get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
        $router->post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
        $router->get('/tasks/{id}', [TaskController::class, 'show'])->where('id', '[0-9]+')->name('tasks.show');
        $router->get('/tasks/{id}/edit', [TaskController::class, 'edit'])->where('id', '[0-9]+')->name('tasks.edit');
        $router->put('/tasks/{id}', [TaskController::class, 'update'])->where('id', '[0-9]+')->name('tasks.update');
        $router->delete('/tasks/{id}', [TaskController::class, 'destroy'])->where('id', '[0-9]+')->name('tasks.destroy');
        
        // Additional task routes from sidebar
        $router->get('/tasks/mine', [TaskController::class, 'mine'])->name('tasks.mine');
        $router->get('/tasks/kanban', [TaskController::class, 'kanban'])->name('tasks.kanban');
        
        // Incidents
        $router->get('/incidents', [IncidentController::class, 'index'])->name('incidents.index');
        $router->get('/incidents/create', [IncidentController::class, 'create'])->name('incidents.create');
        $router->post('/incidents', [IncidentController::class, 'store'])->name('incidents.store');
        $router->get('/incidents/{id}', [IncidentController::class, 'show'])->where('id', '[0-9]+')->name('incidents.show');
        $router->get('/incidents/{id}/edit', [IncidentController::class, 'edit'])->where('id', '[0-9]+')->name('incidents.edit');
        $router->put('/incidents/{id}', [IncidentController::class, 'update'])->where('id', '[0-9]+')->name('incidents.update');
        $router->delete('/incidents/{id}', [IncidentController::class, 'destroy'])->where('id', '[0-9]+')->name('incidents.destroy');
        
        // Issues routes (using IssueController)
        $router->get('/issues', [IssueController::class, 'index'])->name('issues.index');
        $router->get('/issues/create', [IssueController::class, 'create'])->name('issues.create');
        $router->post('/issues', [IssueController::class, 'store'])->name('issues.store');
        $router->get('/issues/{id}', [IssueController::class, 'show'])->where('id', '[0-9]+')->name('issues.show');
        $router->get('/issues/{id}/edit', [IssueController::class, 'edit'])->where('id', '[0-9]+')->name('issues.edit');
        $router->put('/issues/{id}', [IssueController::class, 'update'])->where('id', '[0-9]+')->name('issues.update');
        $router->delete('/issues/{id}', [IssueController::class, 'destroy'])->where('id', '[0-9]+')->name('issues.destroy');
        $router->get('/issues/mine', [IssueController::class, 'mine'])->name('issues.mine');
        $router->get('/issues/assigned', [IssueController::class, 'assigned'])->name('issues.assigned');
        $router->get('/issues/labels', [IssueController::class, 'labels'])->name('issues.labels');
        // Issues Projects (Project Management)
        $router->get('/issues/projects', [ProjectController::class, 'index'])->name('issues.projects.index');
        $router->get('/issues/projects/create', [ProjectController::class, 'create'])->name('issues.projects.create');
        $router->post('/issues/projects', [ProjectController::class, 'store'])->name('issues.projects.store');
        $router->get('/issues/projects/{id}', [ProjectController::class, 'show'])->where('id', '[0-9]+')->name('issues.projects.show');
        $router->get('/issues/projects/{id}/edit', [ProjectController::class, 'edit'])->where('id', '[0-9]+')->name('issues.projects.edit');
        $router->put('/issues/projects/{id}', [ProjectController::class, 'update'])->where('id', '[0-9]+')->name('issues.projects.update');
        $router->delete('/issues/projects/{id}', [ProjectController::class, 'destroy'])->where('id', '[0-9]+')->name('issues.projects.destroy');
        
        // Test Cases
        $router->get('/test-cases', [TestCaseController::class, 'index'])->name('test-cases.index');
        $router->get('/test-cases/create', [TestCaseController::class, 'create'])->name('test-cases.create');
        $router->post('/test-cases', [TestCaseController::class, 'store'])->name('test-cases.store');
        $router->get('/test-cases/{id}', [TestCaseController::class, 'show'])->where('id', '[0-9]+')->name('test-cases.show');
        $router->get('/test-cases/{id}/edit', [TestCaseController::class, 'edit'])->where('id', '[0-9]+')->name('test-cases.edit');
        $router->put('/test-cases/{id}', [TestCaseController::class, 'update'])->where('id', '[0-9]+')->name('test-cases.update');
        $router->delete('/test-cases/{id}', [TestCaseController::class, 'destroy'])->where('id', '[0-9]+')->name('test-cases.destroy');
        
        // Iterations
        $router->get('/iterations', [IterationController::class, 'index'])->name('iterations.index');
        $router->get('/iterations/create', [IterationController::class, 'create'])->name('iterations.create');
        $router->post('/iterations', [IterationController::class, 'store'])->name('iterations.store');
        $router->get('/iterations/{id}', [IterationController::class, 'show'])->where('id', '[0-9]+')->name('iterations.show');
        $router->get('/iterations/{id}/edit', [IterationController::class, 'edit'])->where('id', '[0-9]+')->name('iterations.edit');
        $router->put('/iterations/{id}', [IterationController::class, 'update'])->where('id', '[0-9]+')->name('iterations.update');
        $router->delete('/iterations/{id}', [IterationController::class, 'destroy'])->where('id', '[0-9]+')->name('iterations.destroy');
        
        // Notifications
        $router->get('/notifications', [NotificacionController::class, 'index'])->name('notifications.index');
        $router->get('/notifications/{id}', [NotificacionController::class, 'show'])->where('id', '[0-9]+')->name('notifications.show');
        $router->put('/notifications/{id}', [NotificacionController::class, 'update'])->where('id', '[0-9]+')->name('notifications.update');
        $router->delete('/notifications/{id}', [NotificacionController::class, 'destroy'])->where('id', '[0-9]+')->name('notifications.destroy');
        
        // Audit Trail (Admin only)
        $router->get('/audit', [AuditoriaController::class, 'index'])->middleware(['admin'])->name('audit.index');
        $router->get('/audit/{id}', [AuditoriaController::class, 'show'])->middleware(['admin'])->where('id', '[0-9]+')->name('audit.show');
        
        // Sessions (Admin only)
        $router->get('/sessions', [SesionController::class, 'index'])->middleware(['admin'])->name('sessions.index');
        $router->get('/sessions/{id}', [SesionController::class, 'show'])->middleware(['admin'])->where('id', '[0-9]+')->name('sessions.show');
        $router->delete('/sessions/{id}', [SesionController::class, 'destroy'])->middleware(['admin'])->where('id', '[0-9]+')->name('sessions.destroy');
        
        // Settings routes
        $router->get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        $router->post('/settings', [SettingsController::class, 'update'])->name('settings.update');
        $router->get('/settings/email', [SettingsController::class, 'email'])->name('settings.email');
        $router->post('/settings/email', [SettingsController::class, 'emailUpdate'])->name('settings.email.update');
        $router->get('/settings/issues', [SettingsController::class, 'issues'])->name('settings.issues');
        $router->post('/settings/issues', [SettingsController::class, 'issuesUpdate'])->name('settings.issues.update');
        $router->get('/settings/blog', [SettingsController::class, 'blog'])->name('settings.blog');
        $router->post('/settings/blog', [SettingsController::class, 'blogUpdate'])->name('settings.blog.update');
        $router->get('/settings/security', [SettingsController::class, 'security'])->name('settings.security');
        $router->post('/settings/security', [SettingsController::class, 'securityUpdate'])->name('settings.security.update');
        $router->get('/settings/integrations', [SettingsController::class, 'integrations'])->name('settings.integrations');
        $router->post('/settings/integrations', [SettingsController::class, 'integrationsUpdate'])->name('settings.integrations.update');
        $router->get('/settings/backup', [SettingsController::class, 'backup'])->name('settings.backup');
        $router->post('/settings/backup', [SettingsController::class, 'backupUpdate'])->name('settings.backup.update');
        
        // Profile routes
        $router->get('/profile', [ProfileController::class, 'index'])->name('profile.index');
        $router->get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        $router->put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        $router->get('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.change-password');
        $router->post('/profile/change-password', [ProfileController::class, 'updatePassword'])->name('profile.update-password');
        $router->get('/profile/preferences', [ProfileController::class, 'preferences'])->name('profile.preferences');
        $router->post('/profile/preferences', [ProfileController::class, 'updatePreferences'])->name('profile.update-preferences');
        $router->get('/profile/contributions', [ProfileController::class, 'contributions'])->name('profile.contributions');
        
        // Avatar routes
        $router->post('/users/profiles/{id}/update-avatar', [ProfileController::class, 'updateAvatar'])->where('id', '[0-9]+')->name('users.profiles.update-avatar');
        
        // Test route for debugging
        $router->get('/test-avatar-route', function() {
            header('Content-Type: application/json');
            echo json_encode(['message' => 'Avatar route test successful']);
            exit;
        });
        
    // Help routes
    $router->get('/help', [HomeController::class, 'help'])->name('help.index');
    $router->get('/help/api-docs', [HomeController::class, 'apiDocs'])->name('help.api-docs');
    $router->get('/help/issue-guides', [HomeController::class, 'issueGuides'])->name('help.issue-guides');
    $router->get('/help/faq', [HomeController::class, 'faq'])->name('help.faq');
    $router->get('/help/support', [HomeController::class, 'support'])->name('help.support');
    $router->get('/help/report-bug', [HomeController::class, 'reportBug'])->name('help.report-bug');
});

// ==========================================
// BLOG PÚBLICO (SIN AUTENTICACIÓN)
// ==========================================

$router->get('/blog', [BlogController::class, 'index'])->name('blog.index');
$router->get('/blog/posts', [BlogController::class, 'index'])->name('blog.posts');
$router->get('/blog/posts/{id}', [BlogController::class, 'show'])->where('id', '[0-9]+')->name('blog.posts.show');
$router->get('/blog/search', [BlogController::class, 'search'])->name('blog.search');
$router->get('/blog/category/{slug}', [BlogController::class, 'category'])->name('blog.category');
$router->get('/blog/tag/{slug}', [BlogController::class, 'tag'])->name('blog.tag');
$router->get('/blog/author/{id}', [BlogController::class, 'author'])->where('id', '[0-9]+')->name('blog.author');
$router->get('/blog/rss', [BlogController::class, 'rss'])->name('blog.rss');
$router->get('/blog/sitemap', [BlogController::class, 'sitemap'])->name('blog.sitemap');

// ==========================================
    // RUTAS PÚBLICAS (sin autenticación)
// ==========================================

    
    // ==========================================
    // RUTAS DE GESTIÓN DE ISSUES
    // ==========================================
    
    // Issues routes (protected) - REMOVED DUPLICATE ROUTES
    // These routes are already defined in the main routes section above
    $router->post('/issues/{id}/archive', [ProjectController::class, 'archive'])->name('issues.archive');
    $router->post('/issues/{id}/restore', [ProjectController::class, 'restore'])->name('issues.restore');
    
    // ==========================================
    // RUTAS DE REPORTES Y ANALYTICS
    // ==========================================
    
    // Reportes routes (protected)
    $router->get('/reports', [ReportController::class, 'index'])->name('reports.index');
    $router->get('/reports/users', [ReportController::class, 'users'])->name('reports.users');
    $router->get('/reports/issues', [ReportController::class, 'issues'])->name('reports.issues');
    $router->get('/reports/blog', [ReportController::class, 'blog'])->name('reports.blog');
    $router->get('/reports/activity', [ReportController::class, 'activity'])->name('reports.activity');
    $router->get('/reports/export/{type}', [ReportController::class, 'export'])->name('reports.export');
    
    // Performance routes (protected)
    $router->get('/performance', [PerformanceController::class, 'index'])->name('performance.index');
    $router->get('/performance/system', [PerformanceController::class, 'system'])->name('performance.system');
    $router->get('/performance/database', [PerformanceController::class, 'database'])->name('performance.database');
    $router->get('/performance/memory', [PerformanceController::class, 'memory'])->name('performance.memory');
    $router->get('/performance/response', [PerformanceController::class, 'response'])->name('performance.response');
    
    // ==========================================
    // RUTAS DE AUDITORÍA Y LOGS
    // ==========================================
    
    // Audit routes (protected) - REMOVED DUPLICATE ROUTES
    // These routes are already defined in the main protected routes section above
    
    // ==========================================
    // RUTAS DE HERRAMIENTAS
    // ==========================================
    
    // Tools routes (protected)
    $router->get('/tools', [ToolsController::class, 'index'])->name('tools.index');
    $router->get('/tools/issues-import-export', [ToolsController::class, 'issuesImportExport'])->name('tools.issues-import-export');
    $router->get('/tools/blog-migration', [ToolsController::class, 'blogMigration'])->name('tools.blog-migration');
    $router->get('/tools/clear-cache', [ToolsController::class, 'clearCache'])->name('tools.clear-cache');
    $router->get('/tools/logs', [ToolsController::class, 'logs'])->name('tools.logs');
    $router->get('/tools/monitoring', [ToolsController::class, 'monitoring'])->name('tools.monitoring');
    $router->get('/tools/api-testing', [ToolsController::class, 'apiTesting'])->name('tools.api-testing');
    
    // Ruta para actualizar avatares de usuarios
    $router->get('/update-users-avatars', function() {
        include __DIR__ . '/../../update_users_avatars.php';
    })->name('update.users.avatars');
    
    // Ruta para ejecutar SQL de avatares
    $router->get('/execute-sql-avatars', function() {
        include __DIR__ . '/../../execute_sql_avatars.php';
    })->name('execute.sql.avatars');
    
    // Ruta para asignar avatares (columna ya existe)
    $router->get('/assign-avatars-only', function() {
        include __DIR__ . '/../../assign_avatars_only.php';
    })->name('assign.avatars.only');
    
    // Debug de sesión (solo para desarrollo)
    $router->get('/debug-session', function() {
        include __DIR__ . '/../../../debug_session.php';
    })->name('debug.session');
    
    // Test session constants
    $router->get('/test-session-constant', function() {
        include __DIR__ . '/../../../test_session_constant.php';
    })->name('test.session.constant');
    
    // Check avatars in database
    $router->get('/check-avatars-db', function() {
        include __DIR__ . '/../../../check_avatars_db.php';
    })->name('check.avatars.db');
    
    // Fix avatars paths
    $router->get('/fix-avatars-path', function() {
        include __DIR__ . '/../../../fix_avatars_path.php';
    })->name('fix.avatars.path');
    
    // Tools actions (POST)
    $router->post('/tools/clear-cache/execute', [ToolsController::class, 'executeClearCache'])->name('tools.clear-cache.execute');
    $router->post('/tools/issues/export', [ToolsController::class, 'exportIssues'])->name('tools.issues.export');
    $router->post('/tools/issues/import', [ToolsController::class, 'importIssues'])->name('tools.issues.import');
    
    // Ruta para corregir tabla de notificaciones
    $router->get('/fix-notifications', function() {
        require_once __DIR__ . '/../../fix_notifications.php';
        return '';
    });
    
    
};
