ALTER TABLE `users` ADD COLUMN `exclude_from_analytics` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Should this user be exluded fom Analytics reporting (KISSMetrics, Google Analytics, etc)?'  AFTER `banned`;

-- Exclude naughty people
update `users` set `exclude_from_analytics` = 1 where banned = 1;

-- Exclude us
update `users` set `exclude_from_analytics` = 1 where email_address like '%hiretheworld.com';
update `users` set `exclude_from_analytics` = 1 where email_address like '%mailinator.com';

update `users` set `exclude_from_analytics` = 1 where user_name in ('workoholic');

-- Re-include a couple of mailinator addresses that might be legit.
update `users` set `exclude_from_analytics` = 0 where user_name in ('JohnnySpice', 'lazer', 'jojo');
