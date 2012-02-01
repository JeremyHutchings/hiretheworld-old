ALTER TABLE `routes` ADD COLUMN `auto` int(11) NOT NULL DEFAULT 0 COMMENT 'should be non-zero and set to the generator id if the rule was automatically generated' AFTER `access_time`;

UPDATE routes SET access_count=0, access_time=null;
