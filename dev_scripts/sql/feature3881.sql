ALTER TABLE `payment_methods` ADD COLUMN `queued` DECIMAL(9,2)  NOT NULL DEFAULT 0 COMMENT 'queued amount to be added onto the next payment attempt after the payment method is verified' AFTER `fingerprint`,
 ADD COLUMN `queue_limit` DECIMAL(9,2)  DEFAULT NULL COMMENT 'limit to queued amount, or use global default if null' AFTER `queued`,
 ADD COLUMN `failed` INTEGER  NOT NULL DEFAULT 0 COMMENT 'how many times has this payment method failed?' AFTER `queue_limit`,
 ADD COLUMN `fail_limit` INTEGER  DEFAULT NULL COMMENT 'limit to failed count, or use global default if null' AFTER `failed`;

