/* Anthony, 01/04 */
/* Adding a date column to keep track of when users change their addresses */
alter table addresses add change_date datetime;
update addresses set change_date = date;
create table bak_addresses as select * from addresses;
create table users_to_update as select a2.user_id, u.registration_date, a2.id address_id from users u, addresses a2 where exists (select a.user_id from addresses a where a.user_id=u.id group by a.user_id having count(*)=1) and a2.user_id=u.id and a2.date>u.registration_date;
update addresses set date=(select registration_date from users_to_update where address_id=addresses.id) where exists (select * from users_to_update where id=address_id);
drop table users_to_update;