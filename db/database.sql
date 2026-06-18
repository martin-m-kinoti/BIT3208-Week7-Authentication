CREATE DATABASE IF NOT EXISTS `bit3208_week6`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `bit3208_week6`;

-- Users table
CREATE TABLE IF NOT EXISTS `users` (
  `id`            INT          NOT NULL AUTO_INCREMENT,
  `username`      VARCHAR(50)  NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Students table
CREATE TABLE IF NOT EXISTS `students` (
  `id`            INT          NOT NULL AUTO_INCREMENT,
  `student_id`    VARCHAR(20)  NOT NULL,
  `first_name`    VARCHAR(50)  NOT NULL,
  `last_name`     VARCHAR(50)  NOT NULL,
  `email`         VARCHAR(100) NOT NULL,
  `phone`         VARCHAR(20)      NULL DEFAULT NULL,
  `course`        VARCHAR(150) NOT NULL,
  `year_of_study` TINYINT      NOT NULL,
  `created_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_student_id` (`student_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample data
INSERT INTO `students` (`student_id`, `first_name`, `last_name`, `email`, `phone`, `course`, `year_of_study`) VALUES
('STU001', 'Alice',  'Kamau',   'alice@example.com',  '0712345678', 'BSc Computer Science', 2),
('STU002', 'Brian',  'Otieno',  'brian@example.com',  '0723456789', 'BEd Mathematics',      3),
('STU003', 'Carol',  'Wambui',  'carol@example.com',  '0734567890', 'BCom Accounting',      1),
('STU004', 'David',  'Kiprop',  'david@example.com',  NULL,         'BSc Nursing',          4),
('STU005', 'Esther', 'Achieng', 'esther@example.com', '0756789012', 'BA Communication',     2);

-- Books table
CREATE TABLE IF NOT EXISTS `books` (
  `id`         INT          NOT NULL AUTO_INCREMENT,
  `book_id`    VARCHAR(20)  NOT NULL,
  `title`      VARCHAR(200) NOT NULL,
  `author`     VARCHAR(100) NOT NULL,
  `category`   VARCHAR(50)  NOT NULL,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_book_id` (`book_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample data
INSERT INTO `books` (`book_id`, `title`, `author`, `category`) VALUES
('BK001', 'Introduction to Algorithms',           'Thomas H. Cormen',   'Technology'),
('BK002', 'To Kill a Mockingbird',                'Harper Lee',          'Fiction'),
('BK003', 'Sapiens: A Brief History of Humankind','Yuval Noah Harari',   'History'),
('BK004', 'A Brief History of Time',              'Stephen Hawking',     'Science'),
('BK005', 'The Great Gatsby',                     'F. Scott Fitzgerald', 'Fiction');

-- Employees table
CREATE TABLE IF NOT EXISTS `employees` (
  `id`         INT            NOT NULL AUTO_INCREMENT,
  `emp_id`     VARCHAR(20)    NOT NULL,
  `first_name` VARCHAR(50)    NOT NULL,
  `last_name`  VARCHAR(50)    NOT NULL,
  `email`      VARCHAR(100)   NOT NULL,
  `phone`      VARCHAR(20)        NULL DEFAULT NULL,
  `department` VARCHAR(100)   NOT NULL,
  `position`   VARCHAR(100)   NOT NULL,
  `salary`     DECIMAL(12,2)      NULL DEFAULT NULL,
  `created_at` TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_emp_id` (`emp_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample data
INSERT INTO `employees` (`emp_id`, `first_name`, `last_name`, `email`, `phone`, `department`, `position`, `salary`) VALUES
('EMP001', 'James',  'Mwangi',  'james@company.co.ke',  '0745678901', 'Information Technology', 'Software Engineer', 95000.00),
('EMP002', 'Fatuma', 'Hassan',  'fatuma@company.co.ke', '0756789012', 'Finance',                'Accountant',        78000.00),
('EMP003', 'Peter',  'Njoroge', 'peter@company.co.ke',  '0767890123', 'Human Resources',        'HR Manager',       105000.00),
('EMP004', 'Grace',  'Mutua',   'grace@company.co.ke',  NULL,         'Marketing',              'Marketing Lead',    88000.00),
('EMP005', 'Samuel', 'Odhiambo','samuel@company.co.ke', '0789012345', 'Operations',             'Operations Manager',112000.00);