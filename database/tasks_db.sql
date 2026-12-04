-- ------------------------------------------------------------------
-- Tasks for Today Management System - Database export (IT0049 TSA2)
-- Engine: MySQL 8 / MariaDB 10.x
--
-- Local (XAMPP / Laragon): run the whole file as-is.
-- Shared hosting (InfinityFree, etc.): the host creates the database
-- for you, so DELETE the CREATE DATABASE and USE lines, select your
-- database in phpMyAdmin, then import this file.
--
-- Sample task dates are written relative to TODAY IN MANILA (UTC+8),
-- the same timezone the app uses (app/Config/App.php), so the Welcome
-- page always has "today" tasks on the day you import the file.
-- Plain @today is not used because shared hosts often run MySQL in a US
-- timezone, which can be a day behind the Philippines.
-- ------------------------------------------------------------------

CREATE DATABASE IF NOT EXISTS tasks_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE tasks_db;

DROP TABLE IF EXISTS tasks;
DROP TABLE IF EXISTS users;

-- ------------------------------------------------------------------
-- Table: tasks  (TSA1 schema + TSA2 is_archived)
-- ------------------------------------------------------------------
CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    task_date DATE NOT NULL,
    created_at DATETIME NOT NULL,
    is_archived TINYINT(1) NOT NULL DEFAULT 0      -- TSA2: 1 = "deleted" (soft delete)
);

-- ------------------------------------------------------------------
-- Table: users  (TSA1 schema + TSA2 password)
-- ------------------------------------------------------------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at DATETIME NOT NULL,
    password VARCHAR(255) NULL                     -- TSA2: password_hash() value, never plain text
);

-- ------------------------------------------------------------------
-- Sample data: 10 tasks over 4 dates (yesterday, today, tomorrow, +3 days)
-- ------------------------------------------------------------------
SET @now   = UTC_TIMESTAMP() + INTERVAL 8 HOUR;   -- current time in Manila (UTC+8)
SET @today = DATE(@now);

INSERT INTO tasks (title, status, task_date, created_at) VALUES
    ('Submit IT0049 TSA1 repository link',          'done',        @today - INTERVAL 1 DAY, @now - INTERVAL 2 DAY),
    ('Review Module 2 notes on Query Builder',      'done',        @today - INTERVAL 1 DAY, @now - INTERVAL 2 DAY),
    ('Team stand-up meeting at 9:00 AM',            'done',        @today,                  @now - INTERVAL 1 DAY),
    ('Fix the date filter on the Welcome page',     'in_progress', @today,                  @now - INTERVAL 1 DAY),
    ('Back up the tasks_db database',               'pending',     @today,                  @now - INTERVAL 1 DAY),
    ('Reply to client e-mail about the deadline',   'pending',     @today,                  @now - INTERVAL 1 DAY),
    ('Prepare slides for Friday presentation',      'pending',     @today + INTERVAL 1 DAY, @now),
    ('Update README setup instructions',            'pending',     @today + INTERVAL 1 DAY, @now),
    ('Test login and logout on the hosted site',    'pending',     @today + INTERVAL 3 DAY, @now),
    ('Plan next sprint tasks',                      'pending',     @today + INTERVAL 3 DAY, @now);

-- Exactly one demo user. The password column holds a bcrypt hash of the
-- demo password listed in README.md; the plain password is never stored.
INSERT INTO users (username, full_name, email, created_at, password) VALUES
    ('morris.paglas', 'Datu Morris Alhamsa Paglas', 'morris.paglas@example.com', @now, '$2y$10$867SaJlKOtf8k4jhvcs3PuvM8Hx7hG4K6Q8YG27WHXyIDFR4XC89S');
