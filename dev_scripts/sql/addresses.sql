/* Anthony, 01/04 */
/* Adding a date column to keep track of when users change their addresses */
alter table addresses add change_date datetime;
update addresses set change_date = date;