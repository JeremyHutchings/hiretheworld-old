/** Sasan May 10 **/
ALTER TABLE `users_connections` ADD COLUMN `created` DATETIME NOT NULL  AFTER `medium` ;


/** connection pair has to look at the medium too **/
ALTER TABLE `users_connections`
DROP INDEX `connection_pair`
, ADD UNIQUE INDEX `connection_pair` (`primary_user_id` ASC, `secondary_user_id` ASC, `medium` ASC) ;

/** Change HON settings to date fields instead of boolean values **/
ALTER TABLE `dt_projects`
  CHANGE COLUMN `hot_or_not_public` `hot_or_not_public` DATETIME NULL DEFAULT NULL,
  CHANGE COLUMN `hot_or_not_friends` `hot_or_not_friends` DATETIME NULL DEFAULT NULL,
  CHANGE COLUMN `hot_or_not_designers` `hot_or_not_designers` DATETIME NULL DEFAULT NULL;

/** no other project has DJ activated **/
UPDATE dt_projects SET
  hot_or_not_public = NULL,
  hot_or_not_designers = NULL,
  hot_or_not_friends = NULL;

/** Fix DJ for nanocraft **/
UPDATE dt_projects SET
  hot_or_not_public = '2012-05-01 00:00:00',
  hot_or_not_designers = '2012-05-01 00:00:00',
  hot_or_not_friends = '2012-05-01 00:00:00'
WHERE id = 1556;