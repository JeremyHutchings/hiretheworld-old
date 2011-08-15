DROP TABLE IF EXISTS `projects_payment_methods`;
CREATE TABLE `projects_payment_methods`(     `id` INT NOT NULL AUTO_INCREMENT ,     `project_id` INT NOT NULL ,     `payment_method_id` INT NOT NULL ,     PRIMARY KEY (`id`)  );
ALTER TABLE `payments` DROP COLUMN `project_id`;
