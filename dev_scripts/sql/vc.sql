alter table `vt_contests_shares` modify column `user_agent` varchar(255) null AFTER `ip` ,comment = 'utf8_general_ci';
update `vt_contests_shares` set `user_agent` = NULL WHERE user_agent = '0';