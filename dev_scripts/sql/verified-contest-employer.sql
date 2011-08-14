-- add 'project_id' column to 'payments' table

ALTER TABLE  `payments` ADD  `project_id` INT( 11 ) NULL DEFAULT NULL;