/* ============================================================================
   Issue Tracker – Full Database Build
   Target: MySQL 8.0+ (or MariaDB 10.6+; adjust collations if needed)
   Author: SGBD Senior DBA
   Notes:
     - All timestamps are UTC (set at session/app layer).
     - Use Argon2/Bcrypt for password_hash (never SHA-1).
     - Add application-level email/password validation & rate limiting.
============================================================================ */

-- 0) Clean build (OPTIONAL in local/dev)
-- DROP DATABASE IF EXISTS issue_tracker;

-- 1) Database
CREATE DATABASE IF NOT EXISTS issue_tracker_v2
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_0900_ai_ci;         -- On MariaDB use utf8mb4_general_ci
  
USE issue_tracker_v2;

SET time_zone = '+00:00';
SET sql_safe_updates = 0;

-- 2) Core reference: roles, users, projects, settings

-- Roles table for role-based access control
CREATE TABLE roles (
  id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name            VARCHAR(100) NOT NULL,          -- machine name, e.g. 'Manager'
  display_name    VARCHAR(100) NOT NULL,          -- human label, e.g. 'Manager'
  description     TEXT NULL,
  level           TINYINT UNSIGNED NOT NULL DEFAULT 1,   -- higher can imply broader power
  is_system_role  BOOLEAN NOT NULL DEFAULT FALSE,        -- protected/built-in role
  is_active       BOOLEAN NOT NULL DEFAULT TRUE,
  created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at      TIMESTAMP NULL DEFAULT NULL,

  CONSTRAINT uk_role_name UNIQUE (name),
  INDEX idx_roles_active (is_active),
  INDEX idx_roles_level (level)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Users table
CREATE TABLE users (
  id                          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

  -- Names
  first_name                  VARCHAR(100) NOT NULL,
  middle_name                 VARCHAR(100) NULL DEFAULT NULL,
  last_name                   VARCHAR(100) NOT NULL,
  second_last_name            VARCHAR(100) NULL DEFAULT NULL,   -- apellido materno

  -- Contact
  email                       VARCHAR(255) NOT NULL,
  email_verified_at           TIMESTAMP NULL DEFAULT NULL,
  phone                       VARCHAR(20)  NULL DEFAULT NULL,   -- landline (not unique)
  mobile_phone                VARCHAR(20)  NULL DEFAULT NULL,   -- must be unique if present

  -- Demographics
  date_of_birth               DATE NULL DEFAULT NULL,
  gender                      ENUM('male','female','other','prefer_not_to_say')
                                NOT NULL DEFAULT 'prefer_not_to_say',
  marital_status              ENUM('single','married','divorced','widowed','separated','domestic_partnership')
                                NOT NULL DEFAULT 'single',
  nationality                 VARCHAR(100) NULL DEFAULT 'REPUBLICA DOMINICANA',
  country_of_birth            VARCHAR(100) NULL DEFAULT 'REPUBLICA DOMINICANA',

  -- Emergencies
  emergency_contact_name      VARCHAR(200) NULL DEFAULT NULL,
  emergency_contact_phone     VARCHAR(20)  NULL DEFAULT NULL,
  emergency_contact_relationship
                               ENUM('spouse','parent','child','sibling','friend','other')
                               NULL DEFAULT NULL,

  -- Profile & prefs
  profile_picture_url         VARCHAR(500) NULL DEFAULT NULL,
  bio                         TEXT NULL,
  timezone                    VARCHAR(50)  NOT NULL DEFAULT 'America/Santo_Domingo',
  language_preference         VARCHAR(5)   NOT NULL DEFAULT 'es',         -- ISO 639-1
  theme_preference            ENUM('light','dark','auto') NOT NULL DEFAULT 'auto',
  notification_preferences    JSON NULL DEFAULT (JSON_OBJECT()),           -- safe empty JSON

  -- Security & auth
  password_hash               VARCHAR(255) NOT NULL,                       -- bcrypt/argon2 PHC string
  password_reset_token        VARCHAR(255) NULL DEFAULT NULL,
  password_reset_expires_at   TIMESTAMP NULL DEFAULT NULL,
  two_factor_secret           VARCHAR(255) NULL DEFAULT NULL,
  two_factor_enabled          BOOLEAN NOT NULL DEFAULT FALSE,
  login_attempts              TINYINT UNSIGNED NOT NULL DEFAULT 0,
  locked_until                TIMESTAMP NULL DEFAULT NULL,
  last_login_at               TIMESTAMP NULL DEFAULT NULL,
  last_login_ip               VARCHAR(45) NULL DEFAULT NULL,               -- IPv6 ready

  -- Status & consent
  is_active                   BOOLEAN NOT NULL DEFAULT TRUE,
  email_marketing_consent     BOOLEAN NOT NULL DEFAULT FALSE,
  terms_accepted_at           TIMESTAMP NULL DEFAULT NULL,
  privacy_policy_accepted_at  TIMESTAMP NULL DEFAULT NULL,

  -- Audit
  created_at                  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at                  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at                  TIMESTAMP NULL DEFAULT NULL,                  -- soft delete

  -- Constraints & indexes
  CONSTRAINT uq_users_email  UNIQUE (email),
  CONSTRAINT uq_users_mobile UNIQUE (mobile_phone),
  INDEX idx_users_phone (phone),
  INDEX idx_users_deleted_at (deleted_at),
  INDEX idx_users_last_login (last_login_at),
  INDEX idx_users_created_at (created_at),
  INDEX idx_users_active (is_active),
  INDEX idx_users_email_verified (email_verified_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =========================
-- ADDRESSES (1:N per user)
-- =========================
CREATE TABLE addresses (
  id                          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id                     BIGINT UNSIGNED NOT NULL,

  -- Address type & flags
  address_type                ENUM('home','work','billing','shipping','other')
                                NOT NULL DEFAULT 'home',
  is_primary                  BOOLEAN NOT NULL DEFAULT FALSE,
  is_active                   BOOLEAN NOT NULL DEFAULT TRUE,

  -- Address lines
  line_1                      VARCHAR(255) NOT NULL,
  line_2                      VARCHAR(255) NULL DEFAULT NULL,
  city                        VARCHAR(100) NULL DEFAULT NULL,
  state_province              VARCHAR(100) NULL DEFAULT NULL,
  postal_code                 VARCHAR(20)  NULL DEFAULT NULL,
  country                     VARCHAR(100) NOT NULL DEFAULT 'Dominican Republic',

  -- Optional geolocation
  latitude                    DECIMAL(10,7) NULL DEFAULT NULL,
  longitude                   DECIMAL(10,7) NULL DEFAULT NULL,

  -- Extra data
  notes                       VARCHAR(300) NULL DEFAULT NULL,
  metadata_json               JSON NULL DEFAULT (JSON_OBJECT()),

  -- Audit
  created_at                  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at                  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at                  TIMESTAMP NULL DEFAULT NULL,

  -- Relationships
  CONSTRAINT fk_addresses_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE CASCADE,

  -- Indexes for typical lookups
  INDEX idx_addresses_user            (user_id, is_active),
  INDEX idx_addresses_primary         (user_id, is_primary),
  INDEX idx_addresses_type            (address_type),
  INDEX idx_addresses_country_city    (country, city),
  INDEX idx_addresses_deleted         (deleted_at),

  -- Basic guardrails
  CHECK (latitude  IS NULL OR (latitude  BETWEEN -90.0  AND 90.0)),
  CHECK (longitude IS NULL OR (longitude BETWEEN -180.0 AND 180.0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- User Sessions table for tracking active sessions
CREATE TABLE user_sessions (
  id              VARCHAR(128) PRIMARY KEY,                  -- session ID
  user_id         BIGINT UNSIGNED NOT NULL,
  ip_address      VARCHAR(45),
  user_agent      TEXT,
  device_info     JSON,                                      -- browser, OS, device type
  location_info   JSON,                                      -- city, country, lat/lng
  is_active       BOOLEAN DEFAULT TRUE,
  last_activity   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  expires_at      TIMESTAMP NOT NULL,
  created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  
  CONSTRAINT fk_user_sessions_user FOREIGN KEY (user_id) REFERENCES users(id) 
    ON UPDATE CASCADE ON DELETE CASCADE,
    
  INDEX idx_user_sessions_user (user_id),
  INDEX idx_user_sessions_expires (expires_at),
  INDEX idx_user_sessions_activity (last_activity)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- User Activity Log table
CREATE TABLE user_activity_log (
  id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id      BIGINT UNSIGNED NOT NULL,
  action       VARCHAR(100) NOT NULL,                       -- login, logout, profile_update, etc.
  description  TEXT,
  ip_address   VARCHAR(45),
  user_agent   TEXT,
  metadata     JSON,                                         -- additional context data
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  
  CONSTRAINT fk_user_activity_user FOREIGN KEY (user_id) REFERENCES users(id) 
    ON UPDATE CASCADE ON DELETE CASCADE,
    
  INDEX idx_user_activity_user (user_id),
  INDEX idx_user_activity_action (action),
  INDEX idx_user_activity_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11) UI Navigation ACLs (renamed from 'permisos' → 'menu_permissions')
CREATE TABLE menus (
  id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name             VARCHAR(200) NOT NULL,
  path             VARCHAR(250) NOT NULL,
  parent_id        BIGINT UNSIGNED NULL,
  sort_order       INT NOT NULL DEFAULT 0,
  icon             VARCHAR(150),
  required_permission_id BIGINT UNSIGNED NULL,        -- link to system_permissions (optional)
  created_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_menus_parent FOREIGN KEY (parent_id) REFERENCES menus(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE menu_permissions (
  id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  menu_id          BIGINT UNSIGNED NOT NULL,
  role_id          BIGINT UNSIGNED NOT NULL,
  can_read         TINYINT(1) NOT NULL DEFAULT 0,
  can_insert       TINYINT(1) NOT NULL DEFAULT 0,
  can_update       TINYINT(1) NOT NULL DEFAULT 0,
  can_delete       TINYINT(1) NOT NULL DEFAULT 0,
  CONSTRAINT uq_menu_perm UNIQUE (menu_id, role_id),
  CONSTRAINT fk_menu_perm_menu FOREIGN KEY (menu_id) REFERENCES menus(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_menu_perm_role FOREIGN KEY (role_id) REFERENCES roles(id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- 12) Capability-based RBAC (permission_groups, system_permissions, role/user mappings)
CREATE TABLE permission_groups (
  id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  key_name         VARCHAR(100) NOT NULL UNIQUE,   -- 'projects','tasks','incidents','admin', etc.
  display_name     VARCHAR(150) NOT NULL,
  description      VARCHAR(500) NULL,
  created_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE permissions (
  id                   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, -- Group reference (e.g., Projects, Tasks, Admin)
  group_id             BIGINT UNSIGNED NULL, -- Unique identifier for the permission
  key_name             VARCHAR(150) NOT NULL UNIQUE,   -- Examples: 'projects.read', 'tasks.create', 'incidents.resolve'
  -- Human-friendly names
  display_name         VARCHAR(150) NOT NULL,
  description          TEXT NULL, -- RBAC attributes
  module               VARCHAR(50) NOT NULL, -- e.g., 'projects','tasks','incidents'
  action               ENUM('CREATE','READ','UPDATE','DELETE','EXECUTE','APPROVE','EXPORT','IMPORT','MANAGE','VIEW_ALL') NOT NULL,
  resource             VARCHAR(50) DEFAULT NULL,  -- optional sub-resource scoping
  guard_name           VARCHAR(50) NOT NULL DEFAULT 'web', -- if you need multiple guards (API, web, etc.)
  -- Flags & sorting
  is_system_permission BOOLEAN NOT NULL DEFAULT FALSE,
  is_active            BOOLEAN NOT NULL DEFAULT TRUE,
  sort_order           SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  -- Audit
  created_at           TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at           TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at           TIMESTAMP NULL DEFAULT NULL,
  -- Indexes
  UNIQUE KEY uk_perm_name_guard (`key_name`, `guard_name`),
  UNIQUE KEY uk_perm_module_action_resource (`module`, `action`, `resource`, `guard_name`),
  KEY idx_perm_group (`group_id`),
  KEY idx_perm_active_sort (`is_active`, `sort_order`),
  KEY idx_perm_deleted (`deleted_at`),
  KEY idx_perm_system (`is_system_permission`),
  
  CONSTRAINT fk_perm_group FOREIGN KEY (group_id) 
    REFERENCES permission_groups(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB 
  DEFAULT CHARSET=utf8mb4 
  COLLATE=utf8mb4_unicode_ci;

CREATE TABLE user_roles (
  user_id              BIGINT UNSIGNED NOT NULL,
  role_id              BIGINT UNSIGNED NOT NULL,
  assigned_by_user_id  BIGINT UNSIGNED NULL,
  assigned_at          TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  expires_at           TIMESTAMP NULL,
  is_active            BOOLEAN NOT NULL DEFAULT TRUE,
  is_primary  BOOLEAN DEFAULT FALSE,                         -- one primary role per user

  -- Composite PK enforces one row per (user, role)
  PRIMARY KEY (user_id, role_id),

  -- Foreign keys
  CONSTRAINT fk_user_roles_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_user_roles_role
    FOREIGN KEY (role_id) REFERENCES roles(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_user_roles_assigned_by
    FOREIGN KEY (assigned_by_user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL,

  -- Helpful indexes for queries & housekeeping
  INDEX idx_user_roles_user (user_id),
  INDEX idx_user_roles_role (role_id),
  INDEX idx_user_roles_active (is_active),
  INDEX idx_user_roles_expiry (expires_at),
  INDEX idx_user_roles_primary (is_primary),

  -- Optional data guard (MySQL 8.0+ enforces CHECK)
  CHECK (expires_at IS NULL OR expires_at > assigned_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE role_permissions (
  role_id          BIGINT UNSIGNED NOT NULL,
  permission_id    BIGINT UNSIGNED NOT NULL,
  granted_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  granted_by_user_id BIGINT UNSIGNED NULL,
  PRIMARY KEY (role_id, permission_id),
  CONSTRAINT fk_role_perm_role FOREIGN KEY (role_id) REFERENCES roles(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_role_perm_perm FOREIGN KEY (permission_id) REFERENCES permissions(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_role_perm_granted_by FOREIGN KEY (granted_by_user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE user_permissions (
  user_id          BIGINT UNSIGNED NOT NULL,
  permission_id    BIGINT UNSIGNED NOT NULL,
  is_allowed       TINYINT(1) NOT NULL,  -- 1 allow, 0 deny (deny > allow)
  note             VARCHAR(300) NULL,
  updated_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  updated_by_user_id BIGINT UNSIGNED NULL,
  PRIMARY KEY (user_id, permission_id),
  CONSTRAINT fk_user_perm_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_user_perm_perm FOREIGN KEY (permission_id) REFERENCES permissions(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_user_perm_updated_by FOREIGN KEY (updated_by_user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

-- Link menus to capability permission (optional)
ALTER TABLE menus
  ADD CONSTRAINT fk_menus_required_perm FOREIGN KEY (required_permission_id)
    REFERENCES permissions(id) ON UPDATE CASCADE ON DELETE SET NULL;

-- Document Types table for different identification documents
CREATE TABLE document_types (
  id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code              VARCHAR(10) NOT NULL,                    -- CED, PAS, RNC, etc.
  name              VARCHAR(100) NOT NULL,
  description       TEXT,
  country_code      VARCHAR(3),                              -- ISO 3166-1 alpha-3
  is_national_id    BOOLEAN DEFAULT TRUE,                    -- true for cedula, false for passport
  is_business_id    BOOLEAN DEFAULT FALSE,                   -- true for RNC, tax ID
  format_regex      VARCHAR(500),                            -- validation regex pattern
  format_example    VARCHAR(50),                             -- example: 001-1234567-8
  min_length        TINYINT UNSIGNED,
  max_length        TINYINT UNSIGNED,
  requires_check_digit BOOLEAN DEFAULT FALSE,
  is_active         BOOLEAN DEFAULT TRUE,
  created_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  
  CONSTRAINT uq_document_types_code_country UNIQUE (code, country_code),
  INDEX idx_document_types_country (country_code),
  INDEX idx_document_types_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- User Documents table to handle multiple documents per user
CREATE TABLE user_documents (
  id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id           BIGINT UNSIGNED NOT NULL,
  document_type_id  BIGINT UNSIGNED NOT NULL,
  document_number   VARCHAR(50) NOT NULL,                    -- raw number without formatting
  formatted_number  VARCHAR(50),                             -- formatted for display
  is_primary        BOOLEAN DEFAULT FALSE,                   -- primary identification
  issue_date        DATE,
  expiry_date       DATE,
  issuing_authority VARCHAR(200),
  issuing_country   VARCHAR(3),                              -- ISO 3166-1 alpha-3
  place_of_issue    VARCHAR(200),
  document_image_url VARCHAR(500),                           -- scanned document
  verification_status ENUM('pending', 'verified', 'rejected', 'expired') DEFAULT 'pending',
  verified_at       TIMESTAMP NULL,
  verified_by       BIGINT UNSIGNED,                         -- admin who verified
  verification_notes TEXT,
  is_active         BOOLEAN DEFAULT TRUE,
  created_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at        TIMESTAMP NULL,                          -- soft delete
  
  CONSTRAINT fk_user_documents_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_user_documents_type FOREIGN KEY (document_type_id) REFERENCES document_types(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_user_documents_verified_by FOREIGN KEY (verified_by) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  
  -- Prevent duplicate documents
  CONSTRAINT uq_user_documents_number_type UNIQUE (document_number, document_type_id),
  -- Only one primary document per user
  CONSTRAINT uq_user_documents_primary UNIQUE (user_id, is_primary),
  
  INDEX idx_user_documents_user (user_id),
  INDEX idx_user_documents_type (document_type_id),
  INDEX idx_user_documents_number (document_number),
  INDEX idx_user_documents_status (verification_status),
  INDEX idx_user_documents_expiry (expiry_date),
  INDEX idx_user_documents_primary (is_primary)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Document Verification History
CREATE TABLE document_verification_history (
  id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_document_id  BIGINT UNSIGNED NOT NULL,
  old_status        ENUM('pending', 'verified', 'rejected', 'expired'),
  new_status        ENUM('pending', 'verified', 'rejected', 'expired'),
  changed_by        BIGINT UNSIGNED,
  reason            TEXT,
  notes             TEXT,
  created_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  
  CONSTRAINT fk_doc_verification_document FOREIGN KEY (user_document_id) REFERENCES user_documents(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_doc_verification_changed_by FOREIGN KEY (changed_by) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
    
  INDEX idx_doc_verification_document (user_document_id),
  INDEX idx_doc_verification_changed_by (changed_by),
  INDEX idx_doc_verification_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Update the users table to remove national_id and add computed field
ALTER TABLE users 
DROP COLUMN national_id,
ADD COLUMN primary_document_id BIGINT UNSIGNED NULL AFTER id,
ADD CONSTRAINT fk_users_primary_document FOREIGN KEY (primary_document_id) REFERENCES user_documents(id)
  ON UPDATE CASCADE ON DELETE SET NULL;
  
-- Project table
-- DROP TABLE IF EXISTS projects;
CREATE TABLE projects (
  id                    BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  -- Identity & naming
  code                  VARCHAR(32)  NOT NULL,                      -- short unique key, e.g., "PRJ-ALPHA"
  slug                  VARCHAR(120) NOT NULL,                      -- URL-friendly, e.g., "sample-project"
  name                  VARCHAR(255) NOT NULL,                      -- display name
  description           TEXT NULL,                                   -- long description / README summary
  
  -- Ownership & audit
  owner_user_id         BIGINT UNSIGNED NOT NULL,                    -- business owner
  created_by_user_id    BIGINT UNSIGNED NULL,                        -- who created the project (may differ from owner)

  -- Lifecycle & visibility
  visibility            ENUM('private','internal','public') NOT NULL DEFAULT 'private',
  status                ENUM('active','paused','archived')  NOT NULL DEFAULT 'active',
  is_active             TINYINT(1) NOT NULL DEFAULT 1,               -- fast filter (mirrors status <> archived)

  -- Dates
  start_date            DATE NULL,
  end_date              DATE NULL,                                   -- planned end
  archived_at           DATETIME NULL,
  deleted_at            DATETIME NULL,                                -- soft delete

  -- Links & presentation (optional but useful)
  homepage_url          VARCHAR(500) NULL,
  repo_url              VARCHAR(500) NULL,
  avatar_url            VARCHAR(500) NULL,
  color_hex             CHAR(7) NULL,                                 -- "#4F46E5" style

  -- Config
  default_iteration_len_days TINYINT UNSIGNED NULL,                   -- default sprint length
  settings_json         JSON NULL,                                    -- feature toggles, workflow flags
  metadata_json         JSON NULL,                                    -- arbitrary tags (labels, domain, cost center)

  -- Timestamps
  created_at            TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at            TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  -- Constraints
  CONSTRAINT uq_projects_code UNIQUE (code),
  CONSTRAINT uq_projects_slug UNIQUE (slug),
  CONSTRAINT fk_projects_owner FOREIGN KEY (owner_user_id)      REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_projects_created_by FOREIGN KEY (created_by_user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT ck_projects_dates CHECK (end_date IS NULL OR start_date IS NULL OR end_date >= start_date),
  CONSTRAINT ck_projects_status_active CHECK ((status <> 'archived') = is_active OR status = 'archived'),

  -- Indexes for common access patterns
  INDEX idx_projects_owner        (owner_user_id, is_active, status),
  INDEX idx_projects_status       (status, is_active),
  INDEX idx_projects_created_at   (created_at),
  INDEX idx_projects_visibility   (visibility),
  INDEX idx_projects_deleted      (deleted_at),

  -- Optional FT search (MySQL InnoDB)
  FULLTEXT KEY ft_projects_search (name, description)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Notifications: one row per user-facing notification
CREATE TABLE notifications (
  id                   BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,

  -- Recipient & actor
  user_id              BIGINT UNSIGNED NOT NULL,             -- recipient
  actor_user_id        BIGINT UNSIGNED NULL,                  -- who triggered it (optional)

  -- Context & routing
  project_id           BIGINT UNSIGNED NULL,                  -- optional scoping
  target_type          ENUM('project','task','incident','test_case','comment','system') NOT NULL DEFAULT 'system',
  target_id            BIGINT UNSIGNED NULL,                  -- polymorphic FK (enforce in app/trigger)
  channel              ENUM('in_app','email','push','webhook') NOT NULL DEFAULT 'in_app',

  -- Content
  verb                 VARCHAR(40) NOT NULL,                  -- e.g., 'created','updated','assigned','commented'
  title                VARCHAR(200) NOT NULL,
  body_html            LONGTEXT NULL,                         -- safe, sanitized HTML for rich notifications
  data                 JSON NULL,                             -- extra payload (e.g., URLs, diffs, template vars)

  -- Delivery & state
  priority_level       TINYINT UNSIGNED NOT NULL DEFAULT 3,   -- 1=highest .. 5=lowest (you can map from priority_levels)
  status               ENUM('queued','sent','failed','canceled') NOT NULL DEFAULT 'queued',
  scheduled_at         DATETIME NULL,                         -- for delayed sends
  sent_at              DATETIME NULL,
  read_at              DATETIME NULL,                         -- in-app read timestamp
  dismissed_at         DATETIME NULL,                         -- user dismissed/cleared
  error_message        VARCHAR(500) NULL,                     -- last delivery error (if any)

  -- Threading/dedup
  thread_key           VARCHAR(150) NULL,                     -- e.g., 'task:123:assignment'; used for collapse/replace
  dedupe_hash          BINARY(16) NULL,                       -- optional MD5/UUID bytes to prevent exact dupes

  -- Audit
  created_at           TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at           TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at           TIMESTAMP NULL DEFAULT NULL,           -- soft delete (rare for notifications)

  -- FKs
  CONSTRAINT fk_notifications_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_notifications_actor
    FOREIGN KEY (actor_user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_notifications_project
    FOREIGN KEY (project_id) REFERENCES projects(id)
    ON UPDATE CASCADE ON DELETE SET NULL,

  -- Indexes for common access patterns
  INDEX idx_notif_user_time (user_id, created_at),
  INDEX idx_notif_user_unread (user_id, read_at, dismissed_at),
  INDEX idx_notif_status_sched (status, scheduled_at),
  INDEX idx_notif_channel_status (channel, status),
  INDEX idx_notif_project (project_id, created_at),
  INDEX idx_notif_target (target_type, target_id, created_at),
  INDEX idx_notif_thread (user_id, thread_key),
  INDEX idx_notif_dedupe (dedupe_hash),
  INDEX idx_notif_deleted (deleted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Application settings (replaces 'configuraciones')
-- Application settings (typed, scoped, with expression-free UNIQUE via generated column)
CREATE TABLE app_settings (
  id                    BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,

  -- Scoping
  namespace             VARCHAR(100)  NOT NULL DEFAULT 'core',      -- e.g., 'auth','ui','billing'
  env                   ENUM('prod','staging','dev','test') NOT NULL DEFAULT 'prod',
  tenant_id             BIGINT UNSIGNED NULL,                       -- NULL = global (no FK here; add later if needed)

  -- Identity
  setting_key           VARCHAR(150) NOT NULL,                      -- e.g., 'SLA_DAYS', 'PASSWORD.MIN_LENGTH'
  description           VARCHAR(500) NULL,

  -- Type system
  data_type             ENUM('string','boolean','integer','decimal','json','datetime') NOT NULL DEFAULT 'string',

  -- Value storage (use one depending on data_type)
  value_string          VARCHAR(1000) NULL DEFAULT NULL,
  value_boolean         BOOLEAN NULL DEFAULT NULL,
  value_integer         BIGINT NULL DEFAULT NULL,
  value_decimal         DECIMAL(20,6) NULL DEFAULT NULL,
  value_json            JSON NULL DEFAULT NULL,
  value_datetime        DATETIME NULL DEFAULT NULL,

  -- Lifecycle
  is_active             BOOLEAN NOT NULL DEFAULT TRUE,
  effective_from        DATETIME NULL DEFAULT NULL,
  effective_to          DATETIME NULL DEFAULT NULL,

  -- Audit
  created_by_user_id    BIGINT UNSIGNED NULL,
  created_at            TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at            TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at            TIMESTAMP NULL DEFAULT NULL,

  -- ===== Workaround for COALESCE in UNIQUE: generated column =====
  tenant_id_norm        BIGINT UNSIGNED AS (IFNULL(tenant_id, 0)) STORED,

  -- Uniqueness: one logical key per (namespace, env, tenant/global, key)
  UNIQUE KEY uq_app_settings_scope (namespace, env, tenant_id_norm, setting_key),

  -- Guardrails
  CHECK (effective_to IS NULL OR effective_from IS NULL OR effective_to >= effective_from),

  -- Helpful indexes
  INDEX idx_app_settings_lookup (namespace, setting_key),
  INDEX idx_app_settings_active (is_active, env),
  INDEX idx_app_settings_tenant (tenant_id),
  INDEX idx_app_settings_deleted (deleted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Optional: who changed what, when (lightweight history)
CREATE TABLE app_settings_history (
  id                   BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  app_setting_id       BIGINT UNSIGNED NOT NULL,
  changed_at           TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  changed_by_user_id   BIGINT UNSIGNED NULL,
  old_data_type        ENUM('string','boolean','integer','decimal','json','datetime') NULL,
  old_value_string     VARCHAR(1000) NULL,
  old_value_boolean    BOOLEAN NULL,
  old_value_integer    BIGINT NULL,
  old_value_decimal    DECIMAL(20,6) NULL,
  old_value_json       JSON NULL,
  old_value_datetime   DATETIME NULL,
  note                 VARCHAR(500) NULL,
  CONSTRAINT fk_app_settings_history_setting
    FOREIGN KEY (app_setting_id) REFERENCES app_settings(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  INDEX idx_app_settings_history_setting_time (app_setting_id, changed_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 3) Project-level membership (row-level scoping)
CREATE TABLE project_members (
  project_id        BIGINT UNSIGNED NOT NULL,
  user_id           BIGINT UNSIGNED NOT NULL,
  project_role      ENUM('owner','maintainer','contributor','viewer') NOT NULL DEFAULT 'viewer',
  added_at          TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  added_by_user_id  BIGINT UNSIGNED NULL,
  PRIMARY KEY (project_id, user_id),
  CONSTRAINT fk_pm_project FOREIGN KEY (project_id) REFERENCES projects(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_pm_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_pm_added_by FOREIGN KEY (added_by_user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

-- 4) Status & reference tables (normalize 'estado', 'prioridad', 'reproducibilidad')
CREATE TABLE case_statuses (
  id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name             VARCHAR(100) NOT NULL UNIQUE,   -- Failed, Not Executed, Passed
  is_active        TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE incident_statuses (
  id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name             VARCHAR(100) NOT NULL UNIQUE,   -- Assigned, Failed, Passed, Resolved
  is_active        TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE task_statuses (
  id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  key_name         VARCHAR(50) NOT NULL UNIQUE,  -- todo, in_progress, blocked, done
  display_name     VARCHAR(100) NOT NULL,
  is_closed        TINYINT(1) NOT NULL DEFAULT 0,
  sort_order       INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE priority_levels (
  id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name             VARCHAR(50) NOT NULL UNIQUE,    -- Low, Medium, High, Critical
  rank_order       TINYINT UNSIGNED NOT NULL,      -- 1..N (higher = more important if you prefer)
  is_active        TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE reproducibility_types (
  id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name             VARCHAR(100) NOT NULL UNIQUE,   -- Always, Sometimes, Random, Unable to Reproduce
  is_active        TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- 5) Iterations/Sprints
CREATE TABLE iterations (
  id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  project_id       BIGINT UNSIGNED NOT NULL,
  name             VARCHAR(150) NOT NULL,
  start_date       DATE NULL,
  end_date         DATE NULL,
  created_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_iterations_project FOREIGN KEY (project_id) REFERENCES projects(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  INDEX idx_iter_project_dates (project_id, start_date, end_date)
) ENGINE=InnoDB;

-- 6) Test Cases & Steps & Case History
CREATE TABLE test_cases (
  id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  project_id       BIGINT UNSIGNED NOT NULL,
  name             VARCHAR(250) NOT NULL,
  status_id        BIGINT UNSIGNED NOT NULL,
  executed_at      DATETIME NULL,
  iteration_id     BIGINT UNSIGNED NULL,
  precondition     TEXT NOT NULL,
  expected_result  TEXT NOT NULL,
  created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  created_by       BIGINT UNSIGNED NULL,
  CONSTRAINT fk_cases_project FOREIGN KEY (project_id) REFERENCES projects(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_cases_status  FOREIGN KEY (status_id)  REFERENCES case_statuses(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_cases_iter    FOREIGN KEY (iteration_id) REFERENCES iterations(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_cases_user    FOREIGN KEY (created_by) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE case_steps (
  id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  case_id          BIGINT UNSIGNED NOT NULL,
  title            VARCHAR(200) NOT NULL,
  image_path       VARCHAR(500) NULL,
  position         INT NOT NULL DEFAULT 1,
  created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_steps_case FOREIGN KEY (case_id) REFERENCES test_cases(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  INDEX idx_case_steps_case_pos (case_id, position)
) ENGINE=InnoDB;

CREATE TABLE case_history (
  id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  case_id          BIGINT UNSIGNED NOT NULL,
  user_id          BIGINT UNSIGNED NOT NULL,
  changed_at       DATETIME NOT NULL,
  status_id        BIGINT UNSIGNED NOT NULL,
  CONSTRAINT fk_ch_case   FOREIGN KEY (case_id)   REFERENCES test_cases(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_ch_user   FOREIGN KEY (user_id)   REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_ch_status FOREIGN KEY (status_id) REFERENCES case_statuses(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_case_history_case_time (case_id, changed_at)
) ENGINE=InnoDB;

-- 7) Incidents & Attachments & History
CREATE TABLE incidents (
  id                   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  summary              VARCHAR(500) NOT NULL,
  priority_id          BIGINT UNSIGNED NOT NULL,
  reproducibility_id   BIGINT UNSIGNED NOT NULL,
  status_id            BIGINT UNSIGNED NOT NULL,
  reporter_email       VARCHAR(200) NOT NULL,
  iteration_id         BIGINT UNSIGNED NULL,
  project_id           BIGINT UNSIGNED NULL,
  assigned_to_user_id  BIGINT UNSIGNED NULL,
  description_html     LONGTEXT NOT NULL,
  initial_comment      TEXT NULL,
  created_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by_user_id   BIGINT UNSIGNED NOT NULL,
  test_case_id         BIGINT UNSIGNED NULL,
  CONSTRAINT fk_inc_priority    FOREIGN KEY (priority_id)        REFERENCES priority_levels(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_inc_reprod      FOREIGN KEY (reproducibility_id)  REFERENCES reproducibility_types(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_inc_status      FOREIGN KEY (status_id)           REFERENCES incident_statuses(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_inc_assignee    FOREIGN KEY (assigned_to_user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_inc_reporter    FOREIGN KEY (created_by_user_id)  REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_inc_case        FOREIGN KEY (test_case_id)        REFERENCES test_cases(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_inc_iter        FOREIGN KEY (iteration_id)        REFERENCES iterations(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_inc_project     FOREIGN KEY (project_id)          REFERENCES projects(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  INDEX idx_inc_status_priority (status_id, priority_id),
  INDEX idx_inc_assignee_status (assigned_to_user_id, status_id),
  INDEX idx_inc_project_status  (project_id, status_id),
  FULLTEXT KEY ft_inc_summary_desc (summary, description_html)    -- Requires InnoDB FT
) ENGINE=InnoDB;

CREATE TABLE incident_attachments (
  id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  incident_id      BIGINT UNSIGNED NOT NULL,
  file_path        VARCHAR(500) NOT NULL,
  uploaded_by      BIGINT UNSIGNED NOT NULL,
  created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_ia_inc  FOREIGN KEY (incident_id) REFERENCES incidents(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_ia_user FOREIGN KEY (uploaded_by)  REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE incident_history (
  id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  incident_id      BIGINT UNSIGNED NOT NULL,
  changed_at       DATETIME NOT NULL,
  user_id          BIGINT UNSIGNED NOT NULL,
  comment          TEXT NOT NULL,
  status_id        BIGINT UNSIGNED NOT NULL,
  CONSTRAINT fk_ih_inc    FOREIGN KEY (incident_id) REFERENCES incidents(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_ih_user   FOREIGN KEY (user_id)     REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_ih_status FOREIGN KEY (status_id)   REFERENCES incident_statuses(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_inc_history_inc_time (incident_id, changed_at)
) ENGINE=InnoDB;

-- 8) Generic Comments, Attachments (polymorphic), Tags
CREATE TABLE comments (
  id                   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  target_type          ENUM('project','task','incident','test_case') NOT NULL,
  target_id            BIGINT UNSIGNED NOT NULL,
  user_id              BIGINT UNSIGNED NOT NULL,
  body_html            LONGTEXT NOT NULL,
  created_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at           DATETIME NULL,
  CONSTRAINT fk_comments_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_comments_target (target_type, target_id, created_at)
) ENGINE=InnoDB;

CREATE TABLE attachments (
  id                   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  target_type          ENUM('project','task','incident','test_case','comment') NOT NULL,
  target_id            BIGINT UNSIGNED NOT NULL,
  file_path            VARCHAR(700) NOT NULL,
  content_type         VARCHAR(150) NULL,
  size_bytes           BIGINT UNSIGNED NULL,
  uploaded_by_user_id  BIGINT UNSIGNED NOT NULL,
  created_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_attach_user FOREIGN KEY (uploaded_by_user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_attach_target (target_type, target_id, created_at)
) ENGINE=InnoDB;

CREATE TABLE tags (
  id                   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  key_name             VARCHAR(120) NOT NULL UNIQUE,  -- 'backend','urgent'
  display_name         VARCHAR(150) NOT NULL,
  color_hex            CHAR(7) NULL,                  -- '#4F46E5'
  is_active            TINYINT(1) NOT NULL DEFAULT 1,
  created_at           TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE taggings (
  tag_id               BIGINT UNSIGNED NOT NULL,
  target_type          ENUM('project','task','incident','test_case') NOT NULL,
  target_id            BIGINT UNSIGNED NOT NULL,
  created_at           TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by_user_id   BIGINT UNSIGNED NULL,
  PRIMARY KEY (tag_id, target_type, target_id),
  CONSTRAINT fk_taggings_tag FOREIGN KEY (tag_id) REFERENCES tags(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_taggings_user FOREIGN KEY (created_by_user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  INDEX idx_taggings_target (target_type, target_id)
) ENGINE=InnoDB;

-- 9) Tasks, Assignments, Dependencies, Checklists
CREATE TABLE tasks (
  id                   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  project_id           BIGINT UNSIGNED NOT NULL,
  title                VARCHAR(300) NOT NULL,
  description_html     LONGTEXT NULL,
  status_id            BIGINT UNSIGNED NOT NULL,
  priority_id          BIGINT UNSIGNED NULL,
  reporter_user_id     BIGINT UNSIGNED NOT NULL,
  assignee_user_id     BIGINT UNSIGNED NULL,
  iteration_id         BIGINT UNSIGNED NULL,
  start_date           DATE NULL,
  due_date             DATE NULL,
  completed_at         DATETIME NULL,
  estimate_minutes     INT UNSIGNED NULL,
  spent_minutes        INT UNSIGNED NULL,
  created_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at           DATETIME NULL,
  CONSTRAINT fk_tasks_project   FOREIGN KEY (project_id) REFERENCES projects(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_tasks_status    FOREIGN KEY (status_id)  REFERENCES task_statuses(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_tasks_priority  FOREIGN KEY (priority_id) REFERENCES priority_levels(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_tasks_reporter  FOREIGN KEY (reporter_user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_tasks_assignee  FOREIGN KEY (assignee_user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_tasks_iteration FOREIGN KEY (iteration_id) REFERENCES iterations(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  INDEX idx_tasks_project_status (project_id, status_id, due_date),
  INDEX idx_tasks_assignee_status (assignee_user_id, status_id, due_date)
) ENGINE=InnoDB;

-- Optional multi-assignee model (use either this or the single assignee above—or both)
CREATE TABLE task_assignments (
  task_id              BIGINT UNSIGNED NOT NULL,
  user_id              BIGINT UNSIGNED NOT NULL,
  assigned_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (task_id, user_id),
  CONSTRAINT fk_task_assign_task FOREIGN KEY (task_id) REFERENCES tasks(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_task_assign_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE task_dependencies (
  task_id              BIGINT UNSIGNED NOT NULL,
  depends_on_task_id   BIGINT UNSIGNED NOT NULL,
  created_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (task_id, depends_on_task_id),
  CONSTRAINT fk_task_dep_task    FOREIGN KEY (task_id)           REFERENCES tasks(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_task_dep_on_task FOREIGN KEY (depends_on_task_id) REFERENCES tasks(id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE task_checklist_items (
  id                   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  task_id              BIGINT UNSIGNED NOT NULL,
  position             INT NOT NULL DEFAULT 1,
  title                VARCHAR(300) NOT NULL,
  is_done              TINYINT(1) NOT NULL DEFAULT 0,
  done_at              DATETIME NULL,
  done_by_user_id      BIGINT UNSIGNED NULL,
  created_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_tci_task   FOREIGN KEY (task_id) REFERENCES tasks(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_tci_doneby FOREIGN KEY (done_by_user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  INDEX idx_tci_task_pos (task_id, position)
) ENGINE=InnoDB;

-- 10) Time management: Pomodoro + Time entries
CREATE TABLE pomodoro_sessions (
  id                   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id              BIGINT UNSIGNED NOT NULL,
  task_id              BIGINT UNSIGNED NULL,
  project_id           BIGINT UNSIGNED NULL,
  started_at           DATETIME NOT NULL,
  ended_at             DATETIME NULL,
  planned_minutes      INT UNSIGNED NOT NULL DEFAULT 25,
  actual_minutes       INT UNSIGNED NULL,
  is_break             TINYINT(1) NOT NULL DEFAULT 0,
  note                 VARCHAR(500) NULL,
  created_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pomo_user    FOREIGN KEY (user_id)    REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_pomo_task    FOREIGN KEY (task_id)    REFERENCES tasks(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_pomo_project FOREIGN KEY (project_id) REFERENCES projects(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  INDEX idx_pomo_user_time (user_id, started_at)
) ENGINE=InnoDB;

CREATE TABLE time_entries (
  id                   BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id              BIGINT UNSIGNED NOT NULL,
  task_id              BIGINT UNSIGNED NULL,
  project_id           BIGINT UNSIGNED NULL,
  started_at           DATETIME NOT NULL,
  ended_at             DATETIME NULL,
  duration_minutes     INT UNSIGNED NULL,               -- compute when ended
  source               ENUM('manual','timer','pomodoro','import') NOT NULL DEFAULT 'manual',
  note                 VARCHAR(500) NULL,
  created_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_time_user    FOREIGN KEY (user_id)    REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_time_task    FOREIGN KEY (task_id)    REFERENCES tasks(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_time_project FOREIGN KEY (project_id) REFERENCES projects(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  INDEX idx_time_user_time (user_id, started_at),
  INDEX idx_time_task_time (task_id, started_at),
  INDEX idx_time_project_time (project_id, started_at)
) ENGINE=InnoDB;

-- Seeders

-- 13) Seeds (minimal)
INSERT INTO roles (name, display_name, description, level, is_system_role, is_active)
VALUES
  ('Admin',      'Administrator', 'Full unrestricted access to system configuration and data', 10, TRUE, TRUE),
  ('Manager',    'Manager',       'Oversees projects, incidents, tasks; manages team members', 9, TRUE, TRUE),
  ('Developer',  'Developer',     'Can create and update tasks, incidents, test cases', 5, TRUE, TRUE),
  ('Analyst',    'Analyst',       'Can view and report on data, limited write access', 3, TRUE, TRUE),
  ('Editor',     'Editor',        'Can edit existing content but not manage users', 4, FALSE, TRUE),
  ('Moderator',  'Moderator',     'Can review, approve, or block user contributions', 4, FALSE, TRUE),
  ('Contributor','Contributor',   'Can add new tasks/incidents but with limited rights', 2, FALSE, TRUE),
  ('Viewer',     'Viewer',        'Read-only access to projects, tasks, and incidents', 1, FALSE, TRUE),
  ('Guest',      'Guest',         'Very limited access, usually public read-only', 0, FALSE, TRUE)
ON DUPLICATE KEY UPDATE
  display_name    = VALUES(display_name),
  description     = VALUES(description),
  level           = VALUES(level),
  is_system_role  = VALUES(is_system_role),
  is_active       = VALUES(is_active);


INSERT INTO case_statuses (name, is_active) VALUES
  ('Failed', 1), ('Not Executed', 1), ('Passed', 1);

INSERT INTO incident_statuses (name, is_active) VALUES
  ('Assigned', 1), ('Failed', 1), ('Passed', 1), ('Resolved', 1);

INSERT INTO task_statuses (key_name, display_name, is_closed, sort_order) VALUES
  ('todo','To Do',0,10), ('in_progress','In Progress',0,20),
  ('blocked','Blocked',0,30), ('done','Done',1,40);

INSERT INTO priority_levels (name, rank_order, is_active) VALUES
  ('Low', 1, 1), ('Medium', 2, 1), ('High', 3, 1), ('Critical', 4, 1);

INSERT INTO reproducibility_types (name, is_active) VALUES
  ('Always', 1), ('Sometimes', 1), ('Random', 1), ('Unable to Reproduce', 1);

INSERT INTO app_settings (namespace, env, setting_key, data_type, value_integer)
VALUES ('core', 'prod', 'SLA_DAYS', 'integer', 10);


-- Minimal users (password_hash are placeholders; replace with real bcrypt/argon2 strings)        
INSERT INTO users (first_name, last_name, email, password_hash)
VALUES (
  'System',
  'Admin',
  'admin@example.com',
  '$2y$12$D9mJcO9Jp9oYjz5Q4L3re.g87ExyJpQfwvWW2b1QK8rjTnpRhvzO6' -- admin123
);

-- insert user roles        
INSERT INTO user_roles (user_id, role_id, assigned_by_user_id)
SELECT u.id, r.id, u.id   -- self-assign as bootstrap
FROM users u
JOIN roles r ON r.name = 'Manager'
WHERE u.email = 'admin@example.com'
LIMIT 1;

-- triggers for projects

-- Helper: make a URL-friendly slug (MySQL 8.0+ for REGEXP_REPLACE)
DROP FUNCTION IF EXISTS slugify;
DELIMITER $$
CREATE FUNCTION slugify(input VARCHAR(255))
RETURNS VARCHAR(120) DETERMINISTIC
BEGIN
  DECLARE s VARCHAR(255);
  IF input IS NULL OR input = '' THEN
    RETURN NULL;
  END IF;
  -- Replace non-alphanumerics with '-', squash repeats, trim '-'
  SET s = REGEXP_REPLACE(input, '[^A-Za-z0-9]+', '-');
  SET s = REGEXP_REPLACE(s, '-{2,}', '-');
  SET s = TRIM(BOTH '-' FROM s);
  SET s = LOWER(s);
  RETURN LEFT(s, 120);
END$$
DELIMITER ;

-- BEFORE INSERT: auto-generate code/slug if missing
DROP TRIGGER IF EXISTS projects_bi_autogen;
DELIMITER $$
CREATE TRIGGER projects_bi_autogen
BEFORE INSERT ON projects
FOR EACH ROW
BEGIN
  -- Ensure we have an auto_increment id available in BEFORE INSERT (MySQL assigns it prior to trigger)
  IF NEW.code IS NULL OR NEW.code = '' THEN
    -- e.g., PRJ-000123
    SET NEW.code = CONCAT('PRJ-', LPAD(COALESCE(NEW.id, 0), 6, '0'));
  END IF;

  IF NEW.slug IS NULL OR NEW.slug = '' THEN
    -- Make a slug from name and append id for uniqueness
    SET NEW.slug = CONCAT(slugify(COALESCE(NEW.name, 'project')), '-', COALESCE(NEW.id, 0));
  END IF;

  -- Keep is_active consistent with status if provided (optional safeguard)
  IF NEW.status = 'archived' THEN
    SET NEW.is_active = 0;
  END IF;
END$$
DELIMITER ;

-- BEFORE UPDATE: if status is set to archived, ensure is_active=0
DROP TRIGGER IF EXISTS projects_bu_status_guard;
DELIMITER $$
CREATE TRIGGER projects_bu_status_guard
BEFORE UPDATE ON projects
FOR EACH ROW
BEGIN
  IF NEW.status = 'archived' THEN
    SET NEW.is_active = 0;
  END IF;
END$$
DELIMITER ;
        
-- Minimal project owned by admin
INSERT INTO projects (name, owner_user_id)
SELECT 'Sample Project', u.id
FROM users u
WHERE u.email = 'admin@example.com';

-- Minimal project members by admin
INSERT INTO project_members (project_id, user_id, project_role)
SELECT p.id, u.id, 'owner'
FROM projects p JOIN users u ON u.email='admin@example.com';

-- Permission groups
/* -----------------------------------------------------------
   1) Permission groups (idempotent upsert)
   Requires: permission_groups.key_name UNIQUE
----------------------------------------------------------- */
INSERT INTO permission_groups (key_name, display_name, description)
VALUES
  ('projects','Projects','Manage projects & membership'),
  ('tasks','Tasks','Manage project tasks & workflow'),
  ('incidents','Incidents','Incident lifecycle & comments'),
  ('test_cases','Test Cases','Test design & execution'),
  ('tags','Tags','Global tag taxonomy'),
  ('time','Time Tracking','Pomodoro & time entries'),
  ('admin','Administration','Users, roles, and RBAC'),
  ('notifications','Notifications','User and system notifications'),
  ('reports','Reports & Analytics','Dashboards and data exports'),
  ('files','File Storage','Attachments, media, and documents'),
  ('integrations','Integrations','External APIs and webhooks'),
  ('settings','Application Settings','Global and tenant settings'),
  ('comments','Comments','Discussions and threaded feedback'),
  ('audit','Audit & Logs','System logs, audit trail, compliance'),
  ('billing','Billing','Subscriptions, payments, invoices')
ON DUPLICATE KEY UPDATE
  display_name = VALUES(display_name),
  description  = VALUES(description);

/* -----------------------------------------------------------
   2) Seed consolidated permissions for ALL groups
   Requires: permissions(key_name, guard_name) UNIQUE
            and the consolidated `permissions` table.
----------------------------------------------------------- */
INSERT INTO permissions
  (key_name, group_id, display_name, description,
   module, action, resource,
   is_system_permission, is_active, sort_order, guard_name)
SELECT
  s.kp                                    AS key_name,
  pg.id                                    AS group_id,
  s.dn                                     AS display_name,
  s.dd                                     AS description,
  SUBSTRING_INDEX(s.kp, '.', 1)            AS module,
  CASE SUBSTRING_INDEX(s.kp, '.', -1)
    WHEN 'read'        THEN 'READ'
    WHEN 'create'      THEN 'CREATE'
    WHEN 'update'      THEN 'UPDATE'
    WHEN 'delete'      THEN 'DELETE'
    WHEN 'transition'  THEN 'EXECUTE'
    WHEN 'comment'     THEN 'CREATE'
    WHEN 'execute'     THEN 'EXECUTE'
    WHEN 'manage'      THEN 'MANAGE'
    WHEN 'log'         THEN 'CREATE'
    WHEN 'approve'     THEN 'APPROVE'
    WHEN 'users'       THEN 'MANAGE'
    WHEN 'rbac'        THEN 'MANAGE'
    WHEN 'send'        THEN 'EXECUTE'
    WHEN 'export'      THEN 'EXPORT'
    WHEN 'upload'      THEN 'CREATE'
    WHEN 'moderate'    THEN 'APPROVE'
    ELSE 'EXECUTE'
  END                                       AS action,
  CASE
    WHEN s.kp = 'incidents.comment'            THEN 'comment'
    WHEN s.kp = 'test_cases.execute'           THEN 'test_case'
    WHEN s.kp LIKE 'time.%'                    THEN 'time_entry'
    WHEN s.kp = 'admin.users'                  THEN 'user'
    WHEN s.kp = 'admin.rbac'                   THEN 'rbac'
    WHEN s.kp = 'tags.manage'                  THEN 'tag'
    WHEN s.kp LIKE 'notifications.%'           THEN 'notification'
    WHEN s.kp LIKE 'reports.%'                 THEN 'report'
    WHEN s.kp LIKE 'files.%'                   THEN 'file'
    WHEN s.kp LIKE 'integrations.%'            THEN 'integration'
    WHEN s.kp LIKE 'settings.%'                THEN 'setting'
    WHEN s.kp LIKE 'comments.%'                THEN 'comment'
    WHEN s.kp LIKE 'audit.%'                   THEN 'audit_log'
    WHEN s.kp LIKE 'billing.%'                 THEN 'billing'
    ELSE NULL
  END                                       AS resource,
  1                                         AS is_system_permission,
  1                                         AS is_active,
  0                                         AS sort_order,
  'web'                                     AS guard_name
FROM (
  /* ---- Projects ---- */
  SELECT 'projects.read'        AS kp, 'Projects: Read'            AS dn, 'View projects'                             AS dd, 'projects'      AS g UNION ALL
  SELECT 'projects.create',          'Projects: Create',                'Create projects',                                 'projects'           UNION ALL
  SELECT 'projects.update',          'Projects: Update',                'Update projects',                                 'projects'           UNION ALL
  SELECT 'projects.delete',          'Projects: Delete',                'Delete or archive projects',                      'projects'           UNION ALL

  /* ---- Tasks ---- */
  SELECT 'tasks.read',               'Tasks: Read',                     'View tasks',                                      'tasks'              UNION ALL
  SELECT 'tasks.create',             'Tasks: Create',                   'Create tasks',                                    'tasks'              UNION ALL
  SELECT 'tasks.update',             'Tasks: Update',                   'Update tasks',                                    'tasks'              UNION ALL
  SELECT 'tasks.delete',             'Tasks: Delete',                   'Delete tasks',                                    'tasks'              UNION ALL

  /* ---- Incidents ---- */
  SELECT 'incidents.read',           'Incidents: Read',                 'View incidents',                                  'incidents'          UNION ALL
  SELECT 'incidents.transition',     'Incidents: Transition',           'Change incident status',                          'incidents'          UNION ALL
  SELECT 'incidents.comment',        'Incidents: Comment',              'Comment on incidents',                            'incidents'          UNION ALL

  /* ---- Test Cases ---- */
  SELECT 'test_cases.read',          'Test Cases: Read',                'View test cases',                                 'test_cases'         UNION ALL
  SELECT 'test_cases.execute',       'Test Cases: Execute',             'Execute & record results',                        'test_cases'         UNION ALL

  /* ---- Tags ---- */
  SELECT 'tags.manage',              'Tags: Manage',                    'Create/rename/retire tags',                       'tags'               UNION ALL

  /* ---- Time Tracking ---- */
  SELECT 'time.log',                 'Time: Log',                       'Create time entries',                             'time'               UNION ALL
  SELECT 'time.approve',             'Time: Approve',                   'Approve/lock time entries',                       'time'               UNION ALL

  /* ---- Admin ---- */
  SELECT 'admin.users',              'Admin: Users',                    'Manage users & roles',                            'admin'              UNION ALL
  SELECT 'admin.rbac',               'Admin: RBAC',                     'Manage role/user permissions',                    'admin'              UNION ALL

  /* ---- Notifications ---- */
  SELECT 'notifications.read',       'Notifications: Read',             'View notifications',                              'notifications'      UNION ALL
  SELECT 'notifications.send',       'Notifications: Send',             'Send or trigger notifications',                   'notifications'      UNION ALL
  SELECT 'notifications.manage',     'Notifications: Manage',           'Manage notification preferences & channels',      'notifications'      UNION ALL

  /* ---- Reports ---- */
  SELECT 'reports.read',             'Reports: Read',                   'View dashboards and reports',                     'reports'            UNION ALL
  SELECT 'reports.export',           'Reports: Export',                 'Export data/reports',                             'reports'            UNION ALL
  SELECT 'reports.manage',           'Reports: Manage',                 'Create & configure dashboards',                   'reports'            UNION ALL

  /* ---- Files ---- */
  SELECT 'files.read',               'Files: Read',                     'View/download files',                             'files'              UNION ALL
  SELECT 'files.upload',             'Files: Upload',                   'Upload attachments',                              'files'              UNION ALL
  SELECT 'files.update',             'Files: Update',                   'Rename/move files',                               'files'              UNION ALL
  SELECT 'files.delete',             'Files: Delete',                   'Delete attachments',                              'files'              UNION ALL

  /* ---- Integrations ---- */
  SELECT 'integrations.read',        'Integrations: Read',              'View integration settings',                       'integrations'       UNION ALL
  SELECT 'integrations.manage',      'Integrations: Manage',            'Add/remove integrations & credentials',           'integrations'       UNION ALL
  SELECT 'integrations.send',        'Integrations: Send',              'Trigger outbound webhooks/API calls',             'integrations'       UNION ALL

  /* ---- Settings ---- */
  SELECT 'settings.read',            'Settings: Read',                  'View application settings',                       'settings'           UNION ALL
  SELECT 'settings.update',          'Settings: Update',                'Update application/tenant settings',              'settings'           UNION ALL
  SELECT 'settings.manage',          'Settings: Manage',                'Manage sensitive & system settings',              'settings'           UNION ALL

  /* ---- Comments ---- */
  SELECT 'comments.read',            'Comments: Read',                  'View comments',                                   'comments'           UNION ALL
  SELECT 'comments.create',          'Comments: Create',                'Add comments',                                    'comments'           UNION ALL
  SELECT 'comments.update',          'Comments: Update',                'Edit own comments',                               'comments'           UNION ALL
  SELECT 'comments.delete',          'Comments: Delete',                'Delete comments',                                 'comments'           UNION ALL
  SELECT 'comments.moderate',        'Comments: Moderate',              'Hide/approve/restore comments',                   'comments'           UNION ALL

  /* ---- Audit ---- */
  SELECT 'audit.read',               'Audit: Read',                     'View audit trail and logs',                       'audit'              UNION ALL
  SELECT 'audit.export',             'Audit: Export',                   'Export logs for compliance',                      'audit'              UNION ALL

  /* ---- Billing ---- */
  SELECT 'billing.read',             'Billing: Read',                   'View subscription and invoices',                  'billing'            UNION ALL
  SELECT 'billing.manage',           'Billing: Manage',                 'Manage plans, payments, and invoicing',           'billing'
) AS s
JOIN permission_groups pg ON pg.key_name = s.g
ON DUPLICATE KEY UPDATE
  group_id      = VALUES(group_id),
  display_name  = VALUES(display_name),
  description   = VALUES(description),
  module        = VALUES(module),
  action        = VALUES(action),
  resource      = VALUES(resource),
  is_active     = VALUES(is_active),
  sort_order    = VALUES(sort_order);


-- Grant examples (Managers everything; Developers common ops; Analysts read-most)

/* ============================================================
   1) Manager gets EVERYTHING (active perms)
   Idempotent via INSERT IGNORE on (role_id, permission_id)
============================================================ */
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r
CROSS JOIN permissions p
WHERE r.name = 'Manager'
  AND p.is_active = 1;

/* ============================================================
   2) Developer: common project/task/incident/test cases/time ops
============================================================ */
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r
JOIN permissions p
  ON p.key_name IN (
    'projects.read',
    'tasks.read','tasks.create','tasks.update',
    'incidents.read','incidents.comment',
    'test_cases.read','test_cases.execute',
    'files.read','files.upload','files.update',
    'time.log'
  )
WHERE r.name = 'Developer';

/* ============================================================
   3) Analyst: read-most + time.log
============================================================ */
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r
JOIN permissions p
  ON p.key_name IN (
    'projects.read',
    'tasks.read',
    'incidents.read',
    'test_cases.read',
    'reports.read',
    'time.log'
  )
WHERE r.name = 'Analyst';

/* ============================================================
   4) Editor (if you created this role): can update content,
      but not manage users/RBAC
============================================================ */
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r
JOIN permissions p
  ON p.key_name IN (
    'projects.read','projects.update',
    'tasks.read','tasks.create','tasks.update',
    'incidents.read','incidents.comment',
    'files.read','files.upload','files.update',
    'comments.read','comments.create','comments.update'
  )
WHERE r.name = 'Editor';

/* ============================================================
   5) Moderator: focus on content moderation
============================================================ */
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r
JOIN permissions p
  ON p.key_name IN (
    'comments.read','comments.moderate','comments.delete',
    'incidents.read',
    'notifications.read'
  )
WHERE r.name = 'Moderator';

/* ============================================================
   6) Viewer: read-only
============================================================ */
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r
JOIN permissions p
  ON p.key_name IN (
    'projects.read',
    'tasks.read',
    'incidents.read',
    'test_cases.read',
    'files.read',
    'reports.read',
    'notifications.read'
  )
WHERE r.name = 'Viewer';

/* ============================================================
   7) Guest: minimal read-only (trimmed set)
============================================================ */
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r
JOIN permissions p
  ON p.key_name IN (
    'projects.read',
    'tasks.read'
  )
WHERE r.name = 'Guest';

-- 14) Helpful Views (reporting/ops)

-- My open work (tasks & incidents assigned to the current user by join; parameterize in app)
CREATE OR REPLACE VIEW vw_my_open_work AS
SELECT 'task' AS kind, t.id AS item_id, t.title AS summary, ts.display_name AS status,
       pl.name AS priority, t.due_date, t.project_id, t.assignee_user_id AS user_id, t.created_at
FROM tasks t
JOIN task_statuses ts ON ts.id = t.status_id AND ts.is_closed = 0
LEFT JOIN priority_levels pl ON pl.id = t.priority_id
UNION ALL
SELECT 'incident', i.id, i.summary, s.name, pl.name, NULL, i.project_id, i.assigned_to_user_id, i.created_at
FROM incidents i
JOIN incident_statuses s ON s.id = i.status_id AND s.name <> 'Resolved'
LEFT JOIN priority_levels pl ON pl.id = i.priority_id;

-- Overdue tasks (still open & past due date)
CREATE OR REPLACE VIEW vw_overdue_tasks AS
SELECT t.*, ts.display_name AS status_name
FROM tasks t
JOIN task_statuses ts ON ts.id = t.status_id
WHERE ts.is_closed = 0 AND t.due_date IS NOT NULL AND t.due_date < (UTC_DATE());

-- Time by project per ISO week
CREATE OR REPLACE VIEW vw_time_by_project_week AS
SELECT
  te.project_id,
  YEARWEEK(te.started_at, 3) AS iso_yearweek,  -- mode 3 = ISO
  SUM(COALESCE(te.duration_minutes,
               TIMESTAMPDIFF(MINUTE, te.started_at, COALESCE(te.ended_at, UTC_TIMESTAMP())))) AS minutes_logged
FROM time_entries te
GROUP BY te.project_id, YEARWEEK(te.started_at, 3);


-- Done.

/* ============================================================
   Schema fixes + triggers + views (version-friendly)
   Compatible with MySQL 5.7+/8.0+ and MariaDB 10.x
   Assumes DB: issue_tracker_v2 and base tables:
   users, roles, user_roles, user_sessions, user_documents,
   document_types, document_verification_history
============================================================ */

USE issue_tracker_v2;

-- -------------------------------
-- Utilities for idempotent DDL
-- -------------------------------
DELIMITER $$

DROP PROCEDURE IF EXISTS add_column_if_missing $$
CREATE PROCEDURE add_column_if_missing(
  IN p_schema VARCHAR(64),
  IN p_table  VARCHAR(64),
  IN p_column VARCHAR(64),
  IN p_coldef TEXT
)
BEGIN
  IF NOT EXISTS (
    SELECT 1 FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA = p_schema
       AND TABLE_NAME   = p_table
       AND COLUMN_NAME  = p_column
  ) THEN
    SET @sql = CONCAT('ALTER TABLE `', p_schema, '`.`', p_table, '` ADD COLUMN ', p_coldef);
    PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
  END IF;
END $$

DROP PROCEDURE IF EXISTS add_index_if_missing $$
CREATE PROCEDURE add_index_if_missing(
  IN p_schema VARCHAR(64),
  IN p_table  VARCHAR(64),
  IN p_index  VARCHAR(64),
  IN p_sql    TEXT
)
BEGIN
  IF NOT EXISTS (
    SELECT 1 FROM information_schema.STATISTICS
     WHERE TABLE_SCHEMA = p_schema
       AND TABLE_NAME   = p_table
       AND INDEX_NAME   = p_index
  ) THEN
    SET @sql = p_sql;
    PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
  END IF;
END $$

DELIMITER ;



/* ============================================================
   1) USER ROLES: add columns + indexes; enforce single primary
============================================================ */
CALL add_column_if_missing('issue_tracker_v2','user_roles','is_active',
  'is_active BOOLEAN NOT NULL DEFAULT TRUE');
CALL add_column_if_missing('issue_tracker_v2','user_roles','expires_at',
  'expires_at TIMESTAMP NULL DEFAULT NULL');
CALL add_column_if_missing('issue_tracker_v2','user_roles','assigned_at',
  'assigned_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP');
CALL add_column_if_missing('issue_tracker_v2','user_roles','assigned_by_user_id',
  'assigned_by_user_id BIGINT UNSIGNED NULL');
CALL add_column_if_missing('issue_tracker_v2','user_roles','is_primary',
  'is_primary BOOLEAN NOT NULL DEFAULT FALSE');

-- Helpful indexes
CALL add_index_if_missing('issue_tracker_v2','user_roles','idx_user_roles_user',
  'CREATE INDEX idx_user_roles_user ON user_roles (user_id)');
CALL add_index_if_missing('issue_tracker_v2','user_roles','idx_user_roles_role',
  'CREATE INDEX idx_user_roles_role ON user_roles (role_id)');
CALL add_index_if_missing('issue_tracker_v2','user_roles','idx_user_roles_active',
  'CREATE INDEX idx_user_roles_active ON user_roles (is_active)');
CALL add_index_if_missing('issue_tracker_v2','user_roles','idx_user_roles_expiry',
  'CREATE INDEX idx_user_roles_expiry ON user_roles (expires_at)');

-- Clean up any prior flip-flop triggers
DROP TRIGGER IF EXISTS tr_user_roles_primary_role;
DROP TRIGGER IF EXISTS tr_user_roles_primary_role_update;

-- Validation triggers that REJECT a second primary (no self-updates)
DELIMITER $$

DROP TRIGGER IF EXISTS trg_user_roles_enforce_single_primary_bi $$
CREATE TRIGGER trg_user_roles_enforce_single_primary_bi
BEFORE INSERT ON user_roles
FOR EACH ROW
BEGIN
  IF NEW.is_primary THEN
    IF EXISTS (
      SELECT 1 FROM user_roles
       WHERE user_id = NEW.user_id
         AND is_primary = TRUE
    ) THEN
      SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'User already has a primary role';
    END IF;
  END IF;
END $$

DROP TRIGGER IF EXISTS trg_user_roles_enforce_single_primary_bu $$
CREATE TRIGGER trg_user_roles_enforce_single_primary_bu
BEFORE UPDATE ON user_roles
FOR EACH ROW
BEGIN
  IF NEW.is_primary AND NOT OLD.is_primary THEN
    IF EXISTS (
      SELECT 1 FROM user_roles
       WHERE user_id = NEW.user_id
         AND is_primary = TRUE
         AND role_id <> OLD.role_id
    ) THEN
      SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'User already has a primary role';
    END IF;
  END IF;
END $$
DELIMITER ;



/* ============================================================
   2) USER DOCUMENTS: add columns + indexes; enforce single primary
============================================================ */
CALL add_column_if_missing('issue_tracker_v2','user_documents','is_primary',
  'is_primary BOOLEAN NOT NULL DEFAULT FALSE');
CALL add_column_if_missing('issue_tracker_v2','user_documents','deleted_at',
  'deleted_at TIMESTAMP NULL DEFAULT NULL');
CALL add_column_if_missing('issue_tracker_v2','user_documents','is_active',
  'is_active BOOLEAN NOT NULL DEFAULT TRUE');
CALL add_column_if_missing('issue_tracker_v2','user_documents','verification_status',
  "verification_status VARCHAR(30) NOT NULL DEFAULT 'pending'");
CALL add_column_if_missing('issue_tracker_v2','user_documents','verification_notes',
  'verification_notes VARCHAR(500) NULL DEFAULT NULL');
CALL add_column_if_missing('issue_tracker_v2','user_documents','verified_by',
  'verified_by BIGINT UNSIGNED NULL');
CALL add_column_if_missing('issue_tracker_v2','user_documents','expiry_date',
  'expiry_date DATE NULL DEFAULT NULL');

-- Helpful indexes
CALL add_index_if_missing('issue_tracker_v2','user_documents','idx_ud_user_active',
  'CREATE INDEX idx_ud_user_active ON user_documents (user_id, is_active)');
CALL add_index_if_missing('issue_tracker_v2','user_documents','idx_ud_expiry',
  'CREATE INDEX idx_ud_expiry ON user_documents (expiry_date)');
CALL add_index_if_missing('issue_tracker_v2','user_documents','idx_ud_deleted',
  'CREATE INDEX idx_ud_deleted ON user_documents (deleted_at)');

-- Validation triggers to enforce "only one primary document per user"
DELIMITER $$

DROP TRIGGER IF EXISTS trg_user_docs_enforce_single_primary_bi $$
CREATE TRIGGER trg_user_docs_enforce_single_primary_bi
BEFORE INSERT ON user_documents
FOR EACH ROW
BEGIN
  IF NEW.is_primary AND EXISTS (
    SELECT 1 FROM user_documents
     WHERE user_id = NEW.user_id
       AND is_primary = TRUE
       AND deleted_at IS NULL
  ) THEN
    SIGNAL SQLSTATE '45000'
      SET MESSAGE_TEXT = 'User already has a primary document';
  END IF;
END $$

DROP TRIGGER IF EXISTS trg_user_docs_enforce_single_primary_bu $$
CREATE TRIGGER trg_user_docs_enforce_single_primary_bu
BEFORE UPDATE ON user_documents
FOR EACH ROW
BEGIN
  IF NEW.is_primary AND NOT OLD.is_primary AND EXISTS (
    SELECT 1 FROM user_documents
     WHERE user_id = NEW.user_id
       AND is_primary = TRUE
       AND id <> OLD.id
       AND deleted_at IS NULL
  ) THEN
    SIGNAL SQLSTATE '45000'
      SET MESSAGE_TEXT = 'User already has a primary document';
  END IF;
END $$
DELIMITER ;

-- Keep the history trigger (auditing)
DELIMITER $$
DROP TRIGGER IF EXISTS tr_document_verification_history $$
CREATE TRIGGER tr_document_verification_history
AFTER UPDATE ON user_documents
FOR EACH ROW
BEGIN
  IF (OLD.verification_status <> NEW.verification_status)
     OR (COALESCE(OLD.verification_notes,'') <> COALESCE(NEW.verification_notes,'')) THEN
    INSERT INTO document_verification_history (
      user_document_id, old_status, new_status, changed_by, reason, created_at
    ) VALUES (
      NEW.id, OLD.verification_status, NEW.verification_status,
      NEW.verified_by, NEW.verification_notes, NOW()
    );
  END IF;
END $$
DELIMITER ;



/* ============================================================
   3) VIEWS (explicit columns; no invalid refs)
============================================================ */
DROP VIEW IF EXISTS v_users_with_primary_role;
CREATE VIEW v_users_with_primary_role AS
SELECT
  u.id,
  u.first_name,
  u.last_name,
  u.email,
  r.id            AS primary_role_id,
  r.name          AS primary_role_name,
  r.display_name  AS primary_role_display_name,
  r.level         AS primary_role_level
FROM users u
LEFT JOIN user_roles ur
  ON ur.user_id = u.id AND ur.is_primary = TRUE
LEFT JOIN roles r
  ON r.id = ur.role_id
WHERE u.deleted_at IS NULL;

DROP VIEW IF EXISTS v_active_user_sessions;
CREATE VIEW v_active_user_sessions AS
SELECT 
  s.*,
  u.first_name,
  u.last_name,
  u.email
FROM user_sessions s
JOIN users u ON s.user_id = u.id
WHERE s.is_active = TRUE
  AND (s.expires_at IS NULL OR s.expires_at > NOW())
  AND u.is_active = TRUE
  AND u.deleted_at IS NULL;

DROP VIEW IF EXISTS v_users_with_documents;
CREATE VIEW v_users_with_documents AS
SELECT 
  u.id,
  u.first_name,
  u.last_name,
  u.email,
  ud.document_number               AS primary_document_number,
  ud.formatted_number              AS primary_document_formatted,
  dt.name                          AS primary_document_type,
  dt.code                          AS primary_document_code,
  ud.verification_status           AS document_status,
  ud.expiry_date                   AS document_expiry
FROM users u
LEFT JOIN user_documents ud
       ON ud.user_id = u.id
      AND ud.is_primary = TRUE
      AND ud.deleted_at IS NULL
LEFT JOIN document_types dt
       ON dt.id = ud.document_type_id
WHERE u.deleted_at IS NULL;

DROP VIEW IF EXISTS v_expiring_documents;
CREATE VIEW v_expiring_documents AS
SELECT 
  u.first_name,
  u.last_name,
  u.email,
  ud.document_number,
  ud.formatted_number,
  dt.name AS document_type,
  ud.expiry_date,
  DATEDIFF(ud.expiry_date, CURDATE()) AS days_to_expiry
FROM user_documents ud
JOIN users u ON ud.user_id = u.id
JOIN document_types dt ON ud.document_type_id = dt.id
WHERE ud.expiry_date IS NOT NULL
  AND ud.expiry_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
  AND ud.is_active = TRUE
  AND ud.deleted_at IS NULL
  AND u.deleted_at IS NULL
ORDER BY ud.expiry_date ASC;



/* ============================================================
   4) FUNCTIONS: Cédula validation/formatting
============================================================ */
DELIMITER $$

DROP FUNCTION IF EXISTS validate_dominican_cedula $$
CREATE FUNCTION validate_dominican_cedula(cedula VARCHAR(20)) 
RETURNS BOOLEAN
DETERMINISTIC
BEGIN
  DECLARE clean_cedula VARCHAR(11);
  DECLARE check_digit INT;
  DECLARE sum_total INT DEFAULT 0;
  DECLARE i INT DEFAULT 1;
  DECLARE digit INT;
  DECLARE mul INT;

  SET clean_cedula = REPLACE(REPLACE(cedula, '-', ''), ' ', '');
  IF clean_cedula REGEXP '^[0-9]{11}$' = 0 THEN
    RETURN FALSE;
  END IF;

  SET check_digit = CAST(SUBSTRING(clean_cedula, 11, 1) AS UNSIGNED);
  WHILE i <= 10 DO
    SET digit = CAST(SUBSTRING(clean_cedula, i, 1) AS UNSIGNED);
    SET mul = IF(i % 2 = 1, 1, 2);
    SET sum_total = sum_total + IF(digit * mul > 9,
                                   ((digit * mul) % 10) + 1,
                                   digit * mul);
    SET i = i + 1;
  END WHILE;

  RETURN ((10 - (sum_total % 10)) % 10) = check_digit;
END $$

DROP FUNCTION IF EXISTS format_dominican_cedula $$
CREATE FUNCTION format_dominican_cedula(cedula VARCHAR(20)) 
RETURNS VARCHAR(13)
DETERMINISTIC
BEGIN
  DECLARE clean_cedula VARCHAR(11);
  SET clean_cedula = REPLACE(REPLACE(cedula, '-', ''), ' ', '');
  IF clean_cedula REGEXP '^[0-9]{11}$' = 0 THEN
    RETURN cedula;
  END IF;
  RETURN CONCAT(
    SUBSTRING(clean_cedula, 1, 3), '-',
    SUBSTRING(clean_cedula, 4, 7), '-',
    SUBSTRING(clean_cedula, 11, 1)
  );
END $$
DELIMITER ;



/* ============================================================
   Optional: remove helper procedures after use
   -- DROP PROCEDURE add_column_if_missing;
   -- DROP PROCEDURE add_index_if_missing;
============================================================ */

