ALTER TABLE `users_promo_codes`     ADD COLUMN `id` INT NOT NULL AUTO_INCREMENT FIRST,    ADD PRIMARY KEY(`id`);
UPDATE `payments` SET `source_id` = 2 WHERE id = 1205;
UPDATE `payments` SET `source_id` = 3 WHERE id = 1206;
