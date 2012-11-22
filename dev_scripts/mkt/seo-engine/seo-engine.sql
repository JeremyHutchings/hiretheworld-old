DROP PROCEDURE IF EXISTS `backFillNewContestPagesScript`;
DROP PROCEDURE IF EXISTS `createContestMetadata`;
DROP PROCEDURE IF EXISTS `setupLogging`;
DROP PROCEDURE IF EXISTS `setuptmplog`;
DROP PROCEDURE IF EXISTS `saveAndLog`;
DROP PROCEDURE IF EXISTS `doLog`;

-- Make the seo_contest table support transactions
ALTER TABLE seo_contest ENGINE=INNODB;


DELIMITER $$

/*

  Debuggin PROC's, adapted from here:

  http://www.drdobbs.com/database/debugging-mysql-stored-procedures/218100564?pgno=2

 */

DROP PROCEDURE IF EXISTS `setupLogging` $$
CREATE PROCEDURE `setupLogging`()
BEGIN
  create temporary table if not exists tmplog (
    `log_time` timestamp DEFAULT CURRENT_TIMESTAMP,
    `context` varchar(512) DEFAULT '',
    `msg` varchar(512)
  ) engine = memory;
  create table if not exists log (
    `log_time` timestamp DEFAULT CURRENT_TIMESTAMP,
    `context` varchar(512) DEFAULT '',
    `msg` varchar(512)
  ) engine = myisam;
END$$


DROP PROCEDURE IF EXISTS `setuptmplog` $$
CREATE PROCEDURE `setuptmplog`()
BEGIN
  CREATE TEMPORARY TABLE IF NOT EXISTS `tmplog` (
    `log_time` timestamp DEFAULT CURRENT_TIMESTAMP,
    `context` varchar(512) DEFAULT '',
    `msg` varchar(512)
  ) ENGINE = MEMORY;
END$$


DROP PROCEDURE IF EXISTS `doLog` $$
CREATE PROCEDURE `doLog`(in context varchar(512), in logMsg varchar(512))
BEGIN
  DECLARE CONTINUE HANDLER FOR 1146 -- Table not found
  BEGIN
    CALL setuptmplog();
    insert into `tmplog` values('doLog', 'resetup tmplog table');
    insert into `tmplog` values(context, logMsg);
  END;

  insert into `tmplog` values(context, logMsg);
END$$

DROP PROCEDURE IF EXISTS `saveAndLog` $$
CREATE PROCEDURE `saveAndLog`(in context varchar(512), in lastMsg varchar(512))
BEGIN
  CALL dolog(context, lastMsg);
  insert into log(log_time, context, msg) (select log_time, context, msg from tmplog);
  truncate table tmplog;
END$$

-- CREATE PROCEDURE parseAndStoreList(in context int, in i_list varchar (128), out returnCode smallInt)
-- BEGIN
--   DECLARE v_loopIndex default 0;
--   DECLARE EXIT HANDLER for SQLEXCEPTION
--   BEGIN
--     CALL saveAndLog(context, 'got exception parsing list');  -- save the logs if things go badly
--     set returnCode = -1;
--   END;

--   CALL dolog(concat_ws('got list:', i_list));  -- say we got to the start
--   pase_loop: LOOP
--     set v_loopIndex = v_loopIndex + 1;
--     CALL dolog(concat_wc(',', 'at loop iteration ',  v_loopIndex);  -- say we got to nth iteration
--     -- actually do the parsing, or whatever
--   END LOOOP parse_loop;
--   set returnCode = 0;
--  END;


/*
* createContestMetadata
* Builds a temporary table of contest metadata including niches, geographic data(countries, states, cities), and contest types
* This table is used for many of the SEO contest page building functions
* There is a single column for all the geographic data, the geographic column can be a country, state/province or city
* The niches here are only niches with the industry type(1)
*/
DROP PROCEDURE IF EXISTS `createContestMetadata` $$
CREATE DEFINER=`root`@`localhost` PROCEDURE `createContestMetadata`()
BEGIN

  CALL dolog('createContestMetadata', 'started createContestMetadata');

  DROP TABLE IF EXISTS contest_metadata;
  CREATE TEMPORARY TABLE contest_metadata (
   `id` INT(11) NOT NULL AUTO_INCREMENT,
   `contest_id` INT(11) NOT NULL,
   `geographic` VARCHAR(255) DEFAULT NULL,
   `niche_id` INT(11) DEFAULT NULL,
   `contest_type_id` INT(11) DEFAULT NULL,
   PRIMARY KEY (`id`)
  );
  CALL dolog('createContestMetadata', 'Created TABLE contest_metadata');

  CALL dolog('createContestMetadata', 'Starting inserts');
  -- contest id, country, niche id, contest type id
  INSERT INTO contest_metadata (contest_id, geographic, niche_id, contest_type_id)
  SELECT DISTINCT dt_projects.id, LOWER(countries.name), mkt_metadata_niches.id, dt_project_types.id FROM mkt_metadata_niches
  JOIN mkt_metadata_all_niches ON mkt_metadata_niches.id = mkt_metadata_all_niches.mkt_metadata_niche_id AND mkt_metadata_all_niches.mkt_metadata_type_id = 1
  JOIN mkt_metadata_contest ON mkt_metadata_all_niches.mkt_metadata_source_id = mkt_metadata_contest.contest_id
  JOIN dt_projects ON mkt_metadata_all_niches.mkt_metadata_source_id = dt_projects.id
  JOIN dt_project_types ON dt_projects.project_type_id = dt_project_types.id
  JOIN addresses ON dt_projects.owner_id = addresses.user_id
  JOIN countries ON addresses.country_id = countries.id
  WHERE dt_projects.id NOT IN (SELECT `source_id` FROM `projects_features` WHERE site = 2 AND `feature_id` IN (3, 4, 10, 11, 18))
  ;
  CALL dolog('createContestMetadata', 'Insert 1 done');

  -- contest id, provinces/states from the provinces table, niche id, contest type id
  INSERT INTO contest_metadata (contest_id, geographic, niche_id, contest_type_id)
  SELECT DISTINCT dt_projects.id, LOWER(provinces.name), mkt_metadata_niches.id, dt_project_types.id FROM mkt_metadata_niches
  JOIN mkt_metadata_all_niches ON mkt_metadata_niches.id = mkt_metadata_all_niches.mkt_metadata_niche_id AND mkt_metadata_all_niches.mkt_metadata_type_id = 1
  JOIN mkt_metadata_contest ON mkt_metadata_all_niches.mkt_metadata_source_id = mkt_metadata_contest.contest_id
  JOIN dt_projects ON mkt_metadata_all_niches.mkt_metadata_source_id = dt_projects.id
  JOIN dt_project_types ON dt_projects.project_type_id = dt_project_types.id
  JOIN addresses ON dt_projects.owner_id = addresses.user_id
  JOIN provinces ON addresses.state = provinces.code
  WHERE state IS NOT NULL AND state != "--" AND addresses.country_id IN (39, 233)
  AND dt_projects.id NOT IN (SELECT `source_id` FROM `projects_features` WHERE site = 2 AND `feature_id` IN (3, 4, 10, 11, 18))
  ;
  CALL dolog('createContestMetadata', 'Insert 1 done');

  -- contest id, provinces/states NOT from the provinces table, niche id, contest type id
  INSERT INTO contest_metadata (contest_id, geographic, niche_id, contest_type_id)
  SELECT DISTINCT dt_projects.id, LOWER(addresses.state), mkt_metadata_niches.id, dt_project_types.id FROM mkt_metadata_niches
  JOIN mkt_metadata_all_niches ON mkt_metadata_niches.id = mkt_metadata_all_niches.mkt_metadata_niche_id AND mkt_metadata_all_niches.mkt_metadata_type_id = 1
  JOIN mkt_metadata_contest ON mkt_metadata_all_niches.mkt_metadata_source_id = mkt_metadata_contest.contest_id
  JOIN dt_projects ON mkt_metadata_all_niches.mkt_metadata_source_id = dt_projects.id
  JOIN dt_project_types ON dt_projects.project_type_id = dt_project_types.id
  JOIN addresses ON dt_projects.owner_id = addresses.user_id
  WHERE state IS NOT NULL AND state != "--" AND addresses.country_id NOT IN (39, 233)
  AND dt_projects.id NOT IN (SELECT `source_id` FROM `projects_features` WHERE site = 2 AND `feature_id` IN (3, 4, 10, 11, 18))
  ;
  CALL dolog('createContestMetadata', 'Insert 1 done');

  -- contest id, city, niche id, contest type id
  INSERT INTO contest_metadata (contest_id, geographic, niche_id, contest_type_id)
  SELECT DISTINCT dt_projects.id, LOWER(addresses.city), mkt_metadata_niches.id, dt_project_types.id FROM mkt_metadata_niches
  JOIN mkt_metadata_all_niches ON mkt_metadata_niches.id = mkt_metadata_all_niches.mkt_metadata_niche_id AND mkt_metadata_all_niches.mkt_metadata_type_id = 1
  JOIN mkt_metadata_contest ON mkt_metadata_all_niches.mkt_metadata_source_id = mkt_metadata_contest.contest_id
  JOIN dt_projects ON mkt_metadata_all_niches.mkt_metadata_source_id = dt_projects.id
  JOIN dt_project_types ON dt_projects.project_type_id = dt_project_types.id
  JOIN addresses ON dt_projects.owner_id = addresses.user_id
  WHERE city IS NOT NULL
  AND dt_projects.id NOT IN (SELECT `source_id` FROM `projects_features` WHERE site = 2 AND `feature_id` IN (3, 4, 10, 11, 18))
  ;
  CALL dolog('createContestMetadata', 'Insert 1 done');

END$$



/*
 * backFillNewContestPagesScript
 *
 * This function sets the backfilled contests(columns b1-b5) on all pages in the seo_contest table
 * The algorithm weights all available contests based on the number of pages they appear on and how relevant the contest is to the current page
 * The factors that determine relevance is the same geographic area(city, state, country), the same niches, and the same contest types
 * This should create a relatively even distribution of contests on SEO pages
 *
 * This version spits out an SQL script instead of running the SQL directly. Hack to see if it runs better on large data sets
 * (i.e. doesn't eat 4GB ram, take 3 days, like backfillNewContestPages currently does.)
 *
 */
DROP PROCEDURE IF EXISTS `backFillNewContestPagesScript` $$
CREATE DEFINER=`root`@`localhost` PROCEDURE `backFillNewContestPagesScript`(out returnCode smallInt)
BEGIN

  DECLARE p_id int(11);
  DECLARE p_url varchar(255);
  DECLARE p_geo varchar(255);
  DECLARE p_niche_id int(11);
  DECLARE p_ctype_id int(11);
  DECLARE p_c1 int(11);
  DECLARE p_c2 int(11);
  DECLARE p_c3 int(11);
  DECLARE p_c4 int(11);
  DECLARE p_c5 int(11);
  DECLARE p_b1 int(11);
  DECLARE p_b2 int(11);
  DECLARE p_b3 int(11);
  DECLARE p_b4 int(11);
  DECLARE p_b5 int(11);

  -- Select all rows with slots that need filling
  DECLARE cur_page CURSOR FOR
    select `id`, `url_fragment`, `geographic`, `niche_id`, `contest_type_id`, `c1`, `c2`, `c3`, `c4`, `c5`, `b1`, `b2`, `b3`, `b4`, `b5`
    from `seo_contest`
    where b1 is null and b2 is null and b3 is null and b4 is null and b5 is null
    ;

  DECLARE EXIT HANDLER for SQLEXCEPTION
  BEGIN
    CALL saveAndLog(context, 'Got exception, bailing!!');  -- save the logs if things go badly
    -- TODO: take this out when done debugging
    -- ROLLBACK;
    COMMIT;
    set returnCode = -1;
  END;

  START TRANSACTION;
  CALL dolog('backFillNewContestPagesScript', 'started backFillNewContestPagesScript');

  CALL dolog('backFillNewContestPagesScript', 'Just before CALL `createContestMetadata`');
  CALL `createContestMetadata`;
  CALL dolog('backFillNewContestPagesScript', 'Just after CALL `createContestMetadata`');

  seo_contest: begin
    -- Loop through each page and update it's slots

    DECLARE no_more_pages BOOLEAN DEFAULT FALSE;
    DECLARE v_loopIndex INT DEFAULT 0;

    DECLARE CONTINUE HANDLER FOR NOT FOUND SET `no_more_pages` = true;
    OPEN cur_page;
    page_loop: LOOP
      SET v_loopIndex = v_loopIndex + 1;
      CALL dolog('backFillNewContestPagesScript', concat_wc(',', 'at loop iteration ',  v_loopIndex));
      FETCH cur_page
      INTO
        p_id, p_url, p_geo, p_niche_id, p_ctype_id, p_c1, p_c2, p_c3, p_c4, p_c5, p_b1, p_b2, p_b3, p_b4, p_b5;

      IF `no_more_pages` THEN LEAVE page_loop; END IF;

      -- Create a table of all the contests and a weighting on how desirable the contest is for this page, the higher the weight, the more desirable the contest
      CALL dolog('backFillNewContestPagesScript', 'dropping and recreating table tmp_contest_weights');
      DROP TABLE IF EXISTS tmp_contest_weights;
      CREATE TEMPORARY TABLE tmp_contest_weights (
        `contest_id` INT(11) NOT NULL,
        `desireability` FLOAT DEFAULT NULL,
        PRIMARY KEY (`contest_id`)
      ) ENGINE = MEMORY;

      -- Initial weights are 1/the number of times a contest appears in the seo_contest table, frequently appearing contests are less desirable
      CALL dolog('backFillNewContestPagesScript', 'Just before INSERT INTO tmp_contest_weights');
      INSERT INTO tmp_contest_weights (contest_id, desireability)
      SELECT contest, 1/COUNT(*) AS weight FROM
      (
        SELECT c1 AS contest FROM seo_contest WHERE c1 IS NOT NULL
        UNION ALL
        SELECT c2 AS contest FROM seo_contest WHERE c2 IS NOT NULL
        UNION ALL
        SELECT c3 AS contest FROM seo_contest WHERE c3 IS NOT NULL
        UNION ALL
        SELECT c4 AS contest FROM seo_contest WHERE c4 IS NOT NULL
        UNION ALL
        SELECT c5 AS contest FROM seo_contest WHERE c5 IS NOT NULL
        UNION ALL
        SELECT b1 AS contest FROM seo_contest WHERE b1 IS NOT NULL
        UNION ALL
        SELECT b2 AS contest FROM seo_contest WHERE b2 IS NOT NULL
        UNION ALL
        SELECT b3 AS contest FROM seo_contest WHERE b3 IS NOT NULL
        UNION ALL
        SELECT b4 AS contest FROM seo_contest WHERE b4 IS NOT NULL
        UNION ALL
        SELECT b5 AS contest FROM seo_contest WHERE b5 IS NOT NULL
        UNION ALL
        SELECT DISTINCT contest_id AS contest FROM contest_metadata
      ) AS sc
      GROUP BY 1;
      CALL dolog('backFillNewContestPagesScript', 'Just after INSERT INTO tmp_contest_weights');

      CALL dolog('backFillNewContestPagesScript', 'dropping and recreating table tmp_geo');
      DROP TABLE IF EXISTS tmp_geo;
      CREATE TEMPORARY TABLE tmp_geo (
        `geographic` VARCHAR(255) DEFAULT NULL,
        PRIMARY KEY (`geographic`)
      ) ENGINE = MEMORY;

      -- If the page has contests on it - i.e. at least one slot is non-null
      CALL dolog('backFillNewContestPagesScript', 'Just before inserting into tmp_geo');
      IF NOT ISNULL(coalesce(p_c1, p_c2, p_c3, p_c4, p_c5, p_b1, p_b2, p_b3, p_b4, p_b5)) THEN
        -- Get all the geographic data for the contests on this page(city, state, country)

        -- $geo_locations = $this->db->select('geographic')->where_in('contest_id', $contests)->get('contest_metadata')->result();
        -- foreach ( $geo_locations as $location)
        -- {
        --  $geographic[] = '"'.$location->geographic.'"';
        -- }

        insert into tmp_geo (`geographic`)
        select `geographic` from contest_metadata where `contest_id` in (p_c1, p_c2, p_c3, p_c4, p_c5, p_b1, p_b2, p_b3, p_b4, p_b5); -- distinct?

        -- Remove the contests already on this page from the weighting table to avoid repeats
        delete from tmp_contest_weights where contest_id in (p_c1, p_c2, p_c3, p_c4, p_c5, p_b1, p_b2, p_b3, p_b4, p_b5);

      ELSEIF NOT ISNULL(p_geo) THEN
        -- If the page has no contests on it but has geographic data, assume the geographic data is a city and attempt to look it up
        -- in the seo_cities table to get state and country

        -- $location = $this->db->where('city', $page->geographic)->get('seo_cities')->row();
        -- if(!empty($location)) {
        --  $geographic = array('"'.$location->city.'"', '"'.$location->state.'"', '"'.$location->country.'"');
        -- }

        insert into tmp_geo (`geographic`)
        select `city` from `seo_cities` where `city` = p_geo
        union
        select `state` from `seo_cities` where `city` = p_geo
        union
        select `country` from `seo_cities` where `city` = p_geo
        ;
      END IF;
      CALL dolog('backFillNewContestPagesScript', 'Just after inserting into tmp_geo');


      CALL dolog('backFillNewContestPagesScript', 'Just before updating tmp_contest_weights');
      -- Contests with matching geographic data and niche data are the most desirable so they get the largest weighting multiplier
      if not isnull(p_geo) and exists(select * from tmp_geo) and not isnull(p_niche_id) then
      update tmp_contest_weights set desireability = 1.15 * desireability where contest_id IN
       (select contest_id from contest_metadata where geographic IN (select * from tmp_geo) AND niche_id = p_niche_id);

      -- Matching niche and contest type are the next most desirable
      elseif not isnull(p_ctype_id) and not isnull(p_niche_id) then
      update tmp_contest_weights set desireability = 1.125 * desireability where contest_id IN
       (select contest_id from contest_metadata where niche_id = p_niche_id AND contest_type_id = p_ctype_id);

      -- Just matching niche is next
      elseif not isnull(p_niche_id) then
      update tmp_contest_weights set desireability = 1.10 * desireability where contest_id IN
       (select contest_id from contest_metadata where niche_id = p_niche_id);

      -- Contest type + geographic data
      elseif not isnull(p_ctype_id) and not isnull(p_geo) then
      update tmp_contest_weights set desireability = 1.075 * desireability where contest_id IN
       (select contest_id from contest_metadata where geographic IN (select * from tmp_geo) AND contest_type_id = p_ctype_id);

      -- Just geographic data
      elseif(not isnull(p_geo) and exists(select * from tmp_geo)) then
      update tmp_contest_weights set desireability = 1.05 * desireability where contest_id IN
       (select contest_id from contest_metadata where geographic IN (select * from tmp_geo));

      -- Just contest type
      elseif(not isnull(p_ctype_id)) then
      update tmp_contest_weights set desireability = 1.025*desireability where contest_id IN
       (select contest_id from contest_metadata where contest_type_id = p_ctype_id);

      end if;
      CALL dolog('backFillNewContestPagesScript', 'Just after updating tmp_contest_weights');

      -- Select the 5 more desirable contests
      CALL dolog('backFillNewContestPagesScript', 'Just before Select the 5 more desirable contests');
      set @d_b1 = (select `contest_id` from `tmp_contest_weights` where id = p_id order by `desireability` desc limit 1 offset 0);
      set @d_b2 = (select `contest_id` from `tmp_contest_weights` where id = p_id order by `desireability` desc limit 1 offset 1);
      set @d_b3 = (select `contest_id` from `tmp_contest_weights` where id = p_id order by `desireability` desc limit 1 offset 2);
      set @d_b4 = (select `contest_id` from `tmp_contest_weights` where id = p_id order by `desireability` desc limit 1 offset 3);
      set @d_b5 = (select `contest_id` from `tmp_contest_weights` where id = p_id order by `desireability` desc limit 1 offset 4);
      CALL dolog('backFillNewContestPagesScript', 'Just after Select the 5 more desirable contests');

      -- Assign the most desirable contests to b1-b5
      CALL dolog('backFillNewContestPagesScript', 'Just before Assign the most desirable contests to b1-b5');
      update seo_contest
      set b1 = d_b1, b2 = d_b2, b3 = d_b3, b4 = d_b4, b5 = d_b5
      where id = p_id;
      CALL dolog('backFillNewContestPagesScript', 'Just after Assign the most desirable contests to b1-b5');

      drop table if exists tmp_contest_weights;
    end loop page_loop;
    close cur_page;
  end seo_contest;

  drop table if exists contest_metadata;
  set returnCode = 0;
  COMMIT;
END$$


DELIMITER ;

-- CALL `backFillNewContestPagesScript`;

-- DROP PROCEDURE IF EXISTS `backFillNewContestPagesScript`;
-- DROP PROCEDURE IF EXISTS `createContestMetadata`;
-- DROP PROCEDURE IF EXISTS `setuptmplog`;
-- DROP PROCEDURE IF EXISTS `saveAndLog`;
