-- One account per email, reset links that expire, and a record of failed attempts.
-- A fresh database already has this. Undo: 02_account_safety_undo.sql
--
-- It stops at the first statement if two accounts share an email. Find them with:
--   SELECT email, COUNT(*) FROM users GROUP BY email HAVING COUNT(*) > 1;

ALTER TABLE users ADD UNIQUE KEY users_email_unique (email);

-- Links sent before this change stop working: only a hash of the token is stored from now on
UPDATE users SET reset_string = NULL;
ALTER TABLE users
    MODIFY reset_string CHAR(64) NULL,
    ADD COLUMN reset_expires_at DATETIME NULL AFTER reset_string;

-- attempt_key is a hash of the action, the email and the visitor's address, so neither can
-- be read from the table; the app deletes rows older than a day
CREATE TABLE IF NOT EXISTS login_attempts (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    attempt_key CHAR(64) NOT NULL,
    created_at DATETIME NOT NULL,
    KEY login_attempts_key_created_index (attempt_key, created_at),
    KEY login_attempts_created_index (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
