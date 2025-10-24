-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Sep 14, 2025 at 02:29 AM
-- Server version: 8.0.40
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

START TRANSACTION;

SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */
;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */
;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */
;
/*!40101 SET NAMES utf8mb4 */
;

--
-- Database: `ejercicios_clase20250826`
--
CREATE DATABASE IF NOT EXISTS `ejercicios_clase20250826` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `ejercicios_clase20250826`;

-- --------------------------------------------------------

--
-- Table structure for table `auditoria`
--

DROP TABLE IF EXISTS `auditoria`;

CREATE TABLE `auditoria` (
    `id` bigint UNSIGNED NOT NULL,
    `usuario_id` bigint UNSIGNED DEFAULT NULL,
    `accion` varchar(50) NOT NULL,
    `tabla_afectada` varchar(50) DEFAULT NULL,
    `registro_id` bigint UNSIGNED DEFAULT NULL,
    `valores_anteriores` json DEFAULT NULL,
    `valores_nuevos` json DEFAULT NULL,
    `ip_address` varchar(45) DEFAULT NULL,
    `user_agent` text,
    `fecha_accion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `configuracion_usuario`
--

DROP TABLE IF EXISTS `configuracion_usuario`;

CREATE TABLE `configuracion_usuario` (
    `id` bigint UNSIGNED NOT NULL,
    `usuario_id` bigint UNSIGNED NOT NULL,
    `notificaciones_email` tinyint(1) NOT NULL DEFAULT '1',
    `notificaciones_push` tinyint(1) NOT NULL DEFAULT '1',
    `notificaciones_sms` tinyint(1) NOT NULL DEFAULT '0',
    `autenticacion_dos_factores` tinyint(1) NOT NULL DEFAULT '0',
    `secret_2fa` varchar(32) DEFAULT NULL,
    `codigos_recuperacion_2fa` json DEFAULT NULL,
    `perfil_publico` tinyint(1) NOT NULL DEFAULT '1',
    `mostrar_email` tinyint(1) NOT NULL DEFAULT '0',
    `mostrar_telefono` tinyint(1) NOT NULL DEFAULT '0',
    `tema` varchar(20) NOT NULL DEFAULT 'light',
    `formato_fecha` varchar(20) NOT NULL DEFAULT 'Y-m-d',
    `formato_hora` varchar(20) NOT NULL DEFAULT 'H:i:s',
    `creado_en` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `actualizado_en` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;

--
-- Dumping data for table `configuracion_usuario`
--

INSERT INTO
    `configuracion_usuario` (
        `id`,
        `usuario_id`,
        `notificaciones_email`,
        `notificaciones_push`,
        `notificaciones_sms`,
        `autenticacion_dos_factores`,
        `secret_2fa`,
        `codigos_recuperacion_2fa`,
        `perfil_publico`,
        `mostrar_email`,
        `mostrar_telefono`,
        `tema`,
        `formato_fecha`,
        `formato_hora`,
        `creado_en`,
        `actualizado_en`
    )
VALUES (
        1,
        1,
        1,
        1,
        0,
        0,
        NULL,
        NULL,
        1,
        0,
        0,
        'light',
        'Y-m-d',
        'H:i:s',
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08'
    ),
    (
        2,
        2,
        1,
        1,
        0,
        0,
        NULL,
        NULL,
        1,
        0,
        0,
        'light',
        'Y-m-d',
        'H:i:s',
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08'
    ),
    (
        3,
        3,
        1,
        1,
        0,
        0,
        NULL,
        NULL,
        1,
        0,
        0,
        'light',
        'Y-m-d',
        'H:i:s',
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08'
    ),
    (
        4,
        4,
        1,
        1,
        0,
        0,
        NULL,
        NULL,
        1,
        0,
        0,
        'light',
        'Y-m-d',
        'H:i:s',
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08'
    ),
    (
        5,
        5,
        1,
        1,
        0,
        0,
        NULL,
        NULL,
        1,
        0,
        0,
        'light',
        'Y-m-d',
        'H:i:s',
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08'
    ),
    (
        6,
        6,
        1,
        1,
        0,
        0,
        NULL,
        NULL,
        1,
        0,
        0,
        'light',
        'Y-m-d',
        'H:i:s',
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08'
    );

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;

CREATE TABLE `contact_messages` (
    `id` bigint UNSIGNED NOT NULL,
    `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
    `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `subject` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
    `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
    `message_type` enum(
        'inquiry',
        'support',
        'complaint',
        'feedback',
        'other'
    ) COLLATE utf8mb4_unicode_ci DEFAULT 'inquiry',
    `priority` enum(
        'low',
        'medium',
        'high',
        'urgent'
    ) COLLATE utf8mb4_unicode_ci DEFAULT 'medium',
    `status` enum(
        'new',
        'in_progress',
        'replied',
        'resolved',
        'closed',
        'spam'
    ) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
    `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `user_agent` text COLLATE utf8mb4_unicode_ci,
    `referrer` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `assigned_to` bigint UNSIGNED DEFAULT NULL,
    `reply_count` int UNSIGNED DEFAULT '0',
    `attachments_count` tinyint UNSIGNED DEFAULT '0',
    `is_read` tinyint(1) DEFAULT '0',
    `read_at` timestamp NULL DEFAULT NULL,
    `replied_at` timestamp NULL DEFAULT NULL,
    `resolved_at` timestamp NULL DEFAULT NULL,
    `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- --------------------------------------------------------

--
-- Table structure for table `contact_message_attachments`
--

DROP TABLE IF EXISTS `contact_message_attachments`;

CREATE TABLE `contact_message_attachments` (
    `id` bigint UNSIGNED NOT NULL,
    `message_id` bigint UNSIGNED NOT NULL,
    `filename` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `original_filename` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `file_size` int UNSIGNED NOT NULL,
    `mime_type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
    `file_path` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
    `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'File attachments for contact messages';

-- --------------------------------------------------------

--
-- Table structure for table `contact_message_replies`
--

DROP TABLE IF EXISTS `contact_message_replies`;

CREATE TABLE `contact_message_replies` (
    `id` bigint UNSIGNED NOT NULL,
    `message_id` bigint UNSIGNED NOT NULL,
    `replied_by` bigint UNSIGNED DEFAULT NULL,
    `reply_message` text COLLATE utf8mb4_unicode_ci NOT NULL,
    `reply_type` enum(
        'email',
        'phone',
        'internal_note'
    ) COLLATE utf8mb4_unicode_ci DEFAULT 'email',
    `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'Replies and responses to contact messages';

-- --------------------------------------------------------

--
-- Table structure for table `departamentos`
--

DROP TABLE IF EXISTS `departamentos`;

CREATE TABLE `departamentos` (
    `id` bigint UNSIGNED NOT NULL,
    `nombre` varchar(100) NOT NULL,
    `codigo` varchar(20) NOT NULL,
    `descripcion` text,
    `activo` tinyint(1) NOT NULL DEFAULT '1',
    `responsable_id` bigint UNSIGNED DEFAULT NULL,
    `fecha_creacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `fecha_actualizacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;

--
-- Dumping data for table `departamentos`
--

INSERT INTO
    `departamentos` (
        `id`,
        `nombre`,
        `codigo`,
        `descripcion`,
        `activo`,
        `responsable_id`,
        `fecha_creacion`,
        `fecha_actualizacion`
    )
VALUES (
        1,
        'Sistemas',
        'SIS',
        'Tecnologías de la Información',
        1,
        NULL,
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08'
    ),
    (
        2,
        'Recursos Humanos',
        'RRHH',
        'Gestión de personal y talento humano',
        1,
        NULL,
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08'
    ),
    (
        3,
        'Finanzas',
        'FIN',
        'Contabilidad y control financiero',
        1,
        NULL,
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08'
    ),
    (
        4,
        'Operaciones',
        'OPS',
        'Operaciones y logística',
        1,
        NULL,
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08'
    ),
    (
        5,
        'Ventas',
        'VEN',
        'Ventas y CRM',
        1,
        NULL,
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08'
    );

-- --------------------------------------------------------

--
-- Table structure for table `failed_login_attempts`
--

DROP TABLE IF EXISTS `failed_login_attempts`;

CREATE TABLE `failed_login_attempts` (
    `id` bigint UNSIGNED NOT NULL,
    `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `user_id` bigint UNSIGNED DEFAULT NULL,
    `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL,
    `attempted_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `intentos_login`
--

DROP TABLE IF EXISTS `intentos_login`;

CREATE TABLE `intentos_login` (
    `id` bigint UNSIGNED NOT NULL,
    `email` varchar(191) NOT NULL,
    `ip_address` varchar(45) NOT NULL,
    `user_agent` text,
    `exitoso` tinyint(1) NOT NULL DEFAULT '0',
    `razon_falla` enum(
        'credenciales_invalidas',
        'cuenta_bloqueada',
        'cuenta_inactiva',
        'email_no_verificado',
        '2fa_requerido',
        'limite_intentos'
    ) DEFAULT NULL,
    `codigo_2fa` varchar(6) DEFAULT NULL,
    `fecha_intento` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Stand-in structure for view `message_summary`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `message_summary`;

CREATE TABLE `message_summary` (
    `date` date,
    `total_messages` bigint,
    `new_messages` decimal(23, 0),
    `resolved_messages` decimal(23, 0),
    `support_requests` decimal(23, 0),
    `urgent_messages` decimal(23, 0)
);

-- --------------------------------------------------------

--
-- Table structure for table `nivel_permisos`
--

DROP TABLE IF EXISTS `nivel_permisos`;

CREATE TABLE `nivel_permisos` (
    `nivel` enum('1', '2', '3', '4') NOT NULL,
    `permiso_id` bigint UNSIGNED NOT NULL,
    `fecha_asignacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;

--
-- Dumping data for table `nivel_permisos`
--

INSERT INTO
    `nivel_permisos` (
        `nivel`,
        `permiso_id`,
        `fecha_asignacion`
    )
VALUES ('1', 1, '2025-09-01 20:18:08'),
    ('2', 1, '2025-09-01 20:18:08'),
    ('2', 2, '2025-09-01 20:18:08'),
    ('2', 3, '2025-09-01 20:18:08'),
    ('3', 1, '2025-09-01 20:18:08'),
    ('3', 2, '2025-09-01 20:18:08'),
    ('3', 3, '2025-09-01 20:18:08'),
    ('3', 5, '2025-09-01 20:18:08'),
    ('4', 1, '2025-09-01 20:18:08'),
    ('4', 2, '2025-09-01 20:18:08'),
    ('4', 3, '2025-09-01 20:18:08'),
    ('4', 4, '2025-09-01 20:18:08'),
    ('4', 5, '2025-09-01 20:18:08'),
    ('4', 6, '2025-09-01 20:18:08'),
    ('4', 7, '2025-09-01 20:18:08'),
    ('4', 8, '2025-09-01 20:18:08');

-- --------------------------------------------------------

--
-- Table structure for table `notificaciones`
--

DROP TABLE IF EXISTS `notificaciones`;

CREATE TABLE `notificaciones` (
    `id` bigint UNSIGNED NOT NULL,
    `usuario_id` bigint UNSIGNED NOT NULL,
    `tipo` varchar(50) NOT NULL,
    `titulo` varchar(200) NOT NULL,
    `mensaje` text NOT NULL,
    `canal` enum(
        'sistema',
        'email',
        'sms',
        'push'
    ) DEFAULT 'sistema',
    `prioridad` enum(
        'baja',
        'normal',
        'alta',
        'urgente'
    ) DEFAULT 'normal',
    `leida` tinyint(1) NOT NULL DEFAULT '0',
    `fecha_lectura` timestamp NULL DEFAULT NULL,
    `data` json DEFAULT NULL,
    `fecha_creacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;

CREATE TABLE `password_resets` (
    `id` bigint UNSIGNED NOT NULL,
    `user_id` bigint UNSIGNED NOT NULL,
    `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
    `expires_at` timestamp NULL DEFAULT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permisos`
--

DROP TABLE IF EXISTS `permisos`;

CREATE TABLE `permisos` (
    `id` bigint UNSIGNED NOT NULL,
    `nombre` varchar(100) NOT NULL,
    `codigo` varchar(50) NOT NULL,
    `descripcion` text,
    `modulo` varchar(50) DEFAULT NULL,
    `categoria` varchar(50) DEFAULT NULL,
    `tipo` enum(
        'crear',
        'leer',
        'actualizar',
        'eliminar',
        'ejecutar',
        'administrar'
    ) DEFAULT 'leer',
    `recurso` varchar(100) DEFAULT NULL,
    `es_sistema` tinyint(1) NOT NULL DEFAULT '0',
    `activo` tinyint(1) NOT NULL DEFAULT '1',
    `fecha_creacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;

--
-- Dumping data for table `permisos`
--

INSERT INTO
    `permisos` (
        `id`,
        `nombre`,
        `codigo`,
        `descripcion`,
        `modulo`,
        `categoria`,
        `tipo`,
        `recurso`,
        `es_sistema`,
        `activo`,
        `fecha_creacion`
    )
VALUES (
        1,
        'Ver usuarios',
        'usuario.ver',
        'Listar usuarios',
        'Usuarios',
        'Gestión Usuarios',
        'leer',
        'usuarios',
        1,
        1,
        '2025-09-01 20:18:08'
    ),
    (
        2,
        'Crear usuarios',
        'usuario.crear',
        'Alta de usuarios',
        'Usuarios',
        'Gestión Usuarios',
        'crear',
        'usuarios',
        1,
        1,
        '2025-09-01 20:18:08'
    ),
    (
        3,
        'Editar usuarios',
        'usuario.editar',
        'Modificar usuarios',
        'Usuarios',
        'Gestión Usuarios',
        'actualizar',
        'usuarios',
        1,
        1,
        '2025-09-01 20:18:08'
    ),
    (
        4,
        'Eliminar usuarios',
        'usuario.eliminar',
        'Baja de usuarios',
        'Usuarios',
        'Gestión Usuarios',
        'eliminar',
        'usuarios',
        1,
        1,
        '2025-09-01 20:18:08'
    ),
    (
        5,
        'Ver roles',
        'rol.ver',
        'Listar roles',
        'Roles',
        'Gestión Roles',
        'leer',
        'roles',
        1,
        1,
        '2025-09-01 20:18:08'
    ),
    (
        6,
        'Gestionar roles',
        'rol.gestionar',
        'CRUD de roles',
        'Roles',
        'Gestión Roles',
        'administrar',
        'roles',
        1,
        1,
        '2025-09-01 20:18:08'
    ),
    (
        7,
        'Ver permisos',
        'permiso.ver',
        'Listar permisos',
        'Permisos',
        'Gestión Permisos',
        'leer',
        'permisos',
        1,
        1,
        '2025-09-01 20:18:08'
    ),
    (
        8,
        'Gestionar permisos',
        'permiso.gestionar',
        'CRUD de permisos',
        'Permisos',
        'Gestión Permisos',
        'administrar',
        'permisos',
        1,
        1,
        '2025-09-01 20:18:08'
    );

-- --------------------------------------------------------

--
-- Table structure for table `posiciones`
--

DROP TABLE IF EXISTS `posiciones`;

CREATE TABLE `posiciones` (
    `id` bigint UNSIGNED NOT NULL,
    `departamento_id` bigint UNSIGNED NOT NULL,
    `nombre` varchar(100) NOT NULL,
    `codigo` varchar(50) NOT NULL,
    `descripcion` varchar(255) DEFAULT NULL,
    `nivel` tinyint UNSIGNED DEFAULT '1',
    `activo` tinyint(1) NOT NULL DEFAULT '1',
    `fecha_creacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `fecha_actualizacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;

--
-- Dumping data for table `posiciones`
--

INSERT INTO
    `posiciones` (
        `id`,
        `departamento_id`,
        `nombre`,
        `codigo`,
        `descripcion`,
        `nivel`,
        `activo`,
        `fecha_creacion`,
        `fecha_actualizacion`
    )
VALUES (
        1,
        1,
        'Desarrollador Backend Sr',
        'DEV-BE-SR',
        'Backend senior',
        3,
        1,
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08'
    ),
    (
        2,
        1,
        'Administrador de Sistemas',
        'SYS-ADMIN',
        'Infraestructura y seguridad',
        4,
        1,
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08'
    ),
    (
        3,
        1,
        'Analista QA',
        'QA-ANL',
        'Aseguramiento de calidad',
        2,
        1,
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08'
    ),
    (
        4,
        2,
        'Analista de RRHH',
        'RRHH-ANL',
        'Reclutamiento y nómina',
        2,
        1,
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08'
    ),
    (
        5,
        3,
        'Contador General',
        'FIN-CNT',
        'Cierres y reportes',
        4,
        1,
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08'
    ),
    (
        6,
        4,
        'Jefe de Operaciones',
        'OPS-JEFE',
        'Opera logística y procesos',
        4,
        1,
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08'
    ),
    (
        7,
        5,
        'Ejecutivo de Ventas Sr',
        'VEN-SR',
        'Grandes cuentas',
        3,
        1,
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08'
    ),
    (
        8,
        5,
        'Representante de Ventas',
        'VEN-REP',
        'Prospección y atención',
        1,
        1,
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08'
    );

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;

CREATE TABLE `roles` (
    `id` bigint UNSIGNED NOT NULL,
    `nombre` varchar(100) NOT NULL,
    `codigo` varchar(50) NOT NULL,
    `descripcion` text,
    `color` varchar(7) DEFAULT '#007bff',
    `icono` varchar(50) DEFAULT NULL,
    `nivel_jerarquico` tinyint UNSIGNED DEFAULT '1',
    `es_sistema` tinyint(1) NOT NULL DEFAULT '0',
    `activo` tinyint(1) NOT NULL DEFAULT '1',
    `fecha_creacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `fecha_actualizacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `creado_por` bigint UNSIGNED DEFAULT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO
    `roles` (
        `id`,
        `nombre`,
        `codigo`,
        `descripcion`,
        `color`,
        `icono`,
        `nivel_jerarquico`,
        `es_sistema`,
        `activo`,
        `fecha_creacion`,
        `fecha_actualizacion`,
        `creado_por`
    )
VALUES (
        1,
        'Super Administrador',
        'super_admin',
        'Acceso total',
        '#dc3545',
        'shield',
        4,
        1,
        1,
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08',
        NULL
    ),
    (
        2,
        'Administrador',
        'admin',
        'Gestión avanzada',
        '#007bff',
        'settings',
        3,
        0,
        1,
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08',
        NULL
    ),
    (
        3,
        'Avanzado',
        'avanzado',
        'Privilegios extendidos',
        '#28a745',
        'user-check',
        2,
        0,
        1,
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08',
        NULL
    ),
    (
        4,
        'Básico',
        'basico',
        'Acceso limitado',
        '#6c757d',
        'user',
        1,
        0,
        1,
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08',
        NULL
    );

-- --------------------------------------------------------

--
-- Table structure for table `rol_permisos`
--

DROP TABLE IF EXISTS `rol_permisos`;

CREATE TABLE `rol_permisos` (
    `rol_id` bigint UNSIGNED NOT NULL,
    `permiso_id` bigint UNSIGNED NOT NULL,
    `fecha_asignacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `asignado_por` bigint UNSIGNED DEFAULT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;

--
-- Dumping data for table `rol_permisos`
--

INSERT INTO
    `rol_permisos` (
        `rol_id`,
        `permiso_id`,
        `fecha_asignacion`,
        `asignado_por`
    )
VALUES (
        1,
        1,
        '2025-09-01 20:18:08',
        NULL
    ),
    (
        1,
        2,
        '2025-09-01 20:18:08',
        NULL
    ),
    (
        1,
        3,
        '2025-09-01 20:18:08',
        NULL
    ),
    (
        1,
        4,
        '2025-09-01 20:18:08',
        NULL
    ),
    (
        1,
        5,
        '2025-09-01 20:18:08',
        NULL
    ),
    (
        1,
        6,
        '2025-09-01 20:18:08',
        NULL
    ),
    (
        1,
        7,
        '2025-09-01 20:18:08',
        NULL
    ),
    (
        1,
        8,
        '2025-09-01 20:18:08',
        NULL
    ),
    (
        2,
        1,
        '2025-09-01 20:18:08',
        NULL
    ),
    (
        2,
        2,
        '2025-09-01 20:18:08',
        NULL
    ),
    (
        2,
        3,
        '2025-09-01 20:18:08',
        NULL
    ),
    (
        2,
        4,
        '2025-09-01 20:18:08',
        NULL
    ),
    (
        2,
        5,
        '2025-09-01 20:18:08',
        NULL
    ),
    (
        2,
        6,
        '2025-09-01 20:18:08',
        NULL
    ),
    (
        2,
        7,
        '2025-09-01 20:18:08',
        NULL
    ),
    (
        3,
        1,
        '2025-09-01 20:18:08',
        NULL
    ),
    (
        3,
        2,
        '2025-09-01 20:18:08',
        NULL
    ),
    (
        3,
        3,
        '2025-09-01 20:18:08',
        NULL
    ),
    (
        4,
        1,
        '2025-09-01 20:18:08',
        NULL
    );

-- --------------------------------------------------------

--
-- Table structure for table `sesiones`
--

DROP TABLE IF EXISTS `sesiones`;

CREATE TABLE `sesiones` (
    `id` varchar(128) NOT NULL,
    `usuario_id` bigint UNSIGNED NOT NULL,
    `ip_address` varchar(45) NOT NULL,
    `user_agent` text,
    `dispositivo` varchar(100) DEFAULT NULL,
    `navegador` varchar(50) DEFAULT NULL,
    `plataforma` varchar(50) DEFAULT NULL,
    `pais` varchar(100) DEFAULT NULL,
    `ciudad` varchar(100) DEFAULT NULL,
    `es_movil` tinyint(1) DEFAULT '0',
    `es_escritorio` tinyint(1) DEFAULT '0',
    `es_tablet` tinyint(1) DEFAULT '0',
    `payload` longtext,
    `ultimo_acceso` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `fecha_inicio` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `fecha_expiracion` timestamp NULL DEFAULT NULL,
    `activa` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tokens_recuperacion`
--

DROP TABLE IF EXISTS `tokens_recuperacion`;

CREATE TABLE `tokens_recuperacion` (
    `id` bigint UNSIGNED NOT NULL,
    `usuario_id` bigint UNSIGNED NOT NULL,
    `email` varchar(191) NOT NULL,
    `token` varchar(64) NOT NULL,
    `tipo` enum(
        'recuperacion_password',
        'verificacion_email',
        'activacion_cuenta',
        'cambio_email'
    ) NOT NULL,
    `expira_en` timestamp NOT NULL,
    `usado_en` timestamp NULL DEFAULT NULL,
    `ip_solicitud` varchar(45) DEFAULT NULL,
    `ip_uso` varchar(45) DEFAULT NULL,
    `user_agent` text,
    `metadata` json DEFAULT NULL,
    `fecha_creacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Stand-in structure for view `unread_messages`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `unread_messages`;

CREATE TABLE `unread_messages` (
    `id` bigint unsigned,
    `name` varchar(150),
    `email` varchar(255),
    `subject` varchar(500),
    `message_type` enum(
        'inquiry',
        'support',
        'complaint',
        'feedback',
        'other'
    ),
    `priority` enum(
        'low',
        'medium',
        'high',
        'urgent'
    ),
    `created_at` timestamp,
    `ip_address` varchar(45)
);

-- --------------------------------------------------------

--
-- Table structure for table `user_login_history`
--

DROP TABLE IF EXISTS `user_login_history`;

CREATE TABLE `user_login_history` (
    `id` bigint UNSIGNED NOT NULL,
    `user_id` bigint UNSIGNED NOT NULL,
    `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `user_agent` text COLLATE utf8mb4_unicode_ci,
    `login_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
    `login_method` enum(
        'password',
        'remember_token',
        'api'
    ) COLLATE utf8mb4_unicode_ci DEFAULT 'password'
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_remember_tokens`
--

DROP TABLE IF EXISTS `user_remember_tokens`;

CREATE TABLE `user_remember_tokens` (
    `id` bigint UNSIGNED NOT NULL,
    `user_id` bigint UNSIGNED DEFAULT NULL,
    `token_hash` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
    `expires_at` timestamp NOT NULL,
    `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
    `last_used_at` timestamp NULL DEFAULT NULL,
    `is_active` tinyint(1) DEFAULT '1'
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;

CREATE TABLE `usuarios` (
    `id` bigint UNSIGNED NOT NULL,
    `nombre` varchar(100) NOT NULL,
    `apellido` varchar(100) NOT NULL,
    `email` varchar(191) NOT NULL,
    `telefono` varchar(20) DEFAULT NULL,
    `password` varchar(255) NOT NULL,
    `nivel` enum('1', '2', '3', '4') NOT NULL DEFAULT '1' COMMENT '1=Básico,2=Avanzado,3=Admin,4=SuperAdmin',
    `activo` tinyint(1) NOT NULL DEFAULT '1',
    `email_verificado` tinyint(1) NOT NULL DEFAULT '0',
    `fecha_verificacion_email` timestamp NULL DEFAULT NULL,
    `timezone` varchar(50) NOT NULL DEFAULT 'America/Mexico_City',
    `idioma` varchar(5) NOT NULL DEFAULT 'es',
    `intentos_fallidos` tinyint UNSIGNED NOT NULL DEFAULT '0',
    `bloqueado_hasta` timestamp NULL DEFAULT NULL,
    `ultimo_login` timestamp NULL DEFAULT NULL,
    `ip_ultimo_login` varchar(45) DEFAULT NULL,
    `doble_factor_activo` tinyint(1) NOT NULL DEFAULT '0',
    `secret_2fa` varchar(32) DEFAULT NULL,
    `fecha_registro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `fecha_actualizacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `eliminado_en` timestamp NULL DEFAULT NULL,
    `creado_por` bigint UNSIGNED DEFAULT NULL,
    `actualizado_por` bigint UNSIGNED DEFAULT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;

-- 1. ALTER TABLE para agregar campos personales a la tabla usuarios
-- Se agregan después de los campos básicos de identificación y antes de los campos de sistema

ALTER TABLE `usuarios`
-- Campos personales después de teléfono y antes de password
ADD COLUMN `fecha_nac` DATE NULL DEFAULT NULL COMMENT 'Fecha de nacimiento' AFTER `telefono`,
ADD COLUMN `sexo` ENUM('M', 'F', 'O') NULL DEFAULT NULL COMMENT 'M=Masculino, F=Femenino, O=Otro' AFTER `fecha_nac`,
ADD COLUMN `estado_civil` ENUM(
    'soltero',
    'casado',
    'divorciado',
    'viudo',
    'union_libre'
) NULL DEFAULT NULL COMMENT 'Estado civil del usuario' AFTER `sexo`,
ADD COLUMN `ocupacion` VARCHAR(100) NULL DEFAULT NULL COMMENT 'Ocupación o profesión' AFTER `estado_civil`,
ADD COLUMN `empresa` VARCHAR(150) NULL DEFAULT NULL COMMENT 'Empresa donde trabaja' AFTER `ocupacion`,
ADD COLUMN `telefono_alternativo` VARCHAR(20) NULL DEFAULT NULL COMMENT 'Teléfono secundario o de emergencia' AFTER `empresa`,
ADD COLUMN `avatar` VARCHAR(255) NULL DEFAULT NULL COMMENT 'URL o path del avatar del usuario' AFTER `telefono_alternativo`;

-- 2. Crear tabla de direcciones de usuarios
CREATE TABLE `usuarios_direcciones` (
    `id` bigint unsigned NOT NULL AUTO_INCREMENT,
    `usuario_id` bigint unsigned NOT NULL,
    `tipo` ENUM(
        'principal',
        'trabajo',
        'facturacion',
        'envio',
        'otro'
    ) NOT NULL DEFAULT 'principal' COMMENT 'Tipo de dirección',
    `etiqueta` VARCHAR(50) NULL DEFAULT NULL COMMENT 'Etiqueta personalizada (Casa, Oficina, etc.)',
    `calle` VARCHAR(200) NOT NULL COMMENT 'Calle y número',
    `colonia` VARCHAR(100) NULL DEFAULT NULL COMMENT 'Colonia o barrio',
    `ciudad` VARCHAR(100) NOT NULL COMMENT 'Ciudad',
    `estado` VARCHAR(100) NOT NULL COMMENT 'Estado o provincia',
    `codigo_postal` VARCHAR(10) NULL DEFAULT NULL COMMENT 'Código postal',
    `pais` VARCHAR(3) NOT NULL DEFAULT 'MEX' COMMENT 'Código ISO del país',
    `referencias` TEXT NULL DEFAULT NULL COMMENT 'Referencias adicionales para ubicar',
    `coordenadas_lat` DECIMAL(10, 8) NULL DEFAULT NULL COMMENT 'Latitud',
    `coordenadas_lng` DECIMAL(11, 8) NULL DEFAULT NULL COMMENT 'Longitud',
    `es_principal` TINYINT(1) NOT NULL DEFAULT '0' COMMENT 'Dirección principal del usuario',
    `activa` TINYINT(1) NOT NULL DEFAULT '1' COMMENT 'Dirección activa',
    `fecha_creacion` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `fecha_actualizacion` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `creado_por` bigint unsigned DEFAULT NULL,
    `actualizado_por` bigint unsigned DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `fk_direcciones_usuario` (`usuario_id`),
    KEY `idx_direcciones_tipo` (`tipo`),
    KEY `idx_direcciones_principal` (`usuario_id`, `es_principal`),
    KEY `idx_direcciones_activa` (`activa`),
    KEY `idx_direcciones_ciudad_estado` (`ciudad`, `estado`),
    KEY `idx_direcciones_codigo_postal` (`codigo_postal`),
    CONSTRAINT `fk_direcciones_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_direcciones_creado_por` FOREIGN KEY (`creado_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_direcciones_actualizado_por` FOREIGN KEY (`actualizado_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
    -- Constraint para asegurar que solo haya una dirección principal por usuario
    UNIQUE KEY `uk_usuario_direccion_principal` (`usuario_id`, `es_principal`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci COMMENT = 'Direcciones de los usuarios';

-- 3. Agregar índices para campos que podrían ser consultados frecuentemente en usuarios
ALTER TABLE `usuarios`
ADD INDEX `idx_usuarios_fecha_nac` (`fecha_nac`),
ADD INDEX `idx_usuarios_sexo` (`sexo`),
ADD INDEX `idx_usuarios_estado_civil` (`estado_civil`);

-- Verificar la estructura actualizada (opcional, para confirmación)
-- DESCRIBE usuarios;

--
-- Dumping data for table `usuarios`
--

INSERT INTO
    `usuarios` (
        `id`,
        `nombre`,
        `apellido`,
        `email`,
        `telefono`,
        `password`,
        `nivel`,
        `activo`,
        `email_verificado`,
        `fecha_verificacion_email`,
        `timezone`,
        `idioma`,
        `intentos_fallidos`,
        `bloqueado_hasta`,
        `ultimo_login`,
        `ip_ultimo_login`,
        `doble_factor_activo`,
        `secret_2fa`,
        `fecha_registro`,
        `fecha_actualizacion`,
        `eliminado_en`,
        `creado_por`,
        `actualizado_por`
    )
VALUES (
        1,
        'Admin',
        'Sistema',
        'admin@admin.com',
        NULL,
        '$2y$10$jMkYwDua.OPkzz4fSGBEou6ZKb4XF7xXVxhIC2YQuzvZpgwwaIZuu',
        '4',
        1,
        1,
        '2025-09-01 20:18:08',
        'America/Mexico_City',
        'es',
        0,
        NULL,
        '2025-09-03 00:44:14',
        '::1',
        0,
        NULL,
        '2025-09-01 20:18:08',
        '2025-09-03 00:44:14',
        NULL,
        NULL,
        NULL
    ),
    (
        2,
        'Basico',
        'Sistema',
        'basico@basico.com',
        NULL,
        '$2y$10$APo58raw5KRy5mzjLArr4u8yOWRDpCY2SUZBh28GatXUBXyTBDGUO',
        '1',
        1,
        0,
        NULL,
        'America/Mexico_City',
        'es',
        0,
        NULL,
        NULL,
        NULL,
        0,
        NULL,
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08',
        NULL,
        NULL,
        NULL
    ),
    (
        3,
        'Evelyn',
        'Lopez',
        'evelyn@empresa.com',
        '555-1001',
        '$2y$10$APo58raw5KRy5mzjLArr4u8yOWRDpCY2SUZBh28GatXUBXyTBDGUO',
        '2',
        1,
        1,
        '2025-09-01 20:18:08',
        'America/Mexico_City',
        'es',
        0,
        NULL,
        NULL,
        NULL,
        0,
        NULL,
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08',
        NULL,
        NULL,
        NULL
    ),
    (
        4,
        'Johan',
        'Perez',
        'johan@empresa.com',
        '555-1002',
        '$2y$10$APo58raw5KRy5mzjLArr4u8yOWRDpCY2SUZBh28GatXUBXyTBDGUO',
        '2',
        1,
        0,
        NULL,
        'America/Mexico_City',
        'es',
        0,
        NULL,
        NULL,
        NULL,
        0,
        NULL,
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08',
        NULL,
        NULL,
        NULL
    ),
    (
        5,
        'Luisa',
        'Martinez',
        'luisa@empresa.com',
        '555-1003',
        '$2y$10$APo58raw5KRy5mzjLArr4u8yOWRDpCY2SUZBh28GatXUBXyTBDGUO',
        '3',
        1,
        1,
        '2025-09-01 20:18:08',
        'America/Mexico_City',
        'es',
        0,
        NULL,
        NULL,
        NULL,
        0,
        NULL,
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08',
        NULL,
        NULL,
        NULL
    ),
    (
        6,
        'Keiny',
        'Santos',
        'keiny@empresa.com',
        '555-1004',
        '$2y$10$APo58raw5KRy5mzjLArr4u8yOWRDpCY2SUZBh28GatXUBXyTBDGUO',
        '1',
        1,
        0,
        NULL,
        'America/Mexico_City',
        'es',
        0,
        NULL,
        NULL,
        NULL,
        0,
        NULL,
        '2025-09-01 20:18:08',
        '2025-09-01 20:18:08',
        NULL,
        NULL,
        NULL
    );

-- --------------------------------------------------------

--
-- Table structure for table `usuario_permisos`
--

DROP TABLE IF EXISTS `usuario_permisos`;

CREATE TABLE `usuario_permisos` (
    `id` bigint UNSIGNED NOT NULL,
    `usuario_id` bigint UNSIGNED NOT NULL,
    `permiso_id` bigint UNSIGNED NOT NULL,
    `tipo_asignacion` enum('conceder', 'denegar') NOT NULL DEFAULT 'conceder',
    `fecha_asignacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `fecha_expiracion` timestamp NULL DEFAULT NULL,
    `asignado_por` bigint UNSIGNED DEFAULT NULL,
    `motivo` varchar(255) DEFAULT NULL,
    `activo` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `usuario_posiciones`
--

DROP TABLE IF EXISTS `usuario_posiciones`;

CREATE TABLE `usuario_posiciones` (
    `id` bigint UNSIGNED NOT NULL,
    `usuario_id` bigint UNSIGNED NOT NULL,
    `posicion_id` bigint UNSIGNED NOT NULL,
    `fecha_asignacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `fecha_fin` timestamp NULL DEFAULT NULL,
    `activo` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;

--
-- Dumping data for table `usuario_posiciones`
--

INSERT INTO
    `usuario_posiciones` (
        `id`,
        `usuario_id`,
        `posicion_id`,
        `fecha_asignacion`,
        `fecha_fin`,
        `activo`
    )
VALUES (
        1,
        1,
        2,
        '2025-09-01 20:18:08',
        NULL,
        1
    ),
    (
        2,
        3,
        1,
        '2025-09-01 20:18:08',
        NULL,
        1
    ),
    (
        3,
        4,
        3,
        '2025-09-01 20:18:08',
        NULL,
        1
    ),
    (
        4,
        5,
        5,
        '2025-09-01 20:18:08',
        NULL,
        1
    ),
    (
        5,
        6,
        8,
        '2025-09-01 20:18:08',
        NULL,
        1
    );

-- --------------------------------------------------------

--
-- Table structure for table `usuario_roles`
--

DROP TABLE IF EXISTS `usuario_roles`;

CREATE TABLE `usuario_roles` (
    `id` bigint UNSIGNED NOT NULL,
    `usuario_id` bigint UNSIGNED NOT NULL,
    `rol_id` bigint UNSIGNED NOT NULL,
    `fecha_asignacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `fecha_expiracion` timestamp NULL DEFAULT NULL,
    `asignado_por` bigint UNSIGNED DEFAULT NULL,
    `activo` tinyint(1) NOT NULL DEFAULT '1',
    `metadata` json DEFAULT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci;

--
-- Dumping data for table `usuario_roles`
--

INSERT INTO
    `usuario_roles` (
        `id`,
        `usuario_id`,
        `rol_id`,
        `fecha_asignacion`,
        `fecha_expiracion`,
        `asignado_por`,
        `activo`,
        `metadata`
    )
VALUES (
        1,
        1,
        1,
        '2025-09-01 20:18:08',
        NULL,
        NULL,
        1,
        NULL
    ),
    (
        2,
        2,
        4,
        '2025-09-01 20:18:08',
        NULL,
        NULL,
        1,
        NULL
    ),
    (
        3,
        3,
        3,
        '2025-09-01 20:18:08',
        NULL,
        NULL,
        1,
        NULL
    ),
    (
        4,
        4,
        2,
        '2025-09-01 20:18:08',
        NULL,
        NULL,
        1,
        NULL
    );

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_estadisticas_seguridad`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `v_estadisticas_seguridad`;

CREATE TABLE `v_estadisticas_seguridad` (
    `total_usuarios` bigint,
    `usuarios_activos` bigint,
    `emails_verificados` bigint,
    `usuarios_bloqueados` bigint,
    `total_roles` bigint,
    `total_permisos` bigint,
    `sesiones_activas` bigint
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_permisos_efectivos_usuario`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `v_permisos_efectivos_usuario`;

CREATE TABLE `v_permisos_efectivos_usuario` (
    `usuario_id` bigint unsigned,
    `email` varchar(191),
    `nivel` varchar(1),
    `permiso_id` bigint unsigned,
    `permiso_codigo` varchar(50),
    `permiso_nombre` varchar(100),
    `permiso_modulo` varchar(50),
    `permiso_categoria` varchar(50),
    `permiso_tipo` varchar(11),
    `origen_permiso` varchar(7),
    `origen_detalle` varchar(255)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_sesiones_activas`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `v_sesiones_activas`;

CREATE TABLE `v_sesiones_activas` (
    `id` varchar(128),
    `usuario_id` bigint unsigned,
    `nombre_completo` varchar(201),
    `email` varchar(191),
    `ip_address` varchar(45),
    `dispositivo` varchar(100),
    `navegador` varchar(50),
    `plataforma` varchar(50),
    `pais` varchar(100),
    `ciudad` varchar(100),
    `es_movil` tinyint(1),
    `es_escritorio` tinyint(1),
    `es_tablet` tinyint(1),
    `ultimo_acceso` timestamp,
    `fecha_inicio` timestamp,
    `fecha_expiracion` timestamp,
    `minutos_inactivo` bigint
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_usuarios_completo`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `v_usuarios_completo`;

CREATE TABLE `v_usuarios_completo` (
    `id` bigint unsigned,
    `nombre_completo` varchar(201),
    `email` varchar(191),
    `telefono` varchar(20),
    `nivel` enum('1', '2', '3', '4'),
    `nivel_nombre` varchar(13),
    `activo` tinyint(1),
    `email_verificado` tinyint(1),
    `ultimo_login` timestamp,
    `ip_ultimo_login` varchar(45),
    `intentos_fallidos` tinyint unsigned,
    `bloqueado_hasta` timestamp,
    `roles` text,
    `posiciones` text,
    `departamentos` text,
    `fecha_registro` timestamp,
    `fecha_actualizacion` timestamp
);

-- --------------------------------------------------------

--
-- Structure for view `message_summary`
--
DROP TABLE IF EXISTS `message_summary`;

DROP VIEW IF EXISTS `message_summary`;

CREATE ALGORITHM = UNDEFINED DEFINER = `root` @`localhost` SQL SECURITY DEFINER VIEW `message_summary` AS
SELECT
    cast(
        `contact_messages`.`created_at` as date
    ) AS `date`,
    count(0) AS `total_messages`,
    sum(
        (
            case
                when (
                    `contact_messages`.`status` = 'new'
                ) then 1
                else 0
            end
        )
    ) AS `new_messages`,
    sum(
        (
            case
                when (
                    `contact_messages`.`status` = 'resolved'
                ) then 1
                else 0
            end
        )
    ) AS `resolved_messages`,
    sum(
        (
            case
                when (
                    `contact_messages`.`message_type` = 'support'
                ) then 1
                else 0
            end
        )
    ) AS `support_requests`,
    sum(
        (
            case
                when (
                    `contact_messages`.`priority` = 'urgent'
                ) then 1
                else 0
            end
        )
    ) AS `urgent_messages`
FROM `contact_messages`
WHERE (
        `contact_messages`.`created_at` >= (now() - interval 30 day)
    )
GROUP BY
    cast(
        `contact_messages`.`created_at` as date
    )
ORDER BY `date` DESC;

-- --------------------------------------------------------

--
-- Structure for view `unread_messages`
--
DROP TABLE IF EXISTS `unread_messages`;

DROP VIEW IF EXISTS `unread_messages`;

CREATE ALGORITHM = UNDEFINED DEFINER = `root` @`localhost` SQL SECURITY DEFINER VIEW `unread_messages` AS
SELECT
    `contact_messages`.`id` AS `id`,
    `contact_messages`.`name` AS `name`,
    `contact_messages`.`email` AS `email`,
    `contact_messages`.`subject` AS `subject`,
    `contact_messages`.`message_type` AS `message_type`,
    `contact_messages`.`priority` AS `priority`,
    `contact_messages`.`created_at` AS `created_at`,
    `contact_messages`.`ip_address` AS `ip_address`
FROM `contact_messages`
WHERE (
        (
            `contact_messages`.`is_read` = false
        )
        AND (
            `contact_messages`.`status` not in('spam', 'closed')
        )
    )
ORDER BY `contact_messages`.`priority` DESC, `contact_messages`.`created_at` DESC;

-- --------------------------------------------------------

--
-- Structure for view `v_estadisticas_seguridad`
--
DROP TABLE IF EXISTS `v_estadisticas_seguridad`;

DROP VIEW IF EXISTS `v_estadisticas_seguridad`;

CREATE ALGORITHM = UNDEFINED DEFINER = `root` @`localhost` SQL SECURITY DEFINER VIEW `v_estadisticas_seguridad` AS
SELECT (
        select count(0)
        from `usuarios`
        where (
                `usuarios`.`eliminado_en` is null
            )
    ) AS `total_usuarios`,
    (
        select count(0)
        from `usuarios`
        where (
                (`usuarios`.`activo` = true)
                and (
                    `usuarios`.`eliminado_en` is null
                )
            )
    ) AS `usuarios_activos`,
    (
        select count(0)
        from `usuarios`
        where (
                (
                    `usuarios`.`email_verificado` = true
                )
                and (
                    `usuarios`.`eliminado_en` is null
                )
            )
    ) AS `emails_verificados`,
    (
        select count(0)
        from `usuarios`
        where (
                (
                    `usuarios`.`bloqueado_hasta` > now()
                )
                and (
                    `usuarios`.`eliminado_en` is null
                )
            )
    ) AS `usuarios_bloqueados`,
    (
        select count(0)
        from `roles`
        where (`roles`.`activo` = true)
    ) AS `total_roles`,
    (
        select count(0)
        from `permisos`
        where (`permisos`.`activo` = true)
    ) AS `total_permisos`,
    (
        select count(0)
        from `sesiones`
        where (`sesiones`.`activa` = true)
    ) AS `sesiones_activas`;

-- --------------------------------------------------------

--
-- Structure for view `v_permisos_efectivos_usuario`
--
DROP TABLE IF EXISTS `v_permisos_efectivos_usuario`;

DROP VIEW IF EXISTS `v_permisos_efectivos_usuario`;

CREATE ALGORITHM = UNDEFINED DEFINER = `root` @`localhost` SQL SECURITY DEFINER VIEW `v_permisos_efectivos_usuario` AS
SELECT DISTINCT
    `u`.`id` AS `usuario_id`,
    `u`.`email` AS `email`,
    `u`.`nivel` AS `nivel`,
    `p`.`id` AS `permiso_id`,
    `p`.`codigo` AS `permiso_codigo`,
    `p`.`nombre` AS `permiso_nombre`,
    `p`.`modulo` AS `permiso_modulo`,
    `p`.`categoria` AS `permiso_categoria`,
    `p`.`tipo` AS `permiso_tipo`,
    'rol' AS `origen_permiso`,
    `r`.`nombre` AS `origen_detalle`
FROM (
        (
            (
                (
                    `usuarios` `u`
                    join `usuario_roles` `ur` on (
                        (
                            (`ur`.`usuario_id` = `u`.`id`)
                            and (`ur`.`activo` = true)
                            and (
                                (
                                    `ur`.`fecha_expiracion` is null
                                )
                                or (
                                    `ur`.`fecha_expiracion` > now()
                                )
                            )
                        )
                    )
                )
                join `roles` `r` on (
                    (
                        (`r`.`id` = `ur`.`rol_id`)
                        and (`r`.`activo` = true)
                    )
                )
            )
            join `rol_permisos` `rp` on ((`rp`.`rol_id` = `r`.`id`))
        )
        join `permisos` `p` on (
            (
                (`p`.`id` = `rp`.`permiso_id`)
                and (`p`.`activo` = true)
            )
        )
    )
WHERE (
        (`u`.`activo` = true)
        AND (`u`.`eliminado_en` is null)
    )
union
select distinct
    `u`.`id` AS `id`,
    `u`.`email` AS `email`,
    `u`.`nivel` AS `nivel`,
    `p`.`id` AS `id`,
    `p`.`codigo` AS `codigo`,
    `p`.`nombre` AS `nombre`,
    `p`.`modulo` AS `modulo`,
    `p`.`categoria` AS `categoria`,
    `p`.`tipo` AS `tipo`,
    'nivel' AS `origen_permiso`,
    concat('Nivel ', `u`.`nivel`) AS `CONCAT('Nivel ', u.nivel)`
from (
        (
            `usuarios` `u`
            join `nivel_permisos` `np` on ((`np`.`nivel` = `u`.`nivel`))
        )
        join `permisos` `p` on (
            (
                (`p`.`id` = `np`.`permiso_id`)
                and (`p`.`activo` = true)
            )
        )
    )
where (
        (`u`.`activo` = true)
        and (`u`.`eliminado_en` is null)
    )
union
select distinct
    `u`.`id` AS `id`,
    `u`.`email` AS `email`,
    `u`.`nivel` AS `nivel`,
    `p`.`id` AS `id`,
    `p`.`codigo` AS `codigo`,
    `p`.`nombre` AS `nombre`,
    `p`.`modulo` AS `modulo`,
    `p`.`categoria` AS `categoria`,
    `p`.`tipo` AS `tipo`,
    'directo' AS `origen_permiso`,
    `up`.`motivo` AS `motivo`
from (
        (
            `usuarios` `u`
            join `usuario_permisos` `up` on (
                (
                    (`up`.`usuario_id` = `u`.`id`)
                    and (`up`.`activo` = true)
                    and (
                        `up`.`tipo_asignacion` = 'conceder'
                    )
                    and (
                        (
                            `up`.`fecha_expiracion` is null
                        )
                        or (
                            `up`.`fecha_expiracion` > now()
                        )
                    )
                )
            )
        )
        join `permisos` `p` on (
            (
                (`p`.`id` = `up`.`permiso_id`)
                and (`p`.`activo` = true)
            )
        )
    )
where (
        (`u`.`activo` = true)
        and (`u`.`eliminado_en` is null)
        and exists (
            select 1
            from `usuario_permisos` `up_deny`
            where (
                    (
                        `up_deny`.`usuario_id` = `u`.`id`
                    )
                    and (
                        `up_deny`.`permiso_id` = `p`.`id`
                    )
                    and (
                        `up_deny`.`tipo_asignacion` = 'denegar'
                    )
                    and (`up_deny`.`activo` = true)
                    and (
                        (
                            `up_deny`.`fecha_expiracion` is null
                        )
                        or (
                            `up_deny`.`fecha_expiracion` > now()
                        )
                    )
                )
        ) is false
    );

-- --------------------------------------------------------

--
-- Structure for view `v_sesiones_activas`
--
DROP TABLE IF EXISTS `v_sesiones_activas`;

DROP VIEW IF EXISTS `v_sesiones_activas`;

CREATE ALGORITHM = UNDEFINED DEFINER = `root` @`localhost` SQL SECURITY DEFINER VIEW `v_sesiones_activas` AS
SELECT
    `s`.`id` AS `id`,
    `s`.`usuario_id` AS `usuario_id`,
    (
        select concat(
                `usuarios`.`nombre`, ' ', `usuarios`.`apellido`
            )
        from `usuarios`
        where (
                `usuarios`.`id` = `s`.`usuario_id`
            )
    ) AS `nombre_completo`,
    (
        select `usuarios`.`email`
        from `usuarios`
        where (
                `usuarios`.`id` = `s`.`usuario_id`
            )
    ) AS `email`,
    `s`.`ip_address` AS `ip_address`,
    `s`.`dispositivo` AS `dispositivo`,
    `s`.`navegador` AS `navegador`,
    `s`.`plataforma` AS `plataforma`,
    `s`.`pais` AS `pais`,
    `s`.`ciudad` AS `ciudad`,
    `s`.`es_movil` AS `es_movil`,
    `s`.`es_escritorio` AS `es_escritorio`,
    `s`.`es_tablet` AS `es_tablet`,
    `s`.`ultimo_acceso` AS `ultimo_acceso`,
    `s`.`fecha_inicio` AS `fecha_inicio`,
    `s`.`fecha_expiracion` AS `fecha_expiracion`,
    timestampdiff(
        MINUTE,
        `s`.`ultimo_acceso`,
        now()
    ) AS `minutos_inactivo`
FROM `sesiones` AS `s`
WHERE (
        (`s`.`activa` = true)
        AND (
            (
                `s`.`fecha_expiracion` is null
            )
            OR (
                `s`.`fecha_expiracion` > now()
            )
        )
    );

-- --------------------------------------------------------

--
-- Structure for view `v_usuarios_completo`
--
DROP TABLE IF EXISTS `v_usuarios_completo`;

DROP VIEW IF EXISTS `v_usuarios_completo`;

CREATE ALGORITHM = UNDEFINED DEFINER = `root` @`localhost` SQL SECURITY DEFINER VIEW `v_usuarios_completo` AS
SELECT
    `u`.`id` AS `id`,
    concat(
        `u`.`nombre`,
        ' ',
        `u`.`apellido`
    ) AS `nombre_completo`,
    `u`.`email` AS `email`,
    `u`.`telefono` AS `telefono`,
    `u`.`nivel` AS `nivel`,
    (
        case `u`.`nivel`
            when '1' then 'Básico'
            when '2' then 'Avanzado'
            when '3' then 'Administrador'
            when '4' then 'Super Admin'
        end
    ) AS `nivel_nombre`,
    `u`.`activo` AS `activo`,
    `u`.`email_verificado` AS `email_verificado`,
    `u`.`ultimo_login` AS `ultimo_login`,
    `u`.`ip_ultimo_login` AS `ip_ultimo_login`,
    `u`.`intentos_fallidos` AS `intentos_fallidos`,
    `u`.`bloqueado_hasta` AS `bloqueado_hasta`,
    group_concat(
        distinct `r`.`nombre`
        order by `r`.`nivel_jerarquico` DESC separator ', '
    ) AS `roles`,
    group_concat(
        distinct `p`.`nombre`
        order by `p`.`nivel` DESC separator ', '
    ) AS `posiciones`,
    group_concat(
        distinct `d`.`nombre`
        order by `d`.`nombre` ASC separator ', '
    ) AS `departamentos`,
    `u`.`fecha_registro` AS `fecha_registro`,
    `u`.`fecha_actualizacion` AS `fecha_actualizacion`
FROM (
        (
            (
                (
                    (
                        `usuarios` `u`
                        left join `usuario_roles` `ur` on (
                            (
                                (`ur`.`usuario_id` = `u`.`id`)
                                and (`ur`.`activo` = true)
                                and (
                                    (
                                        `ur`.`fecha_expiracion` is null
                                    )
                                    or (
                                        `ur`.`fecha_expiracion` > now()
                                    )
                                )
                            )
                        )
                    )
                    left join `roles` `r` on (
                        (
                            (`r`.`id` = `ur`.`rol_id`)
                            and (`r`.`activo` = true)
                        )
                    )
                )
                left join `usuario_posiciones` `up` on (
                    (
                        (`up`.`usuario_id` = `u`.`id`)
                        and (`up`.`activo` = true)
                        and (
                            (`up`.`fecha_fin` is null)
                            or (`up`.`fecha_fin` > now())
                        )
                    )
                )
            )
            left join `posiciones` `p` on (
                (
                    (`p`.`id` = `up`.`posicion_id`)
                    and (`p`.`activo` = true)
                )
            )
        )
        left join `departamentos` `d` on (
            (
                (
                    `d`.`id` = `p`.`departamento_id`
                )
                and (`d`.`activo` = true)
            )
        )
    )
WHERE (`u`.`eliminado_en` is null)
GROUP BY
    `u`.`id`;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `auditoria`
--
ALTER TABLE `auditoria`
ADD PRIMARY KEY (`id`),
ADD KEY `idx_auditoria_usuario` (`usuario_id`),
ADD KEY `idx_auditoria_accion` (`accion`),
ADD KEY `idx_auditoria_tabla` (`tabla_afectada`),
ADD KEY `idx_auditoria_fecha` (`fecha_accion`);

--
-- Indexes for table `configuracion_usuario`
--
ALTER TABLE `configuracion_usuario`
ADD PRIMARY KEY (`id`),
ADD UNIQUE KEY `uk_config_usuario` (`usuario_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
ADD PRIMARY KEY (`id`),
ADD KEY `idx_status` (`status`),
ADD KEY `idx_email` (`email`),
ADD KEY `idx_created_at` (`created_at`),
ADD KEY `idx_status_priority` (`status`, `priority`),
ADD KEY `idx_assigned_to` (`assigned_to`),
ADD KEY `idx_message_type` (`message_type`),
ADD KEY `idx_is_read` (`is_read`),
ADD KEY `idx_status_created` (`status`, `created_at` DESC);

ALTER TABLE `contact_messages`
ADD FULLTEXT KEY `ft_search` (`subject`, `message`);

--
-- Indexes for table `contact_message_attachments`
--
ALTER TABLE `contact_message_attachments`
ADD PRIMARY KEY (`id`),
ADD KEY `idx_message_id` (`message_id`);

--
-- Indexes for table `contact_message_replies`
--
ALTER TABLE `contact_message_replies`
ADD PRIMARY KEY (`id`),
ADD KEY `idx_message_id` (`message_id`),
ADD KEY `idx_replied_by` (`replied_by`);

--
-- Indexes for table `departamentos`
--
ALTER TABLE `departamentos`
ADD PRIMARY KEY (`id`),
ADD UNIQUE KEY `uk_departamentos_codigo` (`codigo`),
ADD UNIQUE KEY `uk_departamentos_nombre` (`nombre`),
ADD KEY `idx_departamentos_activo` (`activo`),
ADD KEY `idx_departamentos_responsable` (`responsable_id`);

--
-- Indexes for table `failed_login_attempts`
--
ALTER TABLE `failed_login_attempts`
ADD PRIMARY KEY (`id`),
ADD KEY `idx_email_time` (`email`, `attempted_at`),
ADD KEY `idx_ip_time` (`ip_address`, `attempted_at`),
ADD KEY `idx_user_time` (`user_id`, `attempted_at`);

--
-- Indexes for table `intentos_login`
--
ALTER TABLE `intentos_login`
ADD PRIMARY KEY (`id`),
ADD KEY `idx_intentos_email` (`email`),
ADD KEY `idx_intentos_ip` (`ip_address`),
ADD KEY `idx_intentos_fecha` (`fecha_intento`),
ADD KEY `idx_intentos_exitoso` (`exitoso`, `fecha_intento`);

--
-- Indexes for table `nivel_permisos`
--
ALTER TABLE `nivel_permisos`
ADD PRIMARY KEY (`nivel`, `permiso_id`),
ADD KEY `idx_nivel_permisos_permiso` (`permiso_id`);

--
-- Indexes for table `notificaciones`
--
ALTER TABLE `notificaciones`
ADD PRIMARY KEY (`id`),
ADD KEY `idx_notificaciones_usuario` (`usuario_id`),
ADD KEY `idx_notificaciones_leida` (`leida`),
ADD KEY `idx_notificaciones_tipo` (`tipo`),
ADD KEY `idx_notificaciones_prioridad` (`prioridad`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
ADD PRIMARY KEY (`id`),
ADD KEY `fk_password_resets_user` (`user_id`),
ADD KEY `token` (`token`);

--
-- Indexes for table `permisos`
--
ALTER TABLE `permisos`
ADD PRIMARY KEY (`id`),
ADD UNIQUE KEY `uk_permisos_codigo` (`codigo`),
ADD KEY `idx_permisos_modulo` (`modulo`),
ADD KEY `idx_permisos_categoria` (`categoria`),
ADD KEY `idx_permisos_tipo` (`tipo`),
ADD KEY `idx_permisos_activo` (`activo`),
ADD KEY `idx_permisos_sistema` (`es_sistema`);

--
-- Indexes for table `posiciones`
--
ALTER TABLE `posiciones`
ADD PRIMARY KEY (`id`),
ADD UNIQUE KEY `uk_posiciones_codigo` (`codigo`),
ADD KEY `idx_posiciones_departamento` (`departamento_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
ADD PRIMARY KEY (`id`),
ADD UNIQUE KEY `uk_roles_codigo` (`codigo`),
ADD UNIQUE KEY `uk_roles_nombre` (`nombre`),
ADD KEY `idx_roles_activo` (`activo`),
ADD KEY `idx_roles_nivel` (`nivel_jerarquico`),
ADD KEY `idx_roles_sistema` (`es_sistema`),
ADD KEY `fk_roles_creado_por` (`creado_por`);

--
-- Indexes for table `rol_permisos`
--
ALTER TABLE `rol_permisos`
ADD PRIMARY KEY (`rol_id`, `permiso_id`),
ADD KEY `idx_rol_permisos_permiso` (`permiso_id`),
ADD KEY `idx_rol_permisos_asignado` (`asignado_por`);

--
-- Indexes for table `sesiones`
--
ALTER TABLE `sesiones`
ADD PRIMARY KEY (`id`),
ADD KEY `idx_sesiones_usuario` (`usuario_id`),
ADD KEY `idx_sesiones_activa` (`activa`, `ultimo_acceso`),
ADD KEY `idx_sesiones_ip` (`ip_address`),
ADD KEY `idx_sesiones_expiracion` (`fecha_expiracion`);

--
-- Indexes for table `tokens_recuperacion`
--
ALTER TABLE `tokens_recuperacion`
ADD PRIMARY KEY (`id`),
ADD UNIQUE KEY `uk_tokens_token` (`token`),
ADD KEY `idx_tokens_usuario` (`usuario_id`),
ADD KEY `idx_tokens_email_tipo` (`email`, `tipo`),
ADD KEY `idx_tokens_expiracion` (`expira_en`),
ADD KEY `idx_tokens_activos` (`usado_en`, `expira_en`);

--
-- Indexes for table `user_login_history`
--
ALTER TABLE `user_login_history`
ADD PRIMARY KEY (`id`),
ADD KEY `idx_user_id` (`user_id`),
ADD KEY `idx_login_at` (`login_at`);

--
-- Indexes for table `user_remember_tokens`
--
ALTER TABLE `user_remember_tokens`
ADD PRIMARY KEY (`id`),
ADD KEY `idx_user_id` (`user_id`),
ADD KEY `idx_token_hash` (`token_hash`),
ADD KEY `idx_expires` (`expires_at`),
ADD KEY `idx_active_expires` (`is_active`, `expires_at`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
ADD PRIMARY KEY (`id`),
ADD UNIQUE KEY `uk_usuarios_email` (`email`),
ADD UNIQUE KEY `uk_usuarios_telefono` (`telefono`),
ADD KEY `idx_usuarios_activo_email` (`activo`, `email`),
ADD KEY `idx_usuarios_bloqueado` (`bloqueado_hasta`),
ADD KEY `idx_usuarios_ultimo_login` (`ultimo_login`),
ADD KEY `idx_usuarios_eliminado` (`eliminado_en`),
ADD KEY `fk_usuarios_creado_por` (`creado_por`),
ADD KEY `fk_usuarios_actualizado` (`actualizado_por`),
ADD KEY `idx_auth_email_activo_eliminado` (
    `email`,
    `activo`,
    `eliminado_en`
);

--
-- Indexes for table `usuario_permisos`
--
ALTER TABLE `usuario_permisos`
ADD PRIMARY KEY (`id`),
ADD UNIQUE KEY `uk_usuario_permisos_usuario_permiso` (`usuario_id`, `permiso_id`),
ADD KEY `idx_usuario_permisos_usuario` (`usuario_id`),
ADD KEY `idx_usuario_permisos_permiso` (`permiso_id`),
ADD KEY `idx_usuario_permisos_tipo` (`tipo_asignacion`),
ADD KEY `idx_usuario_permisos_activo` (`activo`),
ADD KEY `idx_usuario_permisos_expiracion` (`fecha_expiracion`),
ADD KEY `fk_usuario_permisos_asignado` (`asignado_por`);

--
-- Indexes for table `usuario_posiciones`
--
ALTER TABLE `usuario_posiciones`
ADD PRIMARY KEY (`id`),
ADD UNIQUE KEY `uk_usuario_posicion_activa` (
    `usuario_id`,
    `posicion_id`,
    `activo`
),
ADD KEY `idx_usuario_posiciones_usuario` (`usuario_id`),
ADD KEY `idx_usuario_posiciones_posicion` (`posicion_id`),
ADD KEY `idx_up_usuario_activo` (`usuario_id`, `activo`);

--
-- Indexes for table `usuario_roles`
--
ALTER TABLE `usuario_roles`
ADD PRIMARY KEY (`id`),
ADD UNIQUE KEY `uk_usuario_roles_usuario_rol` (`usuario_id`, `rol_id`),
ADD KEY `idx_usuario_roles_usuario` (`usuario_id`),
ADD KEY `idx_usuario_roles_rol` (`rol_id`),
ADD KEY `idx_usuario_roles_activo` (`activo`),
ADD KEY `idx_usuario_roles_expiracion` (`fecha_expiracion`),
ADD KEY `fk_usuario_roles_asignado` (`asignado_por`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `auditoria`
--
ALTER TABLE `auditoria`
MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `configuracion_usuario`
--
ALTER TABLE `configuracion_usuario`
MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT = 7;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_message_attachments`
--
ALTER TABLE `contact_message_attachments`
MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_message_replies`
--
ALTER TABLE `contact_message_replies`
MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `departamentos`
--
ALTER TABLE `departamentos`
MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT = 6;

--
-- AUTO_INCREMENT for table `failed_login_attempts`
--
ALTER TABLE `failed_login_attempts`
MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `intentos_login`
--
ALTER TABLE `intentos_login`
MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notificaciones`
--
ALTER TABLE `notificaciones`
MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permisos`
--
ALTER TABLE `permisos`
MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT = 9;

--
-- AUTO_INCREMENT for table `posiciones`
--
ALTER TABLE `posiciones`
MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT = 9;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT = 5;

--
-- AUTO_INCREMENT for table `tokens_recuperacion`
--
ALTER TABLE `tokens_recuperacion`
MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_login_history`
--
ALTER TABLE `user_login_history`
MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_remember_tokens`
--
ALTER TABLE `user_remember_tokens`
MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT = 7;

--
-- AUTO_INCREMENT for table `usuario_permisos`
--
ALTER TABLE `usuario_permisos`
MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `usuario_posiciones`
--
ALTER TABLE `usuario_posiciones`
MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT = 6;

--
-- AUTO_INCREMENT for table `usuario_roles`
--
ALTER TABLE `usuario_roles`
MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT = 5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `auditoria`
--
ALTER TABLE `auditoria`
ADD CONSTRAINT `fk_auditoria_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `configuracion_usuario`
--
ALTER TABLE `configuracion_usuario`
ADD CONSTRAINT `fk_config_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contact_message_attachments`
--
ALTER TABLE `contact_message_attachments`
ADD CONSTRAINT `fk_attachments_message_id` FOREIGN KEY (`message_id`) REFERENCES `contact_messages` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `contact_message_replies`
--
ALTER TABLE `contact_message_replies`
ADD CONSTRAINT `fk_replies_message_id` FOREIGN KEY (`message_id`) REFERENCES `contact_messages` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `departamentos`
--
ALTER TABLE `departamentos`
ADD CONSTRAINT `fk_departamentos_responsable` FOREIGN KEY (`responsable_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `failed_login_attempts`
--
ALTER TABLE `failed_login_attempts`
ADD CONSTRAINT `failed_login_attempts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `nivel_permisos`
--
ALTER TABLE `nivel_permisos`
ADD CONSTRAINT `fk_nivel_permisos_permiso` FOREIGN KEY (`permiso_id`) REFERENCES `permisos` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notificaciones`
--
ALTER TABLE `notificaciones`
ADD CONSTRAINT `fk_notificaciones_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
ADD CONSTRAINT `fk_password_resets_user` FOREIGN KEY (`user_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `posiciones`
--
ALTER TABLE `posiciones`
ADD CONSTRAINT `fk_posiciones_departamento` FOREIGN KEY (`departamento_id`) REFERENCES `departamentos` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `roles`
--
ALTER TABLE `roles`
ADD CONSTRAINT `fk_roles_creado_por` FOREIGN KEY (`creado_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `rol_permisos`
--
ALTER TABLE `rol_permisos`
ADD CONSTRAINT `fk_rol_permisos_asig` FOREIGN KEY (`asignado_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
ADD CONSTRAINT `fk_rol_permisos_permiso` FOREIGN KEY (`permiso_id`) REFERENCES `permisos` (`id`) ON DELETE CASCADE,
ADD CONSTRAINT `fk_rol_permisos_rol` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sesiones`
--
ALTER TABLE `sesiones`
ADD CONSTRAINT `fk_sesiones_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tokens_recuperacion`
--
ALTER TABLE `tokens_recuperacion`
ADD CONSTRAINT `fk_tokens_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_login_history`
--
ALTER TABLE `user_login_history`
ADD CONSTRAINT `user_login_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_remember_tokens`
--
ALTER TABLE `user_remember_tokens`
ADD CONSTRAINT `user_remember_tokens_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `usuarios`
--
ALTER TABLE `usuarios`
ADD CONSTRAINT `fk_usuarios_actualizado` FOREIGN KEY (`actualizado_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
ADD CONSTRAINT `fk_usuarios_creado_por` FOREIGN KEY (`creado_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `usuario_permisos`
--
ALTER TABLE `usuario_permisos`
ADD CONSTRAINT `fk_usuario_permisos_asignado` FOREIGN KEY (`asignado_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
ADD CONSTRAINT `fk_usuario_permisos_permiso` FOREIGN KEY (`permiso_id`) REFERENCES `permisos` (`id`) ON DELETE CASCADE,
ADD CONSTRAINT `fk_usuario_permisos_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `usuario_posiciones`
--
ALTER TABLE `usuario_posiciones`
ADD CONSTRAINT `fk_usuario_posiciones_posicion` FOREIGN KEY (`posicion_id`) REFERENCES `posiciones` (`id`) ON DELETE CASCADE,
ADD CONSTRAINT `fk_usuario_posiciones_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `usuario_roles`
--
ALTER TABLE `usuario_roles`
ADD CONSTRAINT `fk_usuario_roles_asignado` FOREIGN KEY (`asignado_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
ADD CONSTRAINT `fk_usuario_roles_rol` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
ADD CONSTRAINT `fk_usuario_roles_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */
;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */
;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */
;