/* Anthony, 08/26 */

alter table fr_jobs add activity_date date;
alter table fr_jobs add start_date date;
update fr_jobs set start_date=(select start_date from fr_assignments where fr_assignments.job_id=fr_jobs.id);