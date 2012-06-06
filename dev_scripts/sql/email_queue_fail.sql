ALTER TABLE `email_queue` ADD COLUMN `failed` INTEGER  NOT NULL DEFAULT 0 AFTER `in_process`;
