UPDATE users SET notifications = REPLACE(users.notifications, '34|','');
UPDATE users SET notifications = REPLACE(users.notifications, '34_1|','');
UPDATE users SET notifications = REPLACE(users.notifications, '34_2|','');
UPDATE users SET notifications = REPLACE(users.notifications, '34_3|','');
UPDATE users SET notifications = REPLACE(users.notifications, '34_4|','');
UPDATE users SET notifications = REPLACE(users.notifications, '34_5|','');
UPDATE users SET notifications = REPLACE(users.notifications, '34_6|','');
UPDATE users SET notifications = REPLACE(users.notifications, '34_7|','');

-- Make sure all empty extensions are set to NULL
UPDATE dt_entries SET extension = NULL WHERE extension = '';

-- Remove entries that don't have a project associated with them

DELETE FROM dt_entries WHERE project_id = 0;
