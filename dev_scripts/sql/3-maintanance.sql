/* Anthony, 08/18 */

/* Deleting comments that refer to unexisting users. Deleted comments will be backed up to a separate table  deleted_users_comments */
create table deleted_users_comments as select * from comments where not exists (select * from users where comments.user_id = users.id);
delete from comments where id in (select id from deleted_users_comments);