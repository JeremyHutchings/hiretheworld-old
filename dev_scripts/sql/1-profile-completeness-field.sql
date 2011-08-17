/* Anthony, 08/16 */

/* Add a profile completeness cache column to the users table */
alter table users add profile_completeness tinyint(3) default 0;
