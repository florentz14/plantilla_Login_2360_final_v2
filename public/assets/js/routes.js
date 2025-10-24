/**
 * Rutas de la aplicación generadas automáticamente
 * 
 * @version 1.0.0
 * @generated 2025-09-19 17:03:56
 */

class AppRoutes {
    constructor() {
        this.routes = [
    {
        "name": "api.auth.login",
        "uri": "\/api\/v1\/auth\/login",
        "method": "POST",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiLogin",
        "parameters": []
    },
    {
        "name": "api.auth.register",
        "uri": "\/api\/v1\/auth\/register",
        "method": "POST",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiRegister",
        "parameters": []
    },
    {
        "name": "api.auth.logout",
        "uri": "\/api\/v1\/auth\/logout",
        "method": "POST",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiLogout",
        "parameters": []
    },
    {
        "name": "api.auth.refresh",
        "uri": "\/api\/v1\/auth\/refresh",
        "method": "POST",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiRefresh",
        "parameters": []
    },
    {
        "name": "api.auth.forgot-password",
        "uri": "\/api\/v1\/auth\/forgot-password",
        "method": "POST",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiForgotPassword",
        "parameters": []
    },
    {
        "name": "api.auth.reset-password",
        "uri": "\/api\/v1\/auth\/reset-password",
        "method": "POST",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiResetPassword",
        "parameters": []
    },
    {
        "name": "api.auth.verify-email",
        "uri": "\/api\/v1\/auth\/verify-email",
        "method": "POST",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiVerifyEmail",
        "parameters": []
    },
    {
        "name": "api.auth.resend-verification",
        "uri": "\/api\/v1\/auth\/resend-verification",
        "method": "POST",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiResendVerification",
        "parameters": []
    },
    {
        "name": "api.contact.store",
        "uri": "\/api\/v1\/contact",
        "method": "POST",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\ContactController@apiStore",
        "parameters": []
    },
    {
        "name": "api.contact.reply",
        "uri": "\/api\/v1\/contact\/{id}\/reply",
        "method": "POST",
        "middleware": [
            "api",
            "auth:api",
            "admin"
        ],
        "handler": "App\\Http\\Controllers\\ContactController@apiReply",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "api.files.upload",
        "uri": "\/api\/v1\/files\/upload",
        "method": "POST",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiUploadFile",
        "parameters": []
    },
    {
        "name": null,
        "uri": "\/api\/{path}",
        "method": "POST",
        "middleware": [],
        "handler": "Closure",
        "parameters": [
            "path"
        ]
    },
    {
        "name": "auth.login",
        "uri": "\/login",
        "method": "POST",
        "middleware": [
            "cors"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@login",
        "parameters": []
    },
    {
        "name": "auth.register",
        "uri": "\/register",
        "method": "POST",
        "middleware": [
            "cors"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@register",
        "parameters": []
    },
    {
        "name": "logout",
        "uri": "\/logout",
        "method": "POST",
        "middleware": [
            "cors"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@logout",
        "parameters": []
    },
    {
        "name": "auth.forgot-password",
        "uri": "\/forgot-password",
        "method": "POST",
        "middleware": [],
        "handler": "App\\Http\\Controllers\\AuthController@forgotPassword",
        "parameters": []
    },
    {
        "name": "auth.reset-password",
        "uri": "\/reset-password",
        "method": "POST",
        "middleware": [],
        "handler": "App\\Http\\Controllers\\AuthController@resetPassword",
        "parameters": []
    },
    {
        "name": "contact.store",
        "uri": "\/contact",
        "method": "POST",
        "middleware": [],
        "handler": "App\\Http\\Controllers\\ContactController@store",
        "parameters": []
    },
    {
        "name": "users.store",
        "uri": "\/users",
        "method": "POST",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@store",
        "parameters": []
    },
    {
        "name": "users.restore",
        "uri": "\/users\/{id}\/restore",
        "method": "POST",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@restore",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "users.assign-role",
        "uri": "\/users\/{id}\/assign-role",
        "method": "POST",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@assignRole",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "users.remove-role",
        "uri": "\/users\/{id}\/remove-role",
        "method": "POST",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@removeRole",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "users.assign-permission",
        "uri": "\/users\/{id}\/assign-permission",
        "method": "POST",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@assignPermission",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "users.remove-permission",
        "uri": "\/users\/{id}\/remove-permission",
        "method": "POST",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@removePermission",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "users.sync-roles",
        "uri": "\/users\/{id}\/sync-roles",
        "method": "POST",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@syncRoles",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "users.sync-permissions",
        "uri": "\/users\/{id}\/sync-permissions",
        "method": "POST",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@syncPermissions",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "roles.store",
        "uri": "\/roles",
        "method": "POST",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\RoleController@store",
        "parameters": []
    },
    {
        "name": "permisos.store",
        "uri": "\/permisos",
        "method": "POST",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\PermisoController@store",
        "parameters": []
    },
    {
        "name": "profile.change-password",
        "uri": "\/profile\/change-password",
        "method": "POST",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\ProfileController@changePassword",
        "parameters": []
    },
    {
        "name": "departamentos.store",
        "uri": "\/departamentos",
        "method": "POST",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\DepartamentoController@store",
        "parameters": []
    },
    {
        "name": "posiciones.store",
        "uri": "\/posiciones",
        "method": "POST",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\PosicionController@store",
        "parameters": []
    },
    {
        "name": "notificaciones.mark-read",
        "uri": "\/notificaciones\/{id}\/mark-read",
        "method": "POST",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\NotificacionController@markAsRead",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "api.users.me",
        "uri": "\/api\/v1\/users\/me",
        "method": "GET",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiGetCurrentUser",
        "parameters": []
    },
    {
        "name": "api.users.show",
        "uri": "\/api\/v1\/users\/{id}",
        "method": "GET",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiGetUser",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "api.home.index",
        "uri": "\/api\/v1\/home",
        "method": "GET",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiIndex",
        "parameters": []
    },
    {
        "name": "api.home.contact",
        "uri": "\/api\/v1\/home\/contact",
        "method": "GET",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiContact",
        "parameters": []
    },
    {
        "name": "api.home.services",
        "uri": "\/api\/v1\/home\/services",
        "method": "GET",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiServices",
        "parameters": []
    },
    {
        "name": "api.home.about",
        "uri": "\/api\/v1\/home\/about",
        "method": "GET",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiAbout",
        "parameters": []
    },
    {
        "name": "api.home.terms",
        "uri": "\/api\/v1\/home\/terms",
        "method": "GET",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiTerms",
        "parameters": []
    },
    {
        "name": "api.home.privacy",
        "uri": "\/api\/v1\/home\/privacy",
        "method": "GET",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiPrivacy",
        "parameters": []
    },
    {
        "name": "api.home.help",
        "uri": "\/api\/v1\/home\/help",
        "method": "GET",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiHelp",
        "parameters": []
    },
    {
        "name": "api.home.faq",
        "uri": "\/api\/v1\/home\/faq",
        "method": "GET",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiFaq",
        "parameters": []
    },
    {
        "name": "api.contact.index",
        "uri": "\/api\/v1\/contact",
        "method": "GET",
        "middleware": [
            "api",
            "auth:api",
            "admin"
        ],
        "handler": "App\\Http\\Controllers\\ContactController@apiIndex",
        "parameters": []
    },
    {
        "name": "api.contact.show",
        "uri": "\/api\/v1\/contact\/{id}",
        "method": "GET",
        "middleware": [
            "api",
            "auth:api",
            "admin"
        ],
        "handler": "App\\Http\\Controllers\\ContactController@apiShow",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "api.dashboard.index",
        "uri": "\/api\/v1\/dashboard",
        "method": "GET",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiDashboard",
        "parameters": []
    },
    {
        "name": "api.dashboard.stats",
        "uri": "\/api\/v1\/dashboard\/stats",
        "method": "GET",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiUserStats",
        "parameters": []
    },
    {
        "name": "api.dashboard.activity",
        "uri": "\/api\/v1\/dashboard\/activity",
        "method": "GET",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiRecentActivity",
        "parameters": []
    },
    {
        "name": "api.system.health",
        "uri": "\/api\/v1\/system\/health",
        "method": "GET",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiHealthCheck",
        "parameters": []
    },
    {
        "name": "api.system.info",
        "uri": "\/api\/v1\/system\/info",
        "method": "GET",
        "middleware": [
            "api",
            "auth:api",
            "admin"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiSystemInfo",
        "parameters": []
    },
    {
        "name": "api.system.version",
        "uri": "\/api\/v1\/system\/version",
        "method": "GET",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiVersion",
        "parameters": []
    },
    {
        "name": "api.notifications.index",
        "uri": "\/api\/v1\/notifications",
        "method": "GET",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiGetNotifications",
        "parameters": []
    },
    {
        "name": "api.files.index",
        "uri": "\/api\/v1\/files",
        "method": "GET",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiGetUserFiles",
        "parameters": []
    },
    {
        "name": "api.search.global",
        "uri": "\/api\/v1\/search",
        "method": "GET",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiSearch",
        "parameters": []
    },
    {
        "name": "api.search.users",
        "uri": "\/api\/v1\/search\/users",
        "method": "GET",
        "middleware": [
            "api",
            "auth:api",
            "admin"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiSearchUsers",
        "parameters": []
    },
    {
        "name": "api.v2.status",
        "uri": "\/api\/v2\/status",
        "method": "GET",
        "middleware": [
            "api"
        ],
        "handler": "Closure",
        "parameters": []
    },
    {
        "name": null,
        "uri": "\/api\/{path}",
        "method": "GET",
        "middleware": [],
        "handler": "Closure",
        "parameters": [
            "path"
        ]
    },
    {
        "name": "login",
        "uri": "\/login",
        "method": "GET",
        "middleware": [],
        "handler": "App\\Http\\Controllers\\AuthController@showLogin",
        "parameters": []
    },
    {
        "name": "register",
        "uri": "\/register",
        "method": "GET",
        "middleware": [],
        "handler": "App\\Http\\Controllers\\AuthController@showRegister",
        "parameters": []
    },
    {
        "name": "forgot-password",
        "uri": "\/forgot-password",
        "method": "GET",
        "middleware": [],
        "handler": "App\\Http\\Controllers\\AuthController@showForgotPassword",
        "parameters": []
    },
    {
        "name": "reset-password",
        "uri": "\/reset-password\/{token}",
        "method": "GET",
        "middleware": [],
        "handler": "App\\Http\\Controllers\\AuthController@showResetPassword",
        "parameters": [
            "token"
        ]
    },
    {
        "name": "home",
        "uri": "\/",
        "method": "GET",
        "middleware": [],
        "handler": "App\\Http\\Controllers\\HomeController@index",
        "parameters": []
    },
    {
        "name": "dashboard",
        "uri": "\/dashboard",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@dashboard",
        "parameters": []
    },
    {
        "name": "contact",
        "uri": "\/contact",
        "method": "GET",
        "middleware": [],
        "handler": "App\\Http\\Controllers\\HomeController@contact",
        "parameters": []
    },
    {
        "name": "services",
        "uri": "\/services",
        "method": "GET",
        "middleware": [],
        "handler": "App\\Http\\Controllers\\HomeController@services",
        "parameters": []
    },
    {
        "name": "about",
        "uri": "\/about",
        "method": "GET",
        "middleware": [],
        "handler": "App\\Http\\Controllers\\HomeController@about",
        "parameters": []
    },
    {
        "name": "terms",
        "uri": "\/static\/terms",
        "method": "GET",
        "middleware": [],
        "handler": "Closure",
        "parameters": []
    },
    {
        "name": "privacy",
        "uri": "\/static\/privacy",
        "method": "GET",
        "middleware": [],
        "handler": "Closure",
        "parameters": []
    },
    {
        "name": "help",
        "uri": "\/static\/help",
        "method": "GET",
        "middleware": [],
        "handler": "Closure",
        "parameters": []
    },
    {
        "name": "faq",
        "uri": "\/static\/faq",
        "method": "GET",
        "middleware": [],
        "handler": "Closure",
        "parameters": []
    },
    {
        "name": "users.index",
        "uri": "\/users",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@index",
        "parameters": []
    },
    {
        "name": "users.create",
        "uri": "\/users\/create",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@create",
        "parameters": []
    },
    {
        "name": "users.show",
        "uri": "\/users\/{id}",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@show",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "users.edit",
        "uri": "\/users\/{id}\/edit",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@edit",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "users.roles",
        "uri": "\/users\/{id}\/roles",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@getUserRoles",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "users.permissions",
        "uri": "\/users\/{id}\/permissions",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@getUserAllPermissions",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "users.check-role",
        "uri": "\/users\/{id}\/check-role",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@checkUserRole",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "users.check-permission",
        "uri": "\/users\/{id}\/check-permission",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@checkUserPermission",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "roles.index",
        "uri": "\/roles",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\RoleController@index",
        "parameters": []
    },
    {
        "name": "roles.create",
        "uri": "\/roles\/create",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\RoleController@create",
        "parameters": []
    },
    {
        "name": "roles.show",
        "uri": "\/roles\/{id}",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\RoleController@show",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "roles.edit",
        "uri": "\/roles\/{id}\/edit",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\RoleController@edit",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "permisos.index",
        "uri": "\/permisos",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\PermisoController@index",
        "parameters": []
    },
    {
        "name": "permisos.create",
        "uri": "\/permisos\/create",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\PermisoController@create",
        "parameters": []
    },
    {
        "name": "permisos.show",
        "uri": "\/permisos\/{id}",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\PermisoController@show",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "permisos.edit",
        "uri": "\/permisos\/{id}\/edit",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\PermisoController@edit",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "profile.show",
        "uri": "\/profile",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\ProfileController@show",
        "parameters": []
    },
    {
        "name": "profile.edit",
        "uri": "\/profile\/edit",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\ProfileController@edit",
        "parameters": []
    },
    {
        "name": "admin.dashboard",
        "uri": "\/admin\/dashboard",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\DashboardController@index",
        "parameters": []
    },
    {
        "name": "admin.stats",
        "uri": "\/admin\/stats",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\DashboardController@stats",
        "parameters": []
    },
    {
        "name": "admin.config",
        "uri": "\/admin\/config",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\ConfiguracionController@index",
        "parameters": []
    },
    {
        "name": "departamentos.index",
        "uri": "\/departamentos",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\DepartamentoController@index",
        "parameters": []
    },
    {
        "name": "departamentos.create",
        "uri": "\/departamentos\/create",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\DepartamentoController@create",
        "parameters": []
    },
    {
        "name": "departamentos.show",
        "uri": "\/departamentos\/{id}",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\DepartamentoController@show",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "departamentos.edit",
        "uri": "\/departamentos\/{id}\/edit",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\DepartamentoController@edit",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "posiciones.index",
        "uri": "\/posiciones",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\PosicionController@index",
        "parameters": []
    },
    {
        "name": "posiciones.create",
        "uri": "\/posiciones\/create",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\PosicionController@create",
        "parameters": []
    },
    {
        "name": "posiciones.show",
        "uri": "\/posiciones\/{id}",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\PosicionController@show",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "posiciones.edit",
        "uri": "\/posiciones\/{id}\/edit",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\PosicionController@edit",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "notificaciones.index",
        "uri": "\/notificaciones",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\NotificacionController@index",
        "parameters": []
    },
    {
        "name": "notificaciones.show",
        "uri": "\/notificaciones\/{id}",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\NotificacionController@show",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "auditoria.index",
        "uri": "\/auditoria",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\AuditoriaController@index",
        "parameters": []
    },
    {
        "name": "auditoria.show",
        "uri": "\/auditoria\/{id}",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\AuditoriaController@show",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "sesiones.index",
        "uri": "\/sesiones",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\SesionController@index",
        "parameters": []
    },
    {
        "name": "sesiones.show",
        "uri": "\/sesiones\/{id}",
        "method": "GET",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\SesionController@show",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "debug.session-status",
        "uri": "\/debug\/session-status",
        "method": "GET",
        "middleware": [],
        "handler": "Closure",
        "parameters": []
    },
    {
        "name": "error.403",
        "uri": "\/error\/403",
        "method": "GET",
        "middleware": [],
        "handler": "Closure",
        "parameters": []
    },
    {
        "name": "error.404",
        "uri": "\/error\/404",
        "method": "GET",
        "middleware": [],
        "handler": "Closure",
        "parameters": []
    },
    {
        "name": "error.500",
        "uri": "\/error\/500",
        "method": "GET",
        "middleware": [],
        "handler": "Closure",
        "parameters": []
    },
    {
        "name": "catch-all",
        "uri": "\/{path}",
        "method": "GET",
        "middleware": [],
        "handler": "Closure",
        "parameters": [
            "path"
        ]
    },
    {
        "name": "api.users.me",
        "uri": "\/api\/v1\/users\/me",
        "method": "HEAD",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiGetCurrentUser",
        "parameters": []
    },
    {
        "name": "api.users.show",
        "uri": "\/api\/v1\/users\/{id}",
        "method": "HEAD",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiGetUser",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "api.home.index",
        "uri": "\/api\/v1\/home",
        "method": "HEAD",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiIndex",
        "parameters": []
    },
    {
        "name": "api.home.contact",
        "uri": "\/api\/v1\/home\/contact",
        "method": "HEAD",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiContact",
        "parameters": []
    },
    {
        "name": "api.home.services",
        "uri": "\/api\/v1\/home\/services",
        "method": "HEAD",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiServices",
        "parameters": []
    },
    {
        "name": "api.home.about",
        "uri": "\/api\/v1\/home\/about",
        "method": "HEAD",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiAbout",
        "parameters": []
    },
    {
        "name": "api.home.terms",
        "uri": "\/api\/v1\/home\/terms",
        "method": "HEAD",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiTerms",
        "parameters": []
    },
    {
        "name": "api.home.privacy",
        "uri": "\/api\/v1\/home\/privacy",
        "method": "HEAD",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiPrivacy",
        "parameters": []
    },
    {
        "name": "api.home.help",
        "uri": "\/api\/v1\/home\/help",
        "method": "HEAD",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiHelp",
        "parameters": []
    },
    {
        "name": "api.home.faq",
        "uri": "\/api\/v1\/home\/faq",
        "method": "HEAD",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiFaq",
        "parameters": []
    },
    {
        "name": "api.contact.index",
        "uri": "\/api\/v1\/contact",
        "method": "HEAD",
        "middleware": [
            "api",
            "auth:api",
            "admin"
        ],
        "handler": "App\\Http\\Controllers\\ContactController@apiIndex",
        "parameters": []
    },
    {
        "name": "api.contact.show",
        "uri": "\/api\/v1\/contact\/{id}",
        "method": "HEAD",
        "middleware": [
            "api",
            "auth:api",
            "admin"
        ],
        "handler": "App\\Http\\Controllers\\ContactController@apiShow",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "api.dashboard.index",
        "uri": "\/api\/v1\/dashboard",
        "method": "HEAD",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiDashboard",
        "parameters": []
    },
    {
        "name": "api.dashboard.stats",
        "uri": "\/api\/v1\/dashboard\/stats",
        "method": "HEAD",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiUserStats",
        "parameters": []
    },
    {
        "name": "api.dashboard.activity",
        "uri": "\/api\/v1\/dashboard\/activity",
        "method": "HEAD",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiRecentActivity",
        "parameters": []
    },
    {
        "name": "api.system.health",
        "uri": "\/api\/v1\/system\/health",
        "method": "HEAD",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiHealthCheck",
        "parameters": []
    },
    {
        "name": "api.system.info",
        "uri": "\/api\/v1\/system\/info",
        "method": "HEAD",
        "middleware": [
            "api",
            "auth:api",
            "admin"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiSystemInfo",
        "parameters": []
    },
    {
        "name": "api.system.version",
        "uri": "\/api\/v1\/system\/version",
        "method": "HEAD",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiVersion",
        "parameters": []
    },
    {
        "name": "api.notifications.index",
        "uri": "\/api\/v1\/notifications",
        "method": "HEAD",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiGetNotifications",
        "parameters": []
    },
    {
        "name": "api.files.index",
        "uri": "\/api\/v1\/files",
        "method": "HEAD",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiGetUserFiles",
        "parameters": []
    },
    {
        "name": "api.search.global",
        "uri": "\/api\/v1\/search",
        "method": "HEAD",
        "middleware": [
            "api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiSearch",
        "parameters": []
    },
    {
        "name": "api.search.users",
        "uri": "\/api\/v1\/search\/users",
        "method": "HEAD",
        "middleware": [
            "api",
            "auth:api",
            "admin"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiSearchUsers",
        "parameters": []
    },
    {
        "name": "api.v2.status",
        "uri": "\/api\/v2\/status",
        "method": "HEAD",
        "middleware": [
            "api"
        ],
        "handler": "Closure",
        "parameters": []
    },
    {
        "name": null,
        "uri": "\/api\/{path}",
        "method": "HEAD",
        "middleware": [],
        "handler": "Closure",
        "parameters": [
            "path"
        ]
    },
    {
        "name": "login",
        "uri": "\/login",
        "method": "HEAD",
        "middleware": [],
        "handler": "App\\Http\\Controllers\\AuthController@showLogin",
        "parameters": []
    },
    {
        "name": "register",
        "uri": "\/register",
        "method": "HEAD",
        "middleware": [],
        "handler": "App\\Http\\Controllers\\AuthController@showRegister",
        "parameters": []
    },
    {
        "name": "forgot-password",
        "uri": "\/forgot-password",
        "method": "HEAD",
        "middleware": [],
        "handler": "App\\Http\\Controllers\\AuthController@showForgotPassword",
        "parameters": []
    },
    {
        "name": "reset-password",
        "uri": "\/reset-password\/{token}",
        "method": "HEAD",
        "middleware": [],
        "handler": "App\\Http\\Controllers\\AuthController@showResetPassword",
        "parameters": [
            "token"
        ]
    },
    {
        "name": "home",
        "uri": "\/",
        "method": "HEAD",
        "middleware": [],
        "handler": "App\\Http\\Controllers\\HomeController@index",
        "parameters": []
    },
    {
        "name": "dashboard",
        "uri": "\/dashboard",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@dashboard",
        "parameters": []
    },
    {
        "name": "contact",
        "uri": "\/contact",
        "method": "HEAD",
        "middleware": [],
        "handler": "App\\Http\\Controllers\\HomeController@contact",
        "parameters": []
    },
    {
        "name": "services",
        "uri": "\/services",
        "method": "HEAD",
        "middleware": [],
        "handler": "App\\Http\\Controllers\\HomeController@services",
        "parameters": []
    },
    {
        "name": "about",
        "uri": "\/about",
        "method": "HEAD",
        "middleware": [],
        "handler": "App\\Http\\Controllers\\HomeController@about",
        "parameters": []
    },
    {
        "name": "terms",
        "uri": "\/static\/terms",
        "method": "HEAD",
        "middleware": [],
        "handler": "Closure",
        "parameters": []
    },
    {
        "name": "privacy",
        "uri": "\/static\/privacy",
        "method": "HEAD",
        "middleware": [],
        "handler": "Closure",
        "parameters": []
    },
    {
        "name": "help",
        "uri": "\/static\/help",
        "method": "HEAD",
        "middleware": [],
        "handler": "Closure",
        "parameters": []
    },
    {
        "name": "faq",
        "uri": "\/static\/faq",
        "method": "HEAD",
        "middleware": [],
        "handler": "Closure",
        "parameters": []
    },
    {
        "name": "users.index",
        "uri": "\/users",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@index",
        "parameters": []
    },
    {
        "name": "users.create",
        "uri": "\/users\/create",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@create",
        "parameters": []
    },
    {
        "name": "users.show",
        "uri": "\/users\/{id}",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@show",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "users.edit",
        "uri": "\/users\/{id}\/edit",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@edit",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "users.roles",
        "uri": "\/users\/{id}\/roles",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@getUserRoles",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "users.permissions",
        "uri": "\/users\/{id}\/permissions",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@getUserAllPermissions",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "users.check-role",
        "uri": "\/users\/{id}\/check-role",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@checkUserRole",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "users.check-permission",
        "uri": "\/users\/{id}\/check-permission",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@checkUserPermission",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "roles.index",
        "uri": "\/roles",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\RoleController@index",
        "parameters": []
    },
    {
        "name": "roles.create",
        "uri": "\/roles\/create",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\RoleController@create",
        "parameters": []
    },
    {
        "name": "roles.show",
        "uri": "\/roles\/{id}",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\RoleController@show",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "roles.edit",
        "uri": "\/roles\/{id}\/edit",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\RoleController@edit",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "permisos.index",
        "uri": "\/permisos",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\PermisoController@index",
        "parameters": []
    },
    {
        "name": "permisos.create",
        "uri": "\/permisos\/create",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\PermisoController@create",
        "parameters": []
    },
    {
        "name": "permisos.show",
        "uri": "\/permisos\/{id}",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\PermisoController@show",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "permisos.edit",
        "uri": "\/permisos\/{id}\/edit",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\PermisoController@edit",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "profile.show",
        "uri": "\/profile",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\ProfileController@show",
        "parameters": []
    },
    {
        "name": "profile.edit",
        "uri": "\/profile\/edit",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\ProfileController@edit",
        "parameters": []
    },
    {
        "name": "admin.dashboard",
        "uri": "\/admin\/dashboard",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\DashboardController@index",
        "parameters": []
    },
    {
        "name": "admin.stats",
        "uri": "\/admin\/stats",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\DashboardController@stats",
        "parameters": []
    },
    {
        "name": "admin.config",
        "uri": "\/admin\/config",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\ConfiguracionController@index",
        "parameters": []
    },
    {
        "name": "departamentos.index",
        "uri": "\/departamentos",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\DepartamentoController@index",
        "parameters": []
    },
    {
        "name": "departamentos.create",
        "uri": "\/departamentos\/create",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\DepartamentoController@create",
        "parameters": []
    },
    {
        "name": "departamentos.show",
        "uri": "\/departamentos\/{id}",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\DepartamentoController@show",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "departamentos.edit",
        "uri": "\/departamentos\/{id}\/edit",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\DepartamentoController@edit",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "posiciones.index",
        "uri": "\/posiciones",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\PosicionController@index",
        "parameters": []
    },
    {
        "name": "posiciones.create",
        "uri": "\/posiciones\/create",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\PosicionController@create",
        "parameters": []
    },
    {
        "name": "posiciones.show",
        "uri": "\/posiciones\/{id}",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\PosicionController@show",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "posiciones.edit",
        "uri": "\/posiciones\/{id}\/edit",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\PosicionController@edit",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "notificaciones.index",
        "uri": "\/notificaciones",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\NotificacionController@index",
        "parameters": []
    },
    {
        "name": "notificaciones.show",
        "uri": "\/notificaciones\/{id}",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\NotificacionController@show",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "auditoria.index",
        "uri": "\/auditoria",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\AuditoriaController@index",
        "parameters": []
    },
    {
        "name": "auditoria.show",
        "uri": "\/auditoria\/{id}",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\AuditoriaController@show",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "sesiones.index",
        "uri": "\/sesiones",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\SesionController@index",
        "parameters": []
    },
    {
        "name": "sesiones.show",
        "uri": "\/sesiones\/{id}",
        "method": "HEAD",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\SesionController@show",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "debug.session-status",
        "uri": "\/debug\/session-status",
        "method": "HEAD",
        "middleware": [],
        "handler": "Closure",
        "parameters": []
    },
    {
        "name": "error.403",
        "uri": "\/error\/403",
        "method": "HEAD",
        "middleware": [],
        "handler": "Closure",
        "parameters": []
    },
    {
        "name": "error.404",
        "uri": "\/error\/404",
        "method": "HEAD",
        "middleware": [],
        "handler": "Closure",
        "parameters": []
    },
    {
        "name": "error.500",
        "uri": "\/error\/500",
        "method": "HEAD",
        "middleware": [],
        "handler": "Closure",
        "parameters": []
    },
    {
        "name": "catch-all",
        "uri": "\/{path}",
        "method": "HEAD",
        "middleware": [],
        "handler": "Closure",
        "parameters": [
            "path"
        ]
    },
    {
        "name": "api.users.update-me",
        "uri": "\/api\/v1\/users\/me",
        "method": "PUT",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiUpdateCurrentUser",
        "parameters": []
    },
    {
        "name": "api.users.change-password",
        "uri": "\/api\/v1\/users\/me\/password",
        "method": "PUT",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiChangePassword",
        "parameters": []
    },
    {
        "name": "api.users.update",
        "uri": "\/api\/v1\/users\/{id}",
        "method": "PUT",
        "middleware": [
            "api",
            "auth:api",
            "admin"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiUpdateUser",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "api.contact.mark-read",
        "uri": "\/api\/v1\/contact\/{id}\/read",
        "method": "PUT",
        "middleware": [
            "api",
            "auth:api",
            "admin"
        ],
        "handler": "App\\Http\\Controllers\\ContactController@apiMarkAsRead",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "api.notifications.mark-read",
        "uri": "\/api\/v1\/notifications\/{id}\/read",
        "method": "PUT",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiMarkNotificationAsRead",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "api.notifications.mark-all-read",
        "uri": "\/api\/v1\/notifications\/read-all",
        "method": "PUT",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiMarkAllNotificationsAsRead",
        "parameters": []
    },
    {
        "name": null,
        "uri": "\/api\/{path}",
        "method": "PUT",
        "middleware": [],
        "handler": "Closure",
        "parameters": [
            "path"
        ]
    },
    {
        "name": "users.update",
        "uri": "\/users\/{id}",
        "method": "PUT",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@update",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "roles.update",
        "uri": "\/roles\/{id}",
        "method": "PUT",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\RoleController@update",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "permisos.update",
        "uri": "\/permisos\/{id}",
        "method": "PUT",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\PermisoController@update",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "profile.update",
        "uri": "\/profile",
        "method": "PUT",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\ProfileController@update",
        "parameters": []
    },
    {
        "name": "admin.config.update",
        "uri": "\/admin\/config",
        "method": "PUT",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\ConfiguracionController@update",
        "parameters": []
    },
    {
        "name": "departamentos.update",
        "uri": "\/departamentos\/{id}",
        "method": "PUT",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\DepartamentoController@update",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "posiciones.update",
        "uri": "\/posiciones\/{id}",
        "method": "PUT",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\PosicionController@update",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "api.users.delete-me",
        "uri": "\/api\/v1\/users\/me",
        "method": "DELETE",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiDeleteAccount",
        "parameters": []
    },
    {
        "name": "api.users.delete",
        "uri": "\/api\/v1\/users\/{id}",
        "method": "DELETE",
        "middleware": [
            "api",
            "auth:api",
            "admin"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiDeleteUser",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "api.contact.destroy",
        "uri": "\/api\/v1\/contact\/{id}",
        "method": "DELETE",
        "middleware": [
            "api",
            "auth:api",
            "admin"
        ],
        "handler": "App\\Http\\Controllers\\ContactController@apiDestroy",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "api.notifications.delete",
        "uri": "\/api\/v1\/notifications\/{id}",
        "method": "DELETE",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\AuthController@apiDeleteNotification",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "api.files.delete",
        "uri": "\/api\/v1\/files\/{id}",
        "method": "DELETE",
        "middleware": [
            "api",
            "auth:api"
        ],
        "handler": "App\\Http\\Controllers\\HomeController@apiDeleteFile",
        "parameters": [
            "id"
        ]
    },
    {
        "name": null,
        "uri": "\/api\/{path}",
        "method": "DELETE",
        "middleware": [],
        "handler": "Closure",
        "parameters": [
            "path"
        ]
    },
    {
        "name": "users.destroy",
        "uri": "\/users\/{id}",
        "method": "DELETE",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\UserController@destroy",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "roles.destroy",
        "uri": "\/roles\/{id}",
        "method": "DELETE",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\RoleController@destroy",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "permisos.destroy",
        "uri": "\/permisos\/{id}",
        "method": "DELETE",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\PermisoController@destroy",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "departamentos.destroy",
        "uri": "\/departamentos\/{id}",
        "method": "DELETE",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\DepartamentoController@destroy",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "posiciones.destroy",
        "uri": "\/posiciones\/{id}",
        "method": "DELETE",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\PosicionController@destroy",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "notificaciones.destroy",
        "uri": "\/notificaciones\/{id}",
        "method": "DELETE",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\NotificacionController@destroy",
        "parameters": [
            "id"
        ]
    },
    {
        "name": "sesiones.destroy",
        "uri": "\/sesiones\/{id}",
        "method": "DELETE",
        "middleware": [
            "auth"
        ],
        "handler": "App\\Http\\Controllers\\SesionController@destroy",
        "parameters": [
            "id"
        ]
    },
    {
        "name": null,
        "uri": "\/api\/{path}",
        "method": "PATCH",
        "middleware": [],
        "handler": "Closure",
        "parameters": [
            "path"
        ]
    },
    {
        "name": null,
        "uri": "\/api\/{path}",
        "method": "OPTIONS",
        "middleware": [],
        "handler": "Closure",
        "parameters": [
            "path"
        ]
    }
];
        this.baseUrl = '';
        this.csrfToken = this.getCsrfToken();
    }

    /**
     * Obtiene el token CSRF del meta tag
     */
    getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    /**
     * Busca una ruta por nombre
     */
    route(name, parameters = {}) {
        const route = this.routes.find(r => r.name === name);
        if (!route) {
            throw new Error('Route [' + name + '] not found');
        }

        let uri = route.uri;
        
        // Reemplazar parámetros en la URI
        Object.keys(parameters).forEach(key => {
            uri = uri.replace('{' + key + '}', parameters[key]);
        });

        return this.baseUrl + '/' + uri.replace(/^\/+/, '');
    }

    /**
     * Realiza una petición AJAX a una ruta
     */
    async request(name, parameters = {}, options = {}) {
        const url = this.route(name, parameters);
        const method = this.getMethod(name);
        
        const defaultOptions = {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': this.csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            }
        };

        // Si es GET, agregar parámetros a la URL
        if (method === 'GET' && options.data) {
            const urlParams = new URLSearchParams(options.data);
            const separator = url.includes('?') ? '&' : '?';
            const finalUrl = url + separator + urlParams.toString();
            delete options.data;
        }

        const finalOptions = { ...defaultOptions, ...options };
        
        try {
            const response = await fetch(url, finalOptions);
            
            if (!response.ok) {
                throw new Error('HTTP error! status: ' + response.status);
            }
            
            const contentType = response.headers.get('content-type');
            if (contentType && contentType.includes('application/json')) {
                return await response.json();
            }
            
            return await response.text();
        } catch (error) {
            console.error('Request failed:', error);
            throw error;
        }
    }

    /**
     * Obtiene el método HTTP de una ruta
     */
    getMethod(name) {
        const route = this.routes.find(r => r.name === name);
        return route ? route.method : 'GET';
    }

    /**
     * Realiza una petición GET
     */
    async get(name, parameters = {}, options = {}) {
        return this.request(name, parameters, { ...options, method: 'GET' });
    }

    /**
     * Realiza una petición POST
     */
    async post(name, parameters = {}, data = {}, options = {}) {
        return this.request(name, parameters, {
            ...options,
            method: 'POST',
            body: JSON.stringify(data)
        });
    }

    /**
     * Realiza una petición PUT
     */
    async put(name, parameters = {}, data = {}, options = {}) {
        return this.request(name, parameters, {
            ...options,
            method: 'PUT',
            body: JSON.stringify(data)
        });
    }

    /**
     * Realiza una petición PATCH
     */
    async patch(name, parameters = {}, data = {}, options = {}) {
        return this.request(name, parameters, {
            ...options,
            method: 'PATCH',
            body: JSON.stringify(data)
        });
    }

    /**
     * Realiza una petición DELETE
     */
    async delete(name, parameters = {}, options = {}) {
        return this.request(name, parameters, { ...options, method: 'DELETE' });
    }

    /**
     * Obtiene todas las rutas
     */
    all() {
        return this.routes;
    }

    /**
     * Filtra rutas por método HTTP
     */
    where(method) {
        return this.routes.filter(route => route.method === method.toUpperCase());
    }

    /**
     * Filtra rutas por middleware
     */
    middleware(middleware) {
        return this.routes.filter(route => 
            route.middleware.includes(middleware)
        );
    }

    /**
     * Verifica si una ruta existe
     */
    has(name) {
        return this.routes.some(route => route.name === name);
    }

    /**
     * Obtiene información de una ruta específica
     */
    info(name) {
        return this.routes.find(route => route.name === name);
    }
}

// Crear instancia global
window.AppRoutes = new AppRoutes();

// Alias para uso más simple
window.route = (name, parameters = {}) => window.AppRoutes.route(name, parameters);
window.request = (name, parameters = {}, options = {}) => window.AppRoutes.request(name, parameters, options);

// Exportar para módulos ES6
if (typeof module !== 'undefined' && module.exports) {
    module.exports = AppRoutes;
}
