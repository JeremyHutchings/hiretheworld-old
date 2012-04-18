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