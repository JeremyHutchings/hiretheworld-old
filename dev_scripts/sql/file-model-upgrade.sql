/* Anthony, 18/11 */
alter table files add temp_path varchar(100);
alter table files add owner_id integer(11);
alter table files add in_bucket tinyint not null default 0;
update files set in_bucket=1;