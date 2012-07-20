/*Delete duplicate niche entries */
DELETE FROM mkt_metadata_all_niches WHERE mkt_metadata_all_niches.id IN (146, 154, 222, 231, 239, 240, 242, 243, 249, 241, 250, 251, 252, 253);
ALTER TABLE `htw`.`mkt_metadata_all_niches` ADD UNIQUE INDEX (`mkt_metadata_source_id`, `mkt_metadata_niche_id`, `mkt_metadata_type_id`);

/*fix names */
UPDATE mkt_metadata_niches SET niche_name = "Chinese" WHERE id = 49;
UPDATE mkt_metadata_niches SET niche_name = "Legal" WHERE id = 54;
UPDATE mkt_metadata_niches SET niche_name = "Counselling" WHERE id = 52;
UPDATE mkt_metadata_niches SET niche_name = "Tourism" WHERE id = 90;
UPDATE mkt_metadata_niches SET niche_name = "Social Work" WHERE id = 44;
UPDATE mkt_metadata_niches SET niche_name = "Social Network" WHERE id = 67;
UPDATE mkt_metadata_niches SET niche_name = "I.T." WHERE id = 87;
UPDATE mkt_metadata_niches SET niche_name = "Sales" WHERE id = 16;
UPDATE mkt_metadata_niches SET niche_name = "Online Services" WHERE id = 17;
UPDATE mkt_metadata_niches SET niche_name = "Real Estate" WHERE id = 13;
UPDATE mkt_metadata_niches SET niche_name = "Restaurant" WHERE id = 18;
UPDATE mkt_metadata_niches SET niche_url = LOWER(REPLACE(REPLACE(REPLACE(mkt_metadata_niches.niche_name, ' ', '-'), '.', ''), '&amp;', 'and'));

/*Merge related/low-populated niches */
UPDATE IGNORE mkt_metadata_all_niches SET mkt_metadata_niche_id = 16 WHERE mkt_metadata_niche_id = 27;
UPDATE IGNORE mkt_metadata_all_niches SET mkt_metadata_niche_id = 57 WHERE mkt_metadata_niche_id = 20;
UPDATE IGNORE mkt_metadata_all_niches SET mkt_metadata_niche_id = 15 WHERE mkt_metadata_niche_id = 26;
UPDATE IGNORE mkt_metadata_all_niches SET mkt_metadata_niche_id = 64 WHERE mkt_metadata_niche_id = 63;
UPDATE IGNORE mkt_metadata_all_niches SET mkt_metadata_niche_id = 37 WHERE mkt_metadata_niche_id = 78;
UPDATE IGNORE mkt_metadata_all_niches SET mkt_metadata_niche_id = 92 WHERE mkt_metadata_niche_id = 34;
UPDATE IGNORE mkt_metadata_all_niches SET mkt_metadata_niche_id = 43 WHERE mkt_metadata_niche_id = 74;

/* Remove unneeded niches */
DELETE FROM mkt_metadata_all_niches WHERE mkt_metadata_all_niches.mkt_metadata_niche_id IN (28, 30, 21, 74, 22, 12, 34, 63, 85, 27, 26, 45, 48, 36, 106, 99, 93, 59, 29, 86, 82, 81, 80, 78, 25, 24, 66, 20, 62, 39);
DELETE FROM mkt_metadata_niches WHERE id IN (19, 23, 28, 30, 21, 74, 22, 12, 34, 63, 85, 27, 26, 45, 48, 36, 106, 99, 93, 59, 29, 86, 82, 81, 80, 78, 25, 24, 66, 20, 62, 39);

/* delete nda projects from mkt*/
DELETE FROM mkt_metadata_all_niches
WHERE mkt_metadata_type_id = 1 AND mkt_metadata_source_id IN
(SELECT source_id FROM projects_features
WHERE feature_id IN (3, 4, 10) AND site = 2);

DELETE FROM mkt_metadata_contest
WHERE contest_id IN
(SELECT source_id FROM projects_features
WHERE feature_id IN (3, 4, 10) AND site = 2);

/* delete 0 entry projects from mkt */
DELETE FROM mkt_metadata_all_niches WHERE mkt_metadata_all_niches.mkt_metadata_source_id IN (SELECT dt_projects.id FROM dt_projects
LEFT JOIN dt_projects_winners ON dt_projects.id = dt_projects_winners.project_id
WHERE entry_id IS NULL) AND mkt_metadata_type_id = 1;