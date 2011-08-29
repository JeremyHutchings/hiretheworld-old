/*

  Add mkt_material column to dt_projects, to allow us to manually select 
  sexy contests to use for marketings dark purposes.

*/
ALTER TABLE `dt_projects`
ADD COLUMN `mkt_material` TINYINT(1) NULL DEFAULT NULL
COMMENT 'NULL = not reviewed, 0=no, 1=yes'  AFTER `promo_code_id`;

/*

  Set the one's we're already using to yes

*/

-- logo's
update dt_projects set mkt_material = 1 where id in
(547, 539, 518, 434, 226, 205, 136, 104, 508, 451, 573, 372, 386, 510, 508);

-- stationary
update dt_projects set mkt_material = 1 where id in
(192, 385, 376, 516);

-- print
update dt_projects set mkt_material = 1 where id in
(371, 584);

-- book covers
update dt_projects set mkt_material = 1 where id in
(474, 355);

-- icons & buttons
update dt_projects set mkt_material = 1 where id in
(357, 32);

-- websites
update dt_projects set mkt_material = 1 where id in
(111, 325, 177, 342, 360, 367, 182);

-- packaging graphics
update dt_projects set mkt_material = 1 where id in
(526, 583);

/*

  Set one's with 'Search Engine exclusion', 'Non-Disclosure agreement' or 'Privacy setting' to No

*/
update dt_projects set mkt_material = 0
where dt_projects.id in (select project_id from dt_projects_features where feature_id in (3, 4, 6))
;
