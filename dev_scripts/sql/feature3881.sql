ALTER TABLE `payment_methods` ADD COLUMN `queued` DECIMAL(9,2)  NOT NULL DEFAULT 0 COMMENT 'queued amount to be added onto the next payment attempt after the payment method is verified' AFTER `fingerprint`,
 ADD COLUMN `queue_limit` DECIMAL(9,2)  DEFAULT NULL COMMENT 'limit to queued amount, or use global default if null' AFTER `queued`,
 ADD COLUMN `failed` INTEGER  NOT NULL DEFAULT 0 COMMENT 'how many times has this payment method failed?' AFTER `queue_limit`,
 ADD COLUMN `fail_limit` INTEGER  DEFAULT NULL COMMENT 'limit to failed count, or use global default if null' AFTER `failed`;

CREATE TABLE `payment_method_tries` (
  `id` INTEGER  NOT NULL AUTO_INCREMENT,
  `modified` DATETIME  NOT NULL COMMENT 'attempt times',
  `payment_method_id` INTEGER  NOT NULL COMMENT 'payment method id of attempt',
  `ratio_amt_1` DECIMAL(9,2)  NOT NULL COMMENT 'ratio amount 1',
  `ratio_amt_2` DECIMAL(9,2)  NOT NULL COMMENT 'ratio amount 2',
  PRIMARY KEY (`id`)
)
ENGINE = MyISAM
COMMENT = 'payment verification attempts';

ALTER TABLE `payment_method_tries` ADD INDEX `payment_method_id`(`payment_method_id`);
