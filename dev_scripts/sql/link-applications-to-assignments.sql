/* Anthony, 08/26 */

alter table fr_assignments add application_id int(11);
update fr_assignments set application_id=(select id from fr_candidates
 where fr_assignments.job_id=fr_candidates.job_id and fr_assignments.provider_id=fr_candidates.provider_id);