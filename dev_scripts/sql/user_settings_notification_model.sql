CREATE TABLE users_settings 
(
	id INTEGER AUTO_INCREMENT,
	user_id INTEGER NOT NULL,
	event_id INTEGER NOT NULL,
	wants_email BOOLEAN NOT NULL DEFAULT 0,
	wants_sharing BOOLEAN NOT NULL DEFAULT 0,
	PRIMARY KEY (id)
);

UPDATE users SET user_name = REPLACE(user_name,' ', '-');

-- create a new table which stores the user's notification settings
