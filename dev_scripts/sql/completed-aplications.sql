/* Anthony, 10/05 */
/* Special status for applications that have completed assignments */
update fr_candidates set status=10 where exists (select * from fr_assignments where fr_candidates.id=fr_assignments.application_id and fr_assignments.end_date is not null) and fr_candidates.status=9;