/* Anthony, 01/22 */
alter table files change in_bucket status tinyint;
alter table portfolio add column deleted tinyint not null default 0;