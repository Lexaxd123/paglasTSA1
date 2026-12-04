-- ------------------------------------------------------------------
-- Tasks for Today - TSA2 upgrade script
-- Run this ONCE on a database that already has the TSA1 tables.
-- It keeps every existing row. Fresh installs import tasks_db.sql instead.
--
-- 1) users.password   : holds a password_hash() value, never plain text
-- 2) the demo user gets a bcrypt hash of the demo password (see README.md)
-- 3) tasks.is_archived: 0 = active, 1 = archived ("deleted")
-- Same result as: php spark migrate && php spark db:seed UserSeeder
-- ------------------------------------------------------------------
ALTER TABLE users
    ADD COLUMN password VARCHAR(255) NULL AFTER created_at;

UPDATE users SET password = '$2y$10$867SaJlKOtf8k4jhvcs3PuvM8Hx7hG4K6Q8YG27WHXyIDFR4XC89S' WHERE password IS NULL;

ALTER TABLE tasks
    ADD COLUMN is_archived TINYINT(1) NOT NULL DEFAULT 0 AFTER created_at;
