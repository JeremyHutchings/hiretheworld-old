DELETE FROM mkt_metadata_all_niches WHERE mkt_metadata_all_niches.mkt_metadata_source_id IN (SELECT dt_projects.id FROM dt_projects
LEFT JOIN dt_projects_winners ON dt_projects.id = dt_projects_winners.project_id
WHERE entry_id IS NULL) AND mkt_metadata_type_id = 1;

DROP TABLE IF EXISTS contest_metadata;
CREATE TABLE contest_metadata (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `contest_id` INT(11) NOT NULL,
  `geographic` VARCHAR(255) DEFAULT NULL,
  `niche_id` INT(11) DEFAULT NULL,
  `contest_type_id` INT(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
);

INSERT INTO contest_metadata (contest_id, geographic, niche_id, contest_type_id)
SELECT DISTINCT dt_projects.id, countries.name, mkt_metadata_niches.id, dt_project_types.id FROM mkt_metadata_niches
JOIN mkt_metadata_all_niches ON mkt_metadata_niches.id = mkt_metadata_all_niches.mkt_metadata_niche_id AND mkt_metadata_all_niches.mkt_metadata_type_id = 1
JOIN dt_projects ON mkt_metadata_all_niches.mkt_metadata_source_id = dt_projects.id
JOIN dt_project_types ON dt_projects.project_type_id = dt_project_types.id
JOIN addresses ON dt_projects.owner_id = addresses.user_id
JOIN countries ON addresses.country_id = countries.id;

INSERT INTO contest_metadata (contest_id, geographic, niche_id, contest_type_id)
SELECT DISTINCT dt_projects.id, provinces.name, mkt_metadata_niches.id, dt_project_types.id FROM mkt_metadata_niches
JOIN mkt_metadata_all_niches ON mkt_metadata_niches.id = mkt_metadata_all_niches.mkt_metadata_niche_id AND mkt_metadata_all_niches.mkt_metadata_type_id = 1
JOIN dt_projects ON mkt_metadata_all_niches.mkt_metadata_source_id = dt_projects.id
JOIN dt_project_types ON dt_projects.project_type_id = dt_project_types.id
JOIN addresses ON dt_projects.owner_id = addresses.user_id
JOIN provinces ON addresses.state = provinces.code
WHERE state IS NOT NULL AND state != "--" AND addresses.country_id IN (39, 233);

INSERT INTO contest_metadata (contest_id, geographic, niche_id, contest_type_id)
SELECT DISTINCT dt_projects.id, addresses.state, mkt_metadata_niches.id, dt_project_types.id FROM mkt_metadata_niches
JOIN mkt_metadata_all_niches ON mkt_metadata_niches.id = mkt_metadata_all_niches.mkt_metadata_niche_id AND mkt_metadata_all_niches.mkt_metadata_type_id = 1
JOIN dt_projects ON mkt_metadata_all_niches.mkt_metadata_source_id = dt_projects.id
JOIN dt_project_types ON dt_projects.project_type_id = dt_project_types.id
JOIN addresses ON dt_projects.owner_id = addresses.user_id
WHERE state IS NOT NULL AND state != "--" AND addresses.country_id NOT IN (39, 233);

INSERT INTO contest_metadata (contest_id, geographic, niche_id, contest_type_id)
SELECT DISTINCT dt_projects.id, addresses.city, mkt_metadata_niches.id, dt_project_types.id FROM mkt_metadata_niches
JOIN mkt_metadata_all_niches ON mkt_metadata_niches.id = mkt_metadata_all_niches.mkt_metadata_niche_id AND mkt_metadata_all_niches.mkt_metadata_type_id = 1
JOIN dt_projects ON mkt_metadata_all_niches.mkt_metadata_source_id = dt_projects.id
JOIN dt_project_types ON dt_projects.project_type_id = dt_project_types.id
JOIN addresses ON dt_projects.owner_id = addresses.user_id
WHERE city IS NOT NULL;

DROP TABLE IF EXISTS seo_contest;
CREATE TABLE seo_contest (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `url_fragment` VARCHAR(255) DEFAULT NULL,
  `geographic` VARCHAR(255) DEFAULT NULL,
  `niche_id` INT(11) DEFAULT NULL,
  `contest_type_id` INT(11) DEFAULT NULL,
  `c1` INT(11) DEFAULT NULL,
  `c2` INT(11) DEFAULT NULL,
  `c3` INT(11) DEFAULT NULL,
  `c4` INT(11) DEFAULT NULL,
  `c5` INT(11) DEFAULT NULL,
  `b1` TINYINT(1) NOT NULL DEFAULT 0,
  `b2` TINYINT(1) NOT NULL DEFAULT 0,
  `b3` TINYINT(1) NOT NULL DEFAULT 0,
  `b4` TINYINT(1) NOT NULL DEFAULT 0,
  `b5` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
);

ALTER TABLE `htw`.`seo_contest` ADD UNIQUE INDEX (`geographic`, `niche_id`, `contest_type_id`);
ALTER TABLE `htw`.`seo_contest` ADD UNIQUE INDEX (`url_fragment`);

INSERT INTO seo_contest (url_fragment, geographic, niche_id, contest_type_id, c1, c2, c3, c4, c5)
SELECT LOWER(CONCAT_WS('_', REPLACE(geographic, ' ', '-'), mkt_metadata_niches.niche_url, dt_project_types.type_url)) AS url, 
cm.geographic, 
cm.niche_id, 
cm.contest_type_id,
(SELECT cm2.contest_id FROM contest_metadata AS cm2 WHERE cm2.geographic = cm.geographic AND cm2.niche_id = cm.niche_id AND cm2.contest_type_id = cm.contest_type_id LIMIT 1 OFFSET 0) AS c1,
(SELECT cm2.contest_id FROM contest_metadata AS cm2 WHERE cm2.geographic = cm.geographic AND cm2.niche_id = cm.niche_id AND cm2.contest_type_id = cm.contest_type_id LIMIT 1 OFFSET 1) AS c2,
(SELECT cm2.contest_id FROM contest_metadata AS cm2 WHERE cm2.geographic = cm.geographic AND cm2.niche_id = cm.niche_id AND cm2.contest_type_id = cm.contest_type_id LIMIT 1 OFFSET 2) AS c3,
(SELECT cm2.contest_id FROM contest_metadata AS cm2 WHERE cm2.geographic = cm.geographic AND cm2.niche_id = cm.niche_id AND cm2.contest_type_id = cm.contest_type_id LIMIT 1 OFFSET 3) AS c4,
(SELECT cm2.contest_id FROM contest_metadata AS cm2 WHERE cm2.geographic = cm.geographic AND cm2.niche_id = cm.niche_id AND cm2.contest_type_id = cm.contest_type_id LIMIT 1 OFFSET 4) AS c5
FROM contest_metadata AS cm
JOIN mkt_metadata_niches ON cm.niche_id = mkt_metadata_niches.id
JOIN dt_project_types ON cm.contest_type_id = dt_project_types.id
GROUP BY 1, 2, 3;

INSERT INTO seo_contest (url_fragment, geographic, contest_type_id, c1, c2, c3, c4, c5)
SELECT LOWER(CONCAT_WS('_', REPLACE(geographic, ' ', '-'), dt_project_types.type_url)) AS url, 
cm.geographic, 
cm.contest_type_id,
(SELECT cm2.contest_id FROM contest_metadata AS cm2 WHERE cm2.geographic = cm.geographic AND cm2.niche_id = cm.niche_id AND cm2.contest_type_id = cm.contest_type_id LIMIT 1 OFFSET 0) AS c1,
(SELECT cm2.contest_id FROM contest_metadata AS cm2 WHERE cm2.geographic = cm.geographic AND cm2.niche_id = cm.niche_id AND cm2.contest_type_id = cm.contest_type_id LIMIT 1 OFFSET 1) AS c2,
(SELECT cm2.contest_id FROM contest_metadata AS cm2 WHERE cm2.geographic = cm.geographic AND cm2.niche_id = cm.niche_id AND cm2.contest_type_id = cm.contest_type_id LIMIT 1 OFFSET 2) AS c3,
(SELECT cm2.contest_id FROM contest_metadata AS cm2 WHERE cm2.geographic = cm.geographic AND cm2.niche_id = cm.niche_id AND cm2.contest_type_id = cm.contest_type_id LIMIT 1 OFFSET 3) AS c4,
(SELECT cm2.contest_id FROM contest_metadata AS cm2 WHERE cm2.geographic = cm.geographic AND cm2.niche_id = cm.niche_id AND cm2.contest_type_id = cm.contest_type_id LIMIT 1 OFFSET 4) AS c5
FROM contest_metadata AS cm
JOIN mkt_metadata_niches ON cm.niche_id = mkt_metadata_niches.id
JOIN dt_project_types ON cm.contest_type_id = dt_project_types.id
GROUP BY 1, 2;

INSERT INTO seo_contest (url_fragment, niche_id, contest_type_id, c1, c2, c3, c4, c5)
SELECT LOWER(CONCAT_WS('_', mkt_metadata_niches.niche_url, dt_project_types.type_url)) AS url, 
cm.niche_id, 
cm.contest_type_id,
(SELECT cm2.contest_id FROM contest_metadata AS cm2 WHERE cm2.geographic = cm.geographic AND cm2.niche_id = cm.niche_id AND cm2.contest_type_id = cm.contest_type_id LIMIT 1 OFFSET 0) AS c1,
(SELECT cm2.contest_id FROM contest_metadata AS cm2 WHERE cm2.geographic = cm.geographic AND cm2.niche_id = cm.niche_id AND cm2.contest_type_id = cm.contest_type_id LIMIT 1 OFFSET 1) AS c2,
(SELECT cm2.contest_id FROM contest_metadata AS cm2 WHERE cm2.geographic = cm.geographic AND cm2.niche_id = cm.niche_id AND cm2.contest_type_id = cm.contest_type_id LIMIT 1 OFFSET 2) AS c3,
(SELECT cm2.contest_id FROM contest_metadata AS cm2 WHERE cm2.geographic = cm.geographic AND cm2.niche_id = cm.niche_id AND cm2.contest_type_id = cm.contest_type_id LIMIT 1 OFFSET 3) AS c4,
(SELECT cm2.contest_id FROM contest_metadata AS cm2 WHERE cm2.geographic = cm.geographic AND cm2.niche_id = cm.niche_id AND cm2.contest_type_id = cm.contest_type_id LIMIT 1 OFFSET 4) AS c5
FROM contest_metadata AS cm
JOIN mkt_metadata_niches ON cm.niche_id = mkt_metadata_niches.id
JOIN dt_project_types ON cm.contest_type_id = dt_project_types.id
GROUP BY 1, 2;

UPDATE seo_contest SET c2 =
(SELECT mc2.contest FROM
(SELECT contest, COUNT(*) AS COUNT FROM
(SELECT c1 AS contest FROM seo_contest WHERE c1 IS NOT NULL
UNION ALL
SELECT c2 AS contest FROM seo_contest WHERE c2 IS NOT NULL
UNION ALL
SELECT c3 AS contest FROM seo_contest WHERE c3 IS NOT NULL
UNION ALL
SELECT c4 AS contest FROM seo_contest WHERE c4 IS NOT NULL) AS c
GROUP BY 1) AS mc2
WHERE mc2.contest NOT IN (seo_contest.c1)
ORDER BY mc2.count
LIMIT 1),
b2 = 1 WHERE c2 IS NULL;

UPDATE seo_contest SET c3 =
(SELECT mc2.contest FROM
(SELECT contest, COUNT(*) AS COUNT FROM
(SELECT c1 AS contest FROM seo_contest WHERE c1 IS NOT NULL
UNION ALL
SELECT c2 AS contest FROM seo_contest WHERE c2 IS NOT NULL
UNION ALL
SELECT c3 AS contest FROM seo_contest WHERE c3 IS NOT NULL
UNION ALL
SELECT c4 AS contest FROM seo_contest WHERE c4 IS NOT NULL) AS c
GROUP BY 1) AS mc2
WHERE mc2.contest NOT IN (seo_contest.c1, seo_contest.c2)
ORDER BY mc2.count
LIMIT 1),
b3 = 1 WHERE c3 IS NULL;

UPDATE seo_contest SET c4 =
(SELECT mc2.contest FROM
(SELECT contest, COUNT(*) AS COUNT FROM
(SELECT c1 AS contest FROM seo_contest WHERE c1 IS NOT NULL
UNION ALL
SELECT c2 AS contest FROM seo_contest WHERE c2 IS NOT NULL
UNION ALL
SELECT c3 AS contest FROM seo_contest WHERE c3 IS NOT NULL
UNION ALL
SELECT c4 AS contest FROM seo_contest WHERE c4 IS NOT NULL) AS c
GROUP BY 1) AS mc2
WHERE mc2.contest NOT IN (seo_contest.c1, seo_contest.c2, seo_contest.c3)
ORDER BY mc2.count
LIMIT 1),
b4 = 1 WHERE c4 IS NULL;

UPDATE seo_contest SET c5 =
(SELECT mc2.contest FROM
(SELECT contest, COUNT(*) AS COUNT FROM
(SELECT c1 AS contest FROM seo_contest WHERE c1 IS NOT NULL
UNION ALL
SELECT c2 AS contest FROM seo_contest WHERE c2 IS NOT NULL
UNION ALL
SELECT c3 AS contest FROM seo_contest WHERE c3 IS NOT NULL
UNION ALL
SELECT c4 AS contest FROM seo_contest WHERE c4 IS NOT NULL) AS c
GROUP BY 1) AS mc2
WHERE mc2.contest NOT IN (seo_contest.c1, seo_contest.c2, seo_contest.c3, seo_contest.c4)
ORDER BY mc2.count
LIMIT 1),
b5 = 1 WHERE c5 IS NULL;

DROP TABLE IF EXISTS contest_metadata;