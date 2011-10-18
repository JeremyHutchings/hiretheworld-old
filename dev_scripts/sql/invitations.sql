/* Anthony, 10/18 */
/* Add an invitation flag */
alter table fr_candidates add invited tinyint(1) not null default 0;
update fr_candidates set invited = 1 where status = 5;