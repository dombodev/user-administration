-- Undo 03_admin_role.sql. Who was an administrator is forgotten.

ALTER TABLE users DROP COLUMN is_admin;
