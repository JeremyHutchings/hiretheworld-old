/* Delete previous new_user subscriptions */
DELETE FROM subscriptions WHERE object_type = 10 AND message_type = 10010;

/* Add the promo for lead nurturing */
INSERT INTO `promo_codes`(`id`,`code`,`description`,`expiry`,`amount`,`type`,`domain`,`project_id`,`created_date`) VALUES ( NULL,'LENUR','Lead Nurturing Emails','2020-01-01','25','1',NULL,NULL,CURRENT_TIMESTAMP);