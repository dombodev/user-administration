-- Undo 04_confirm_email.sql. Members who never confirmed can log in afterwards.

ALTER TABLE users
    DROP COLUMN email_confirmed_at,
    DROP COLUMN confirm_string,
    DROP COLUMN confirm_expires_at;
