ALTER TABLE users_email_referrals ADD message_id INT(11) DEFAULT NULL;

CREATE TABLE `users_referral_messages` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `message` VARCHAR(1500),
  PRIMARY KEY (`id`)
  );