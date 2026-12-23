-- New members confirm their email before they can log in. Everyone who is already
-- registered counts as confirmed. A fresh database already has this.
-- Undo: 04_confirm_email_undo.sql

ALTER TABLE users
    ADD COLUMN email_confirmed_at DATETIME NULL AFTER email,
    ADD COLUMN confirm_string CHAR(64) NULL AFTER reset_expires_at,
    ADD COLUMN confirm_expires_at DATETIME NULL AFTER confirm_string;

UPDATE users SET email_confirmed_at = now();
