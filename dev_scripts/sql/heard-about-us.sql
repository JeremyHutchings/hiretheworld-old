CREATE TABLE `heard_about_us_sources` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(60) DEFAULT NULL,
  `show` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`)
);

CREATE TABLE `heard_about_us_users` (
  `user_id` int(11) NOT NULL,
  `heard_id` int(11) NOT NULL,
  PRIMARY KEY (`user_id`)
);  

insert into `heard_about_us_sources` (`name`, `show`) values
	('Search Engine Ad',1),
	('Search Engine Results',1),
	('Friend',1),
	('Blog',1),
	('Article or Magazine',1),
	('Event or Conference',1),
	('Television',1),
	('Other',1);
