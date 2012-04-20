ALTER TABLE `htw`.`users` ADD INDEX `idx_users_email_address` (`email_address`);

DROP TABLE IF EXISTS `users_email_referrals`;
CREATE TABLE `users_email_referrals` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `email_address` VARCHAR(120) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_email` (`user_id`,`email_address`)
) ENGINE=MYISAM AUTO_INCREMENT=604 DEFAULT CHARSET=utf8;

DROP TABLE IF EXISTS `users_referral_connections`;
CREATE TABLE `users_referral_connections` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `inviter_id` INT(11) NOT NULL,
  `invitee_id` INT(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invite_pair` (`inviter_id`,`invitee_id`)
) ENGINE=MYISAM AUTO_INCREMENT=604 DEFAULT CHARSET=utf8;

DROP TABLE IF EXISTS `users_connections`;
CREATE TABLE `users_connections` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `primary_user_id` INT(11) NOT NULL,
  `secondary_user_id` INT(11) NOT NULL,
  `medium` SMALLINT(6),
  PRIMARY KEY (`id`),
  UNIQUE KEY `connection_pair` (`primary_user_id`,`secondary_user_id`)
) ENGINE=MYISAM AUTO_INCREMENT=604 DEFAULT CHARSET=utf8;
