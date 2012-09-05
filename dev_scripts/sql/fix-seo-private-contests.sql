/*

  Remove bogus address for bud-king

*/
delete from addresses where id = 9589;


/*
-- Contests which have see/nda
-- select distinct source_id from projects_features where site = 2 and feature_id IN (3, 4, 10, 11, 18) ;
*/

/*

  Remove private contests from the mkt niche system

*/
delete from mkt_metadata_all_niches
where mkt_metadata_source_id in (
    select distinct source_id from projects_features where site = 2 and feature_id IN (3, 4, 10, 11, 18)
)
and mkt_metadata_type_id = 1
;

delete from mkt_metadata_contest
where contest_id in  (
    select distinct source_id from projects_features where site = 2 and feature_id IN (3, 4, 10, 11, 18)
)
;

/*

  Flag them as Checked for mkt, so we don't consider them again.

 */
update dt_projects
set mkt_material_checked = 1
where id in  (
    select distinct source_id from projects_features where site = 2 and feature_id IN (3, 4, 10, 11, 18)
);