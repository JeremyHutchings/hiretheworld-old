ALTER TABLE `payment_methods` ADD COLUMN `fingerprint` CHAR(32)  DEFAULT NULL COMMENT 'store md5(cc number + expiry), where both cc number and expiry are strings' AFTER `avs_postal_match`;
