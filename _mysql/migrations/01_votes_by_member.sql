-- Votes point to a member's id instead of a first name, each member has at most one
-- vote, and names can be written in any alphabet. A fresh database already has this.
-- Undo: 01_votes_by_member_undo.sql

ALTER TABLE users CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
ALTER TABLE user_counter CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;

ALTER TABLE user_counter ADD COLUMN liked_user_id INT UNSIGNED NULL AFTER id;

-- With two members of the same name nobody can tell who was meant; the older one keeps the vote
UPDATE user_counter
SET liked_user_id = (SELECT MIN(users.id) FROM users WHERE users.firstName = user_counter.user_liked);

-- Votes for members who no longer exist, and all but the latest vote of each voter
DELETE FROM user_counter WHERE liked_user_id IS NULL;
DELETE older FROM user_counter older
JOIN user_counter newer ON newer.user_id = older.user_id AND newer.id > older.id;

ALTER TABLE user_counter
    DROP FOREIGN KEY user_counter_ibfk_1,
    DROP KEY user_id,
    DROP COLUMN user_liked,
    MODIFY liked_user_id INT UNSIGNED NOT NULL;

ALTER TABLE user_counter
    ADD UNIQUE KEY user_counter_user_id_unique (user_id),
    ADD KEY user_counter_liked_user_id_index (liked_user_id),
    ADD CONSTRAINT user_counter_user_id_foreign
        FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    ADD CONSTRAINT user_counter_liked_user_id_foreign
        FOREIGN KEY (liked_user_id) REFERENCES users (id) ON DELETE CASCADE;
