-- Members can be administrators. The original "Admin" account becomes the first one; for
-- another account change the email below. A fresh database already has this.
-- Undo: 03_admin_role_undo.sql

ALTER TABLE users ADD COLUMN is_admin TINYINT UNSIGNED NOT NULL DEFAULT 0 AFTER password;

UPDATE users SET is_admin = 1 WHERE email = 'admin@gmail.com';
