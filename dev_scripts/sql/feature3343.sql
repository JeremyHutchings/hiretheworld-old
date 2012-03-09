ALTER TABLE `payment_methods` ADD COLUMN `ratio_amt_1` DECIMAL(9,2)  DEFAULT NULL COMMENT 'if ratio_amt_1 is set, ratio_amt_2 should also be set' AFTER `verification_amount`;
ALTER TABLE `payment_methods` ADD COLUMN `ratio_amt_2` DECIMAL(9,2)  DEFAULT NULL COMMENT 'if ratio_amt_1 is set, and ratio_amt_2 is not set, the ratio verification process failed with beamstream' AFTER `ratio_amt_1`;

