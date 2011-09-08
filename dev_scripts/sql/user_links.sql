CREATE TABLE `htw`.`users_links`( 
   `id` INT(11) NOT NULL AUTO_INCREMENT , 
   `user_id` INT(11) NOT NULL , 
   `link_name` VARCHAR(255) NOT NULL COMMENT 'Anchor Text', 
   `url` TEXT NOT NULL , 
   PRIMARY KEY (`id`)
 )  ENGINE=MYISAM COMMENT='Links to users other sites on the web, for use on profiles.';