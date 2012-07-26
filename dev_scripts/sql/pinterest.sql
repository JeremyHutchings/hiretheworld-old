/**
 * Keeping track of loves for each project
 */
CREATE TABLE `projects_loves` (
  `id` INT NOT NULL AUTO_INCREMENT ,
  `project_id` INT NOT NULL COMMENT 'id from the projects table\n\n' ,
  `user` VARCHAR(45) NOT NULL COMMENT 'user can be either the SESSION_ID from the sessions table or the user_id from ther users table' ,
  `value` INT NULL DEFAULT 0,
  `date` DATETIME NULL,
  PRIMARY KEY (`id`) );

/**
 * Keep track of project views
 */
CREATE  TABLE `projects_views` (
  `project_id` INT NOT NULL COMMENT 'global project_id' ,
  `user` VARCHAR(45) NOT NULL COMMENT 'session_id or the user_id\n' ,
  `date` DATETIME NULL,
  UNIQUE INDEX `project_id,user` (`project_id` ASC, `user` ASC) );
