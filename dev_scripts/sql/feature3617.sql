ALTER TABLE `payment_methods` ADD COLUMN `fingerprint` CHAR(6)  DEFAULT NULL COMMENT 'store truncated sha1(sha1(cc number + cvd + expiry)), where all terms are strings' AFTER `avs_postal_match`;
