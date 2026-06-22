-- ============================================================
-- BIT3208 Week 7: Authentication Systems
-- Database Script
-- ============================================================

CREATE DATABASE IF NOT EXISTS bit3208_auth
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE bit3208_auth;

-- ============================================================
-- TASK 1: Student Portal
-- ============================================================
CREATE TABLE IF NOT EXISTS students (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    student_id VARCHAR(20)  UNIQUE,
    course     VARCHAR(100) DEFAULT NULL,
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- TASK 2: Employee Portal
-- ============================================================
CREATE TABLE IF NOT EXISTS employees (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    department VARCHAR(100) NOT NULL,
    position   VARCHAR(100) DEFAULT NULL,
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- TASK 3: Multi-User Authentication (Roles)
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    role       ENUM('student','lecturer','admin') NOT NULL DEFAULT 'student',
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- NOTE: Run setup.php to create the admin seed user.
-- Admin credentials: admin@bit3208.ac.ke / Admin@1234
