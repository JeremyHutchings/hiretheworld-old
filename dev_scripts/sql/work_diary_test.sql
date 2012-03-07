-- SASAN DUMMY ENTRIES FOR TESTING THE DIARY --
-- @TODO:: DELETE FOR THE FINAL COMMIT --


-- CREATE FUNCTION random_timestamp (start TIMESTAMP, end TIMESTAMP)
-- RETURNS TIMESTAMP NOT DETERMINISTIC
-- RETURN FROM_UNIXTIME(
--  FLOOR(
--    UNIX_TIMESTAMP(start) +
--    RAND() *
--    (UNIX_TIMESTAMP(end)-UNIX_TIMESTAMP(start))
--  )
-- );

-- INSERTS INTO WORK DIARY A START/STOP RECORD WITH RANDOM TIME ON FEB 28
INSERT INTO work_diary VALUES (
	NULL, 
	FLOOR(4 + (RAND() * 2)), 
	106,
	NULL,
	NULL,
	6, 
	FROM_UNIXTIME( 
		FLOOR( 
			UNIX_TIMESTAMP('2012-02-28 00:00:00') + 
			RAND() * (
				UNIX_TIMESTAMP('2012-02-28 23:59:59') - UNIX_TIMESTAMP('2012-02-28 00:00:00')
			)
		)
	), 
	NULL, 
	NULL
);


insert into work_diary values
	(29,2,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-04-20 07:26:41','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(26,2,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-04-16 08:13:50','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(36,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-04-12 17:18:30','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(27,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-04-07 16:24:17','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(22,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-04-07 09:16:13','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(21,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-04-05 12:05:32','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(11,2,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-04-04 16:13:12','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(8,2,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-04-03 11:07:21','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(40,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-04-02 05:58:33','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(32,2,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-03-31 23:21:22','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(23,2,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-03-30 19:04:28','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(35,2,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-03-29 03:29:18','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(5,2,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-03-21 18:03:32','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(39,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-03-13 20:04:17','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(2,2,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-03-12 16:12:27','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(25,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-03-12 02:34:58','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(10,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-03-10 21:57:49','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(14,2,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-03-09 14:16:59','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(90,5,106,NULL,NULL,6,'2012-02-28 23:17:49',NULL,NULL),
	(89,4,106,NULL,NULL,6,'2012-02-28 18:47:19',NULL,NULL),
	(50,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',50,2,'2012-02-28 18:13:34','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(28,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,5,'2012-02-28 17:19:54','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(91,5,106,NULL,NULL,6,'2012-02-28 09:33:07',NULL,NULL),
	(56,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,3,'2012-02-28 03:59:26','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(88,4,106,NULL,NULL,6,'2012-02-28 02:24:36',NULL,NULL),
	(73,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-26 23:37:10','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(65,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-24 19:48:58','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(71,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-24 11:41:56','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(6,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-24 09:49:07','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(70,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-24 03:23:01','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(43,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-23 22:33:53','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(38,2,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-23 17:27:38','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(82,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-23 14:49:35','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(81,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-23 14:40:23','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(75,2,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-23 14:34:48','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(80,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-23 14:30:48','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(72,2,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-23 14:00:53','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(78,2,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-23 13:59:30','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(69,2,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-23 13:12:28','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(83,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-23 12:06:43','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(79,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-23 00:57:54','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(42,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-22 23:23:43','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(76,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-22 16:11:46','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(57,2,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-21 06:40:07','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(53,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-20 21:03:04','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(55,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-20 14:25:40','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(58,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-20 09:22:20','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(51,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-18 09:50:18','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(9,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-18 02:51:59','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(96,5,106,NULL,NULL,6,'2012-02-17 21:17:50',NULL,NULL),
	(44,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-17 05:32:32','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(92,4,106,NULL,NULL,6,'2012-02-16 19:48:41',NULL,NULL),
	(66,2,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-16 15:21:51','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(64,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-16 13:54:19','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(94,5,106,NULL,NULL,6,'2012-02-16 12:22:02',NULL,NULL),
	(24,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-16 03:33:40','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(93,4,106,NULL,NULL,6,'2012-02-16 02:27:23',NULL,NULL),
	(74,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-16 00:04:03','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(47,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-14 21:13:24','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(30,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-14 10:13:43','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(17,2,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-14 07:43:02','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(1,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-13 07:06:58','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(49,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-13 04:05:50','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(45,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-12 20:00:58','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(4,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-12 19:49:32','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(68,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-12 19:46:18','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(12,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-12 18:12:30','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(61,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-12 15:13:28','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(48,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-11 20:45:12','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(46,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-10 23:27:16','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(62,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-09 18:38:55','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(63,2,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-09 11:34:13','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(13,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-09 11:22:54','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(59,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-08 11:51:18','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(60,2,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-07 22:09:28','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(67,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-07 05:22:22','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(77,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-06 16:32:28','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(54,2,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-05 16:42:58','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(52,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-04 06:30:47','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(16,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-03 07:30:22','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(19,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-02-02 01:11:12','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(7,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-01-30 09:54:56','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(37,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-01-29 10:04:38','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(41,2,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-01-22 23:39:52','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(20,2,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-01-17 09:43:49','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(33,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-01-12 02:21:21','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(18,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-01-12 02:04:03','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(3,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-01-08 14:41:23','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(15,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-01-04 21:16:16','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(34,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-01-03 08:42:40','2012-02-23 12:06:43','2012-02-23 12:06:43'),
	(31,1,106,'This is what a hundred and forty characters looks like it just kinda goes on and on but there\'s actually quite a bit of space until right tab ',NULL,0,'2012-01-01 21:48:30','2012-02-23 12:06:43','2012-02-23 12:06:43')
;