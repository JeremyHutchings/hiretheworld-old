-- transitional column for payments table
ALTER TABLE `payments` ADD COLUMN `in_ledger` TINYINT(1)  DEFAULT 0 AFTER `subtype`;

