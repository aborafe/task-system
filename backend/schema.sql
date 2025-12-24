/* =========================================================
   Create Database
   ========================================================= */

CREATE DATABASE IF NOT EXISTS task_system
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE task_system;

/* =========================================================
   Basic Settings
   ========================================================= */

SET NAMES utf8mb4;
SET time_zone = '+00:00';

/* =========================================================
   Clean old tables (safe)
   ========================================================= */

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS tasks;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

/* =========================================================
   USERS TABLE
   ========================================================= */

CREATE TABLE users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,

  role ENUM('ADMIN','LEADER','USER') NOT NULL,
  manager_id BIGINT UNSIGNED NULL,

  root_admin_id BIGINT UNSIGNED NOT NULL DEFAULT 0,

  is_active TINYINT(1) NOT NULL DEFAULT 1,

  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  INDEX idx_users_manager (manager_id),
  INDEX idx_users_root (root_admin_id),
  INDEX idx_users_role (role),

  CONSTRAINT fk_users_manager
    FOREIGN KEY (manager_id) REFERENCES users(id)
    ON DELETE SET NULL,

  CONSTRAINT fk_users_root_admin
    FOREIGN KEY (root_admin_id) REFERENCES users(id)
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/* =========================================================
   TASKS TABLE
   ========================================================= */

CREATE TABLE tasks (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

  created_by BIGINT UNSIGNED NOT NULL,
  assigned_to BIGINT UNSIGNED NULL,

  title VARCHAR(200) NOT NULL,
  details TEXT NOT NULL,

  due_at DATETIME NULL,

  visibility ENUM('PRIVATE','PUBLIC') NOT NULL DEFAULT 'PRIVATE',
  status ENUM('PENDING','COMPLETED') NOT NULL DEFAULT 'PENDING',

  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  INDEX idx_tasks_created_by (created_by),
  INDEX idx_tasks_assigned_to (assigned_to),
  INDEX idx_tasks_due_at (due_at),
  INDEX idx_tasks_visibility (visibility),
  INDEX idx_tasks_status (status),

  CONSTRAINT fk_tasks_created_by
    FOREIGN KEY (created_by) REFERENCES users(id)
    ON DELETE RESTRICT,

  CONSTRAINT fk_tasks_assigned_to
    FOREIGN KEY (assigned_to) REFERENCES users(id)
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/* =========================================================
   NOTIFICATIONS TABLE
   ========================================================= */

CREATE TABLE notifications (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

  user_id BIGINT UNSIGNED NOT NULL,
  task_id BIGINT UNSIGNED NOT NULL,

  is_read TINYINT(1) NOT NULL DEFAULT 0,
  read_at DATETIME NULL,

  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

  INDEX idx_notif_user (user_id, is_read, created_at),

  CONSTRAINT fk_notif_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE,

  CONSTRAINT fk_notif_task
    FOREIGN KEY (task_id) REFERENCES tasks(id)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/* =========================================================
   TRIGGERS
   ========================================================= */

DELIMITER $$

/* -------- Users hierarchy + root_admin_id -------- */

CREATE TRIGGER trg_users_before_insert
BEFORE INSERT ON users
FOR EACH ROW
BEGIN
  DECLARE mgr_role ENUM('ADMIN','LEADER','USER');
  DECLARE mgr_root BIGINT UNSIGNED;

  IF NEW.role = 'ADMIN' THEN
    IF NEW.manager_id IS NOT NULL THEN
      SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'ADMIN must have NULL manager_id';
    END IF;
    SET NEW.root_admin_id = 0;
  ELSE
    IF NEW.manager_id IS NULL THEN
      SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'LEADER/USER must have manager_id';
    END IF;

    SELECT role, root_admin_id
      INTO mgr_role, mgr_root
    FROM users
    WHERE id = NEW.manager_id;

    IF mgr_role IS NULL THEN
      SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'manager_id not found';
    END IF;

    IF NEW.role = 'LEADER' AND mgr_role <> 'ADMIN' THEN
      SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'LEADER manager must be ADMIN';
    END IF;

    IF NEW.role = 'USER' AND mgr_role <> 'LEADER' THEN
      SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'USER manager must be LEADER';
    END IF;

    SET NEW.root_admin_id = mgr_root;
    IF NEW.root_admin_id = 0 THEN
      SET NEW.root_admin_id = NEW.manager_id;
    END IF;
  END IF;
END$$

CREATE TRIGGER trg_users_after_insert
AFTER INSERT ON users
FOR EACH ROW
BEGIN
  IF NEW.role = 'ADMIN' THEN
    UPDATE users SET root_admin_id = NEW.id WHERE id = NEW.id;
  END IF;
END$$

/* -------- Lock tasks after due_at -------- */

CREATE TRIGGER trg_tasks_lock_after_due_update
BEFORE UPDATE ON tasks
FOR EACH ROW
BEGIN
  IF OLD.due_at IS NOT NULL AND NOW() >= OLD.due_at THEN
    SIGNAL SQLSTATE '45000'
      SET MESSAGE_TEXT = 'Task locked: due date has passed';
  END IF;
END$$

CREATE TRIGGER trg_tasks_lock_after_due_delete
BEFORE DELETE ON tasks
FOR EACH ROW
BEGIN
  IF OLD.due_at IS NOT NULL AND NOW() >= OLD.due_at THEN
    SIGNAL SQLSTATE '45000'
      SET MESSAGE_TEXT = 'Task locked: due date has passed';
  END IF;
END$$

/* -------- Notifications on assignment -------- */

CREATE TRIGGER trg_tasks_notify_after_insert
AFTER INSERT ON tasks
FOR EACH ROW
BEGIN
  IF NEW.assigned_to IS NOT NULL THEN
    INSERT INTO notifications (user_id, task_id)
    VALUES (NEW.assigned_to, NEW.id);
  END IF;
END$$

CREATE TRIGGER trg_tasks_notify_after_update
AFTER UPDATE ON tasks
FOR EACH ROW
BEGIN
  IF NEW.assigned_to IS NOT NULL
     AND (OLD.assigned_to IS NULL OR OLD.assigned_to <> NEW.assigned_to) THEN
    INSERT INTO notifications (user_id, task_id)
    VALUES (NEW.assigned_to, NEW.id);
  END IF;
END$$

DELIMITER ;
