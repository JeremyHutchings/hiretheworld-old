/* Anthony, 08/24 */

update fr_jobs set status = 3 where status = 6 and deleted=1;
update fr_jobs set status = 1 where status in (5, 6) and approved=1 and deleted=0;
update fr_jobs set status = 5 where status = 6 and approved=0 and deleted=0;
update fr_jobs set status = 1 where status = 4;
