-- ==============================================================
-- Student Clearance Management System - Database Schema
-- Import this file in phpMyAdmin (or run via MySQL CLI) FIRST.
-- ==============================================================

DROP DATABASE IF EXISTS `clearance_db`;
CREATE DATABASE `clearance_db`;
USE `clearance_db`;


CREATE TABLE `users` (
  `user_id` INT NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('student','admin') NOT NULL DEFAULT 'student',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `ux_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Application users (students, admins)';


CREATE TABLE `students` (
  `student_id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `matric_no` VARCHAR(50) NOT NULL,
  `department` VARCHAR(100) DEFAULT NULL,
  `level` VARCHAR(50) DEFAULT NULL,
  PRIMARY KEY (`student_id`),
  UNIQUE KEY `ux_students_user` (`user_id`),
  UNIQUE KEY `ux_students_matric` (`matric_no`),
  KEY `fk_students_user_idx` (`user_id`),
  CONSTRAINT `fk_students_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Student profiles linked to users';


CREATE TABLE `clearance_requests` (
  `request_id` INT NOT NULL AUTO_INCREMENT,
  `student_id` INT NOT NULL,
  `clearance_id` VARCHAR(50) NOT NULL,
  `session` VARCHAR(50) DEFAULT NULL,
  `status` VARCHAR(50) NOT NULL DEFAULT 'Pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`request_id`),
  UNIQUE KEY `ux_clearance_requests_clearance_id` (`clearance_id`),
  KEY `fk_clearance_requests_student_idx` (`student_id`),
  CONSTRAINT `fk_clearance_requests_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Clearance requests created by students';


CREATE TABLE `clearance_units` (
  `unit_id` INT NOT NULL AUTO_INCREMENT,
  `request_id` INT NOT NULL,
  `unit_name` VARCHAR(100) NOT NULL,
  `unit_status` VARCHAR(50) NOT NULL DEFAULT 'Pending',
  `remark` TEXT DEFAULT NULL,
  PRIMARY KEY (`unit_id`),
  KEY `fk_clearance_units_request_idx` (`request_id`),
  CONSTRAINT `fk_clearance_units_request` FOREIGN KEY (`request_id`) REFERENCES `clearance_requests` (`request_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Per-request clearance units (e.g., library, department)';


CREATE TABLE `admin_users` (
  `admin_id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `admin_level` VARCHAR(50) DEFAULT NULL,
  PRIMARY KEY (`admin_id`),
  UNIQUE KEY `ux_admins_user` (`user_id`),
  KEY `fk_admins_user_idx` (`user_id`),
  CONSTRAINT `fk_admins_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Admin accounts with elevated privileges';


CREATE TABLE `approvals` (
  `approval_id` INT NOT NULL AUTO_INCREMENT,
  `request_id` INT NOT NULL,
  `admin_id` INT NOT NULL,
  `action` VARCHAR(50) DEFAULT NULL,
  `note` TEXT DEFAULT NULL,
  `date` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`approval_id`),
  KEY `fk_approvals_request_idx` (`request_id`),
  KEY `fk_approvals_admin_idx` (`admin_id`),
  CONSTRAINT `fk_approvals_request` FOREIGN KEY (`request_id`) REFERENCES `clearance_requests` (`request_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_approvals_admin` FOREIGN KEY (`admin_id`) REFERENCES `admin_users` (`admin_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Approval actions by admins per request';


CREATE TABLE `activity_logs` (
  `log_id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT DEFAULT NULL,
  `action` TEXT NOT NULL,
  `timestamp` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`log_id`),
  KEY `fk_activity_logs_user_idx` (`user_id`),
  CONSTRAINT `fk_activity_logs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Audit log of user actions';

-- ==============================================================
-- Seed an admin account so you can log in immediately.
-- Email: admin@clearance.edu | Password: Admin@123
-- (hash below is password_hash('Admin@123', PASSWORD_BCRYPT))
-- ==============================================================
INSERT INTO `users` (`full_name`, `email`, `password`, `role`)
VALUES ('System Administrator', 'admin@clearance.edu',
'$2b$10$VYSjsvo24E2ZPG7QaI96w.qDzTSi/OLrLSlap4ujEZzVDCbKNG1zm', 'admin');

INSERT INTO `admin_users` (`user_id`, `admin_level`)
VALUES (LAST_INSERT_ID(), 'super');
