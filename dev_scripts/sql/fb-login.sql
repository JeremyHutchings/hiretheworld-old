ALTER TABLE users ADD COLUMN fb_id BIGINT NULL AFTER id;
CREATE TABLE `security_questions`(     `id` INT NOT NULL AUTO_INCREMENT ,     `user_id` INT NOT NULL ,     `question` VARCHAR(500) NOT NULL ,     `answer` VARCHAR(500) NOT NULL ,     `deleted` TINYINT NOT NULL DEFAULT '0' ,     `date` DATETIME NOT NULL ,     PRIMARY KEY (`id`)  );
