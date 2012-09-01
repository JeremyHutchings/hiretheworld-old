/*

  Remove bogus address for bud-king

*/
delete from addresses where id = 9589;


/*

  Remove private contests from the mkt niche system

*/
delete from mkt_metadata_all_niches
where mkt_metadata_source_id in (738,743,799,1416,1986,2003,2079,2109);

delete from mkt_metadata_contest
where contest_id in (738,743,799,1416,1986,2003,2079,2109);

update dt_projects
set mkt_material_checked = 1
where id in (738,743,799,1416,1986,2003,2079,2109);