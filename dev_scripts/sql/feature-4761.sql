/* Delete previous new_user subscriptions */
DELETE FROM subscriptions WHERE object_type = 10 AND message_type = 10010;