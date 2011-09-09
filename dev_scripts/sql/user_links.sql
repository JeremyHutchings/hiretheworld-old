DROP TABLE IF EXISTS `users_links`;

CREATE TABLE `users_links`( 
   `id` INT(11) NOT NULL AUTO_INCREMENT , 
   `user_id` INT(11) NOT NULL , 
   `link_name` VARCHAR(255) NOT NULL COMMENT 'Anchor Text', 
   `url` TEXT NOT NULL ,
   `about_me` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Add rel=me to link',
   PRIMARY KEY (`id`)
 )  ENGINE=MYISAM COMMENT='Links to users other sites on the web, for use on profiles.';