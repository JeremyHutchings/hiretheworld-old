/* Anthony, 01/22 */
alter table files change in_bucket status tinyint;
create index files_source_idx on files(type, source_id);
update files set status=3 where status=1;