/** sasan april 17 **/
/* Setting up routing for Hot Or Not */

insert into `routes` VALUES(NULL,'',0,0,0,NULL,
	'/(?:[^/]+)/contests/(?:[^/]+)/(\\d+)/graphic-design-jury/',
	'designtourney/hotornot/rate/$1',0,'',0);

insert into `routes` VALUES(NULL,'',0,1,0,NULL,
	'/(?:[^/]+)/contests/(?:[^/]+)/(\\d+)/graphic-design-jury/(\\d+)/',
	'designtourney/hotornot/rate/$1/$2',0,'',0);

insert into `routes` VALUES(NULL,'',0,1,0,NULL,
	'/(?:[^/]+)/contests/(?:[^/]+)/(\\d+)/graphic-design-jury/(\\d+)/(\\d+)/',
	'designtourney/hotornot/rate/$1/$2/$3',0,'',0);

insert into `routes` VALUES(NULL,'',0,1,0,NULL,
  '/(?:[^/]+)/contests/(?:[^/]+)/(\\d+)/graphic-design-jury/(\\d+)/done/',
  'designtourney/hotornot/done/$1/$2',0,'',0);

insert into `routes` VALUES(NULL,'',0,1,0,NULL,
  '/(?:[^/]+)/contests/(?:[^/]+)/(\\d+)/graphic-design-jury/(\\d+)/registerVote/',
  'designtourney/hotornot/registerVote/$1/$2',0,'',0);

insert into `routes` VALUES(NULL,'',0,1,0,NULL,
  '/(?:[^/]+)/contests/(?:[^/]+)/(\\d+)/graphic-design-jury/(\\d+)/entries_ajax/(\\d+)/',
  'designtourney/hotornot/entries_ajax/$1/$2/$3',0,'',0);

/** creating the hot or not table **/

CREATE  TABLE `dt_hot_or_not` (
  `id` INT NOT NULL AUTO_INCREMENT ,
  `entry_id` INT NOT NULL ,
  `user` VARCHAR(255) NOT NULL ,
  `is_cookie` INT(1) NOT NULL ,
  `rating` INT(2) NOT NULL ,
  `type` INT(2) NOT NULL,
  `modified` DATETIME NOT NULl,
  PRIMARY KEY (`id`) );

ALTER TABLE `dt_hot_or_not` ADD INDEX `hot_or_not_user` (`user` ASC) ;

/** dt_projects table **/
alter table `dt_projects` add column `hot_or_not_public` int(1) not null default 0;
alter table `dt_projects` add column `hot_or_not_friends` int(1) not null default 0 AFTER `hot_or_not_public` ,
  add column `hot_or_not_designers` int(1) not null default 0 AFTER `hot_or_not_friends` ,
  add column `hot_or_not_entry_rating` int(2) not null default 0 AFTER `hot_or_not_designers`;

/** Change the code data to accept long codes **/
ALTER TABLE `dt_projects` CHANGE COLUMN `code` `code` VARCHAR(20) NULL DEFAULT NULL ;

/** dt_entries **/

alter table `dt_entries` add column `friends_rate_total` int not null default 0;
alter table `dt_entries` add column `friends_rate_num` int not null default 0;

alter table `dt_entries` add column `designers_rate_total` int not null default 0;
alter table `dt_entries` add column `designers_rate_num` int not null default 0;

alter table `dt_entries` add column `public_rate_total` int not null default 0;
alter table `dt_entries` add column `public_rate_num` int not null default 0;
