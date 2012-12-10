ALTER TABLE `users`
  ADD COLUMN `receive_promotions` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'does the user want to receive (email) promotions?' AFTER `private`;

