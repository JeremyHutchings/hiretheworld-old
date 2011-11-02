ALTER TABLE `countries`
 ADD INDEX `code`(`code`),
 ADD INDEX `name`(`name`);

ALTER TABLE `provinces`
 ADD INDEX `code`(`code`),
 ADD INDEX `name`(`name`);

DROP TABLE IF EXISTS `htw_countries`;
DROP TABLE IF EXISTS `htw_provinces`;

ALTER TABLE `countries` RENAME TO `htw_countries`;
ALTER TABLE `provinces` RENAME TO `htw_provinces`;


-- derived tables
DROP TABLE IF EXISTS fips_maxmind;
CREATE TABLE fips_maxmind AS SELECT * FROM
(
  SELECT * FROM fips_10_4 WHERE cc NOT IN ('us')
  UNION
  SELECT * FROM fips_3166_2
) AS temp;

UPDATE fips_maxmind SET cc=lower(cc);

ALTER TABLE `fips_maxmind`
 ADD COLUMN `short` CHAR(2) AFTER `region`,
 ADD INDEX `cc`(`cc`),
 ADD INDEX `code`(`code`),
 ADD INDEX `region`(`region`),
 ADD INDEX `short`(`short`);


DROP TABLE IF EXISTS htw_regions;
CREATE TABLE htw_regions AS SELECT * FROM
(
  SELECT c.code AS cc, p.code AS code, p.name AS region
  FROM htw_countries AS c
  INNER JOIN htw_provinces AS p
  ON c.id=p.country_id
) AS temp;

UPDATE htw_regions SET cc=lower(cc);

ALTER TABLE `htw_regions`
 ADD INDEX `cc`(`cc`),
 ADD INDEX `code`(`code`),
 ADD INDEX `region`(`region`);


DROP TABLE IF EXISTS geonames_admin1codes2;
CREATE TABLE geonames_admin1codes2 AS
SELECT mid(code, 1, 2) AS cc, mid(code, 4, 2) AS code, nameAscii AS region, '' AS short FROM geonames_admin1Codes;

ALTER TABLE `geonames_admin1codes2`
 MODIFY COLUMN `short` CHAR(2),
 ADD INDEX `cc`(`cc`),
 ADD INDEX `code`(`code`),
 ADD INDEX `region`(`region`);


UPDATE fips_maxmind AS f
INNER JOIN htw_regions AS r
ON f.cc=r.cc AND f.region=r.region
SET f.short=r.code;

UPDATE fips_maxmind SET short=code WHERE cc='us';

-- manual patching
UPDATE fips_maxmind SET short='NL' WHERE cc='ca' AND region LIKE 'Newfoundland%';
UPDATE fips_maxmind SET short='YT' WHERE cc='ca' AND region LIKE 'Yukon%';


UPDATE geonames_admin1codes2 AS g
INNER JOIN fips_maxmind AS f
ON lower(g.cc)=f.cc AND g.code=f.code
SET g.short=f.short;

-- optimize
OPTIMIZE TABLE `fips_maxmind`;
OPTIMIZE TABLE `htw_regions`;
