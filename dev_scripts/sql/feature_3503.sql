/** sasan **/
alter table `fr_candidates_comments` add column `seen` int(1) not null default '0' AFTER `comment_id`;