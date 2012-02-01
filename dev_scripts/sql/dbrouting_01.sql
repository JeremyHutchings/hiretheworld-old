ALTER TABLE `routes` ADD COLUMN `auto` INTEGER DEFAULT 0 COMMENT 'should be non-zero and set to the generator id if the rule was automatically generated' AFTER `access_time`;
