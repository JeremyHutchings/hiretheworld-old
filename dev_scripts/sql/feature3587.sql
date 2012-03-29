ALTER TABLE `ledger` ADD COLUMN `x_user_id` INTEGER  DEFAULT NULL COMMENT 'partially joined user id: the user id of the other half of the transaction' AFTER `project_id`,
 ADD COLUMN `x_project_id` BIGINT(20)  DEFAULT NULL COMMENT 'partially joined project id: the project id of the other half of the transaction' AFTER `x_user_id`,
 ADD CONSTRAINT `ledger_x_project_id` FOREIGN KEY `ledger_x_project_id` (`x_project_id`)
    REFERENCES `projects` (`project_id`)
    ON DELETE SET NULL
    ON UPDATE CASCADE;

-- patch table
UPDATE `ledger` AS s INNER JOIN `ledger` AS t ON s.transaction_id = t.transaction_id SET s.x_user_id = t.user_id, s.x_project_id = t.project_id WHERE s.id != t.id;

