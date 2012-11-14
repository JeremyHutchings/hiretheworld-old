DELIMITER $$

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

    DROP TABLE IF EXISTS contest_metadata;
    CREATE TEMPORARY TABLE contest_metadata (
      `id` INT(11) NOT NULL AUTO_INCREMENT,
      `contest_id` INT(11) NOT NULL,
      `geographic` VARCHAR(255) DEFAULT NULL,
      `niche_id` INT(11) DEFAULT NULL,
      `contest_type_id` INT(11) DEFAULT NULL,
      PRIMARY KEY (`id`)
    );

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
CREATE DEFINER=`root`@`localhost` PROCEDURE `backFillNewContestPagesScript`()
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
    SELECT `id`, `url_fragment`, `geographic`, `niche_id`, `contest_type_id`, `c1`, `c2`, `c3`, `c4`, `c5`, `b1`, `b2`, `b3`, `b4`, `b5`
    FROM `seo_contest`;
    where b1 IS NULL AND b2 IS NULL AND b3 IS NULL AND b4 IS NULL AND b5 is NULL;

    seo_contest: begin
        -- Loop through each page and update it's slots

        DECLARE no_more_pages BOOLEAN DEFAULT FALSE;

        DECLARE CONTINUE HANDLER FOR NOT FOUND SET `no_more_pages` = true;
        OPEN cur_page;
        page_loop: LOOP
            FETCH cur_page
            INTO
                p_id, p_url, p_geo, p_niche_id, p_ctype_id, p_c1, p_c2, p_c3, p_c4, p_c5, p_b1, p_b2, p_b3, p_b4, p_b5;

            IF `no_more_pages` THEN LEAVE page_loop; END IF;

            -- Create a table of all the contests and a weighting on how desirable the contest is for this page, the higher the weight, the more desirable the contest
            DROP TABLE IF EXISTS tmp_contest_weights;
            CREATE TEMPORARY TABLE tmp_contest_weights (
            `contest_id` INT(11) NOT NULL,
            `desireability` FLOAT DEFAULT NULL,
            PRIMARY KEY (`contest_id`)
            ) ENGINE = MEMORY;

            -- Initial weights are 1/the number of times a contest appears in the seo_contest table, frequently appearing contests are less desirable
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

            -- if the page has contests on it - i.e. at least one slot is non-null
            if not isnull(coalesce(p_c1, p_c2, p_c3, p_c4, p_c5, p_b1, p_b2, p_b3, p_b4, p_b5)) then
              -- get all the geographic data for the contests on this page(city, state, country)

              -- $geo_locations = $this->db->select('geographic')->where_in('contest_id', $contests)->get('contest_metadata')->result();
              -- foreach ( $geo_locations as $location)
              -- {
              --   $geographic[] = '"'.$location->geographic.'"';
              -- }

              select `geographic` where `contest_id` in (p_c1, p_c2, p_c3, p_c4, p_c5, p_b1, p_b2, p_b3, p_b4, p_b5);

            elif not isnull(p_geo)
              -- if the page has no contests on it but has geographic data, assume the geographic data is a city and attempt to look it up
              -- in the seo_cities table to get state and country

              -- $location = $this->db->where('city', $page->geographic)->get('seo_cities')->row();
              -- if(!empty($location)) {
              --   $geographic = array('"'.$location->city.'"', '"'.$location->state.'"', '"'.$location->country.'"');
              -- }

              select `city`, `state`, `country` from 'seo_cities' where 'city' = p_geo;



            -- if exists (select * from compas where nombre = nombrecillo and contrasenia = contrilla) then
            --   set resultado = 0;
            -- elif exists (select * from compas where nombre = nombrecillo) then
            --   set resultado = -1;
            -- else
            --   set resultado = -2;
            -- end if;

        END LOOP page_loop;
        CLOSE cur_page;
    end seo_contest;
END$$


DELIMITER ;

call `createContestMetadata`;
call `backFillNewContestPagesScript`;

DROP PROCEDURE IF EXISTS `backFillNewContestPagesScript`;
DROP PROCEDURE IF EXISTS `createContestMetadata`;
