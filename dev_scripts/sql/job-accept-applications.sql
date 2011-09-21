/* Anthony, 09/20 */

alter table fr_jobs add accept_applications tinyint(1) not null default 0;
alter table fr_jobs add expiry_date date;

update fr_jobs set accept_applications = 1 where status in (3, 4, 5);