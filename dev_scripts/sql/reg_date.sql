delete from users where id = 5899;
delete from users_filters where user_id = 5899;
delete from users_settings where user_id = 5899;
delete from users_types where user_id = 5899;
delete from users_profile_sections where user_id = 5899;

ALTER TABLE `users` CHANGE COLUMN `registration_date` `registration_date` DATETIME NOT NULL;