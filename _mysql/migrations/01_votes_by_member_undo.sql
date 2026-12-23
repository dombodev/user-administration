-- Undo 01_votes_by_member.sql. The tables stay utf8mb4: going back to latin1 would
-- destroy names that latin1 can't hold.

ALTER TABLE user_counter
    DROP FOREIGN KEY user_counter_user_id_foreign,
    DROP FOREIGN KEY user_counter_liked_user_id_foreign,
    ADD COLUMN user_liked VARCHAR(40) NULL AFTER id;

UPDATE user_counter
SET user_liked = (SELECT users.firstName FROM users WHERE users.id = user_counter.liked_user_id);

ALTER TABLE user_counter
    DROP KEY user_counter_user_id_unique,
    DROP KEY user_counter_liked_user_id_index,
    DROP COLUMN liked_user_id,
    MODIFY user_liked VARCHAR(40) NOT NULL,
    ADD KEY user_id (user_id),
    ADD CONSTRAINT user_counter_ibfk_1 FOREIGN KEY (user_id) REFERENCES users (id)
        ON DELETE RESTRICT ON UPDATE RESTRICT;
