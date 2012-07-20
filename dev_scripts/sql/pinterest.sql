/**
 * Keeping track of loves for each project
 */
DROP TABLE IF EXISTS `projects_loves`;

CREATE TABLE `projects_loves` (
  `id` INT NOT NULL AUTO_INCREMENT ,
  `project_id` INT NOT NULL COMMENT 'id from the projects table\n\n' ,
  `user` VARCHAR(45) NOT NULL COMMENT 'user can be either the SESSION_ID from the sessions table or the user_id from ther users table' ,
  `value` INT NULL DEFAULT 0,
  `date` DATETIME NULL,
  PRIMARY KEY (`id`) );