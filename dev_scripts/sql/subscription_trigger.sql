/* adds trigger_time to subscription table */
ALTER TABLE subscriptions
ADD trigger_time DATETIME DEFAULT NULL AFTER processed;

/* adds job reminders user setting */
INSERT INTO users_settings (user_id, event_id, wants_email)
SELECT users.id, 40, 1 FROM users;