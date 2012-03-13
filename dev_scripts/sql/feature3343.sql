-- add ratio amounts for double amount verification
ALTER TABLE `payment_methods` ADD COLUMN `ratio_amt_1` DECIMAL(9,2)  DEFAULT NULL COMMENT 'if ratio_amt_1 is set, ratio_amt_2 should also be set' AFTER `verification_amount`;
ALTER TABLE `payment_methods` ADD COLUMN `ratio_amt_2` DECIMAL(9,2)  DEFAULT NULL COMMENT 'if ratio_amt_1 is set, and ratio_amt_2 is not set, the ratio verification process failed with beamstream' AFTER `ratio_amt_1`;

-- add expiry date support
ALTER TABLE `payment_methods` ADD COLUMN `expired` DATE  DEFAULT NULL COMMENT 'expired date of credit card (if applicable); this is the actual expired date, i.e. the FIRST day of the month after the expiry date printed on the credit card' AFTER `identifier`;

-- add avs_addr_match and avsPostMatch support
ALTER TABLE `payment_methods` ADD COLUMN `avs_id` CHAR(1)  DEFAULT NULL COMMENT 'avsId field in beanstream results' AFTER `geo_long`;
ALTER TABLE `payment_methods` ADD COLUMN `avs_addr_match` TINYINT(1)  DEFAULT NULL COMMENT 'avs_addr_match field in beanstream results' AFTER `avs_id`;
ALTER TABLE `payment_methods` ADD COLUMN `avs_postal_match` TINYINT(1)  DEFAULT NULL AFTER `avs_addr_match`;

-- changing comments only
ALTER TABLE `payment_methods` MODIFY COLUMN `verification_amount` DOUBLE  NOT NULL COMMENT 'total verification amount: should be the sum of ratio_amt_1 and ratio_amt_2 if both ratio amounts are charged properly';
ALTER TABLE `payment_methods` MODIFY COLUMN `tried` SMALLINT(6)  DEFAULT 0 COMMENT 'how many times verification has been tried on this payment method' AFTER ratio_amt_2;

-- add new badges for 'has current verified payment method', and 'has ever had a verified payment method'
INSERT INTO `badges` VALUES (2,'Successfully Paid','User has successfully paid someone through HiretheWorld','has-paid');
INSERT INTO `badges` VALUES (3,'Verified Payment Method','User currently has a verified payment method','verified-payment');

