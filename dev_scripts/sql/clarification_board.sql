/**
 * Add Parent_id to comments, to keep track of replies
 * @integer
 * @default NULL
 */
ALTER TABLE `htw`.`comments` ADD COLUMN `parent_id` INT(11) NULL DEFAULT NULL  AFTER `id`;

/**
 * Comments table for job postings
 */
CREATE  TABLE `htw`.`fr_job_comments` (
  `id` INT(11) NOT NULL AUTO_INCREMENT ,
  `comment_id` INT(11) NOT NULL ,
  `job_id` INT(11) NOT NULL ,
  `anonymous` INT(2) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`) );