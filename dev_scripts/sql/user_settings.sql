/* create a new table which stores the user's notification settings */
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

/* added another flag to the user table to check if they want to be shown up in the browse contractor list */
ALTER TABLE users ADD private BOOL NOT NULL DEFAULT 0;

/* change the token column field from length 100 to 255 */
ALTER TABLE users_tokens MODIFY token VARCHAR(255);