ALTER TABLE `payment_methods` ADD COLUMN `verification_ratio` DOUBLE  DEFAULT NULL COMMENT 'if the verification ratio is used, this will always be <= 0.5 because it will be the smaller number / verification_amount' AFTER `verification_amount`;

