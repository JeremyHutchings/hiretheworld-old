ALTER TABLE `skills_and_subcategories` CONVERT TO CHARACTER SET utf8 COLLATE utf8_general_ci;
ALTER TABLE `portfolio_comments` CONVERT TO CHARACTER SET utf8 COLLATE utf8_general_ci;
ALTER TABLE `portfolio_sections` CONVERT TO CHARACTER SET utf8 COLLATE utf8_general_ci;
ALTER TABLE `portfolio_sets` CONVERT TO CHARACTER SET utf8 COLLATE utf8_general_ci;
ALTER TABLE `portfolio_skills` CONVERT TO CHARACTER SET utf8 COLLATE utf8_general_ci;
ALTER TABLE `privacy_level` CONVERT TO CHARACTER SET utf8 COLLATE utf8_general_ci;
ALTER TABLE `users_profile_sections` CONVERT TO CHARACTER SET utf8 COLLATE utf8_general_ci;

DROP TABLE IF EXISTS `files_patch`;
DROP TABLE IF EXISTS `files_temp`;