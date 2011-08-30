/* Anthony, 08/29 */

/* fr_candidates status change */
update fr_candidates set status = 10 where status = 9;
update fr_candidates set status = 9 where status = 7;
update fr_candidates set status = 7 where status = 8;
update fr_candidates set status = 5 where status = 1;
update fr_candidates set status = 1 where status = 2;
update fr_candidates set status = 2 where status = 6;
update fr_candidates set status = 6 where status = 1;
update fr_candidates set status = 1 where status = 10;
update fr_candidates set status = status+1 where status > 1 and status < 9;

/* move provider_title to the application model */
alter table fr_candidates add provider_title varchar(100);
update fr_candidates set provider_title = (select fr_assignments.provider_title from fr_assignments where fr_assignments.application_id = fr_candidates.id);
alter table fr_assignments drop provider_title;