ALTER TABLE `skills` ADD COLUMN `description` TEXT NULL  AFTER `category_id`;
ALTER TABLE `categories` ADD COLUMN `description` TEXT NULL  AFTER `name`;


-- Tidy up skills

-- Add categories for some skills
-- Put Corel, InDesign into Design/Graphics
update skills set category = 13 where in in (161, 131, 1192);
-- Put Dreamweaver into Software & Web Development
update skills set category = 1 where in in (993);


-- Consolidate Creative Suite
update users_skills set skill_id = 1192 where skill_id in (1089, 1129, 1441);
delete from skills where id in (1089, 1129, 1441);

-- Consolidate CorelDraw
update users_skills set skill_id = 161 where skill_id in (169, 1012, 1436);
delete from skills where id in (169, 1012, 1436);

-- Consolidate Dreamweaver
update users_skills set skill_id = 993 where skill_id in (1151, 1308);
delete from skills where id in (1151, 1308);

-- Consolidate Excel
update users_skills set skill_id = 388 where skill_id in (1344, 1175);
delete from skills where id in (1344, 1175);
-- Consolidate Word
update users_skills set skill_id = 1423 where skill_id in (1345);
delete from skills where id in (1345);