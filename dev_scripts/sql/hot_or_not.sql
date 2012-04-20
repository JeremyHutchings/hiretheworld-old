/** sasan april 17 **/
/* Setting up routing for Hot Or Not */

insert into `routes` VALUES(NULL,'',0,0,0,NULL,
	'/(?:[^/]+)/contests/(?:[^/]+)/(\\d+)/graphic-design-hot-or-not/',
	'designtourney/hotornot/rate/$1',0,'',0);

insert into `routes` VALUES(NULL,'',0,1,0,NULL,
	'/(?:[^/]+)/contests/(?:[^/]+)/(\\d+)/graphic-design-hot-or-not/(\\d+)/',
	'designtourney/hotornot/rate/$1/$2',0,'',0);

insert into `routes` VALUES(NULL,'',0,1,0,NULL,
	'/(?:[^/]+)/contests/(?:[^/]+)/(\\d+)/graphic-design-hot-or-not/(\\d+)/(\\d+)/',
	'designtourney/hotornot/rate/$1/$2/$3',0,'',0);

/** changing dt_entries total_vote to a string **/
alter table `dt_entries` modify column `total_vote` varchar(255) null AFTER `private`;
update `dt_entries` set `total_vote` = '{"friends":{"avg":0,"num":0},"designers":{"avg":0,"num":0},"public":{"avg":0,"num":0}}';

/** creating the hot or not table **/

CREATE  TABLE `dt_hot_or_not` (
  `id` INT NOT NULL AUTO_INCREMENT ,
  `entry_id` INT NOT NULL ,
  `user` VARCHAR(255) NOT NULL ,
  `is_cookie` INT(1) NOT NULL ,
  `rating` INT(2) NOT NULL ,
  `type` INT(2) NOT NULL,
  PRIMARY KEY (`id`) );

alter table `dt_projects` add column `hot_or_not_public` int(1) not null default 0;

/** Change the code data to accept long codes **/
ALTER TABLE `dt_projects` CHANGE COLUMN `code` `code` VARCHAR(20) NULL DEFAULT NULL ;