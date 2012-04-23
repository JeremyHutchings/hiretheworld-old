INSERT INTO `users_links` (`user_id`, `link_name`, `url`, `about_me`) VALUES (3549, 'Google+', 'https://plus.google.com/108110520114045131522', 1);

UPDATE `users_profile_sections` SET `sort_order`=2 WHERE `id`='3499' and`user_id`='3549';
UPDATE `users_profile_sections` SET `sort_order`=3 WHERE `id`='11690' and`user_id`='3549';
UPDATE `users_profile_sections` SET `sort_order`=4 WHERE `id`='19881' and`user_id`='3549';
UPDATE `users_profile_sections` SET `sort_order`=5 WHERE `id`='28072' and`user_id`='3549';

INSERT INTO `users_profile_sections` (`user_id`, `profile_section_id`, `privacy_level_id`, `sort_order`) VALUES (3549, 5, 4, 1);
