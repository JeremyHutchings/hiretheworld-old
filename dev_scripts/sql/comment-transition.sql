-- sql to be run as part of the instant chat project

-- remove onchange current_timestamp from comments.date
ALTER TABLE `comments` CHANGE COLUMN `date` `date` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP;

-- use current_timestamp as default for files.date
ALTER TABLE `files` CHANGE COLUMN `date` `date` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP;

