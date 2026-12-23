-- Undo 02_account_safety.sql. Reset links that are waiting to be used stop working.
-- The login_attempts table is left in place: the older code ignores it.

UPDATE users SET reset_string = NULL;
ALTER TABLE users
    DROP KEY users_email_unique,
    DROP COLUMN reset_expires_at,
    MODIFY reset_string VARCHAR(55) NULL;
