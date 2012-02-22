/**
 * Add Parent_id and thread_id to comments, to keep track of replies and comment threads
 * @integer
 * @default NULL
 */
ALTER TABLE `comments` add column `thread_id` INT(11) NULL DEFAULT NULL AFTER `id` ;
ALTER TABLE `comments` ADD COLUMN `parent_id` INT(11) NULL DEFAULT NULL  AFTER `thread_id`;


/**
 * Comments table for job postings
 */
CREATE  TABLE `fr_job_comments` (
  `id` INT(11) NOT NULL AUTO_INCREMENT ,
  `comment_id` INT(11) NOT NULL ,
  `job_id` INT(11) NOT NULL ,
  `anonymous` INT(2) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`) );