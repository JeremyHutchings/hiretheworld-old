/* Anthony, 01/19 */
alter table users add column status integer(11) default 0;
alter table users add column current_assignment integer(11) default 0;