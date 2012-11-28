DROP PROCEDURE IF EXISTS `backfillNewContestPages`;
DROP PROCEDURE IF EXISTS `backfillAllContestPages`;
DROP PROCEDURE IF EXISTS `createContestMetadata`;
-- DROP PROCEDURE IF EXISTS `setupLogging`;
-- DROP PROCEDURE IF EXISTS `setuptmplog`;
-- DROP PROCEDURE IF EXISTS `saveAndLog`;
-- DROP PROCEDURE IF EXISTS `doLog`;

-- Make the seo_contest table support transactions
-- ALTER TABLE seo_contest ENGINE=INNODB;


DELIMITER $$

/*

  Debuggin PROC's, adapted from here:

  http://www.drdobbs.com/database/debugging-mysql-stored-procedures/218100564?pgno=2

 */

-- DROP PROCEDURE IF EXISTS `setupLogging` $$
-- CREATE PROCEDURE `setupLogging`()
-- BEGIN
--   DROP TABLE IF EXISTS tmplog;
--   CREATE TEMPORARY TABLE IF NOT EXISTS tmplog (
--     `id` int(11) NOT NULL AUTO_INCREMENT,
--     `log_time` timestamp DEFAULT CURRENT_TIMESTAMP,
--     `context` varchar(512) DEFAULT '',
--     `msg` varchar(512),
--     PRIMARY KEY (`id`)
--   ) ENGINE = MEMORY;

--   DROP TABLE IF EXISTS log;
--   CREATE TABLE IF NOT EXISTS log (
--     `id` int(11) NOT NULL AUTO_INCREMENT,
--     `log_time` timestamp DEFAULT CURRENT_TIMESTAMP,
--     `context` varchar(512) DEFAULT '',
--     `msg` varchar(512),
--     PRIMARY KEY (`id`)
--   ) ENGINE = MYISAM;
-- END$$

-- DROP PROCEDURE IF EXISTS `setuptmplog` $$
-- CREATE PROCEDURE `setuptmplog`()
-- BEGIN
--   CREATE TEMPORARY TABLE IF NOT EXISTS `tmplog` (
--     `id` int(11) NOT NULL AUTO_INCREMENT,
--     `log_time` timestamp DEFAULT CURRENT_TIMESTAMP,
--     `context` varchar(512) DEFAULT '',
--     `msg` varchar(512),
--     PRIMARY KEY (`id`)
--   ) ENGINE = MEMORY;
-- END$$


-- DROP PROCEDURE IF EXISTS `doLog` $$
-- CREATE PROCEDURE `doLog`(in cxt varchar(512), in logMsg varchar(512))
-- BEGIN
--   DECLARE CONTINUE HANDLER FOR 1146 -- Table not found
--   BEGIN
--     CALL setuptmplog();
--     INSERT INTO `tmplog` (`context`, `msg`) VALUES('doLog', 'resetup tmplog table');
--     INSERT INTO `tmplog` (`context`, `msg`) VALUES(cxt, logMsg);
--   END;

--   INSERT INTO `tmplog` (`context`, `msg`) VALUES(cxt, logMsg);
-- END$$

-- DROP PROCEDURE IF EXISTS `saveAndLog` $$
-- CREATE PROCEDURE `saveAndLog`(in ctx varchar(512), in lastMsg varchar(512))
-- BEGIN
--   -- CALL dolog(ctx, lastMsg);

--   INSERT INTO log (log_time, context, msg)
--     SELECT log_time, context, msg
--     FROM tmplog
--   ;

--   TRUNCATE TABLE tmplog;
-- END$$

-- CREATE PROCEDURE parseAndStoreList(in context int, in i_list varchar (128), out returnCode smallInt)
-- BEGIN
--   DECLARE v_loopIndex default 0;
--   DECLARE EXIT HANDLER for SQLEXCEPTION
--   BEGIN
--     -- CALL saveAndLog(context, 'got exception parsing list');  -- save the logs if things go badly
--     -- set returnCode = -1;
--   END;

--   -- CALL dolog(concat_ws('got list:', i_list));  -- say we got to the start
--   pase_loop: LOOP
--     set v_loopIndex = v_loopIndex + 1;
--     -- CALL dolog(concat_wc(',', 'at loop iteration ',  v_loopIndex);  -- say we got to nth iteration
--     -- actually do the parsing, or whatever
--   END LOOOP parse_loop;
--   -- set returnCode = 0;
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

  -- CALL dolog('createContestMetadata', 'started createContestMetadata');

  DROP TABLE IF EXISTS `contest_metadata`;
  -- CREATE TEMPORARY TABLE `contest_metadata` (
  CREATE TABLE `contest_metadata` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `contest_id` int(11) NOT NULL,
    `geographic` varchar(255) DEFAULT NULL,
    `niche_id` int(11) DEFAULT NULL,
    `contest_type_id` int(11) DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_geo` (`geographic`),
    KEY `idx_niche` (`niche_id`),
    KEY `idx_niche_contest_type` (`niche_id`,`contest_type_id`)
  ) ENGINE = MEMORY;
  -- CALL dolog('createContestMetadata', 'Created TABLE contest_metadata');

  -- CALL dolog('createContestMetadata', 'Starting inserts');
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
  -- CALL dolog('createContestMetadata', 'Insert 1 done');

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
  -- CALL dolog('createContestMetadata', 'Insert 2 done');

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
  -- CALL dolog('createContestMetadata', 'Insert 3 done');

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
  -- CALL dolog('createContestMetadata', 'Insert 4 done');

  -- CALL dolog('createContestMetadata', 'Done');

END$$



/*
 * backfillNewContestPages
 *
 * This function sets the backfilled contests(columns b1-b5) on all pages in the seo_contest table
 * The algorithm weights all available contests based on the number of pages they appear on and how relevant the contest is to the current page
 * The factors that determine relevance is the same geographic area(city, state, country), the same niches, and the same contest types
 * This should create a relatively even distribution of contests on SEO pages
 *
 * Converted to SQL to see if it runs better on large data sets
 * (i.e. doesn't eat 4GB ram, take 3 days, like the PHP backfillNewContestPages currently does.)
 *
 */
DROP PROCEDURE IF EXISTS `backfillNewContestPages` $$
CREATE DEFINER=`root`@`localhost` PROCEDURE `backfillNewContestPages`()
bfncp:BEGIN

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

  -- Gigantic error handler, because MySQL is shit.
  -- Edit to change EXIT to CONTINUE if required, e.g.: NOT FOUND ... */

  DECLARE EXIT HANDLER FOR 1000
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_HASHCHK) hashchk");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1001
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_NISAMCHK) isamchk");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1002
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_NO) NO");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1003
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_YES) YES");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1004
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_CREATE_FILE) Can't create file '%s' (errn");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1005
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_CREATE_TABLE) Can't create table '%s' (errn");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1006
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_CREATE_DB) Can't create database '%s' (errn");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1007
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_DB_CREATE_EXISTS) Can't create database '%s'; database exists");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1008
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_DB_DROP_EXISTS) Can't drop database '%s'; database doesn't exist");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1012
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_FIND_SYSTEM_REC) Can't read record in system table");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1013
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_GET_STAT) Can't get status of '%s' (errn");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1014
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_GET_WD) Can't get working directory (errn");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1015
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_LOCK) Can't lock file (errn");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1016
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_OPEN_FILE) Can't open fil");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1017
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_FILE_NOT_FOUND) Can't find fil");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1018
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_READ_DIR) Can't read dir of '%s' (errn");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1019
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_SET_WD) Can't change dir to '%s' (errn");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1020
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CHECKREAD) Record has changed since last read in table '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1021
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_DISK_FULL) Disk full (%s); waiting for someone to free some space...");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1022
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "23000 (ER_DUP_KEY) Can't write; duplicate key in table '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1027
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_FILE_USED) '%s' is locked against change");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1028
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_FILSORT_ABORT) Sort aborted");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1029
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_FORM_NOT_FOUND) View '%s' doesn't exist for '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1030
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_GET_ERRNO) Got error %d from storage engine");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1031
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_ILLEGAL_HA) Table storage engine for '%s' doesn't have this option");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1032
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_KEY_NOT_FOUND) Can't find record in '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1033
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_NOT_FORM_FILE) Incorrect information in fil");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1034
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_NOT_KEYFILE) Incorrect key file for table '%s'; try to repair it");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1035
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_OLD_KEYFILE) Old key file for table '%s'; repair it!");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1036
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_OPEN_AS_READONLY) Table '%s' is read only");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1037
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY001 (ER_OUTOFMEMORY) Out of memory; restart server and try again (needed %d bytes)");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1038
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY001 (ER_OUT_OF_SORTMEMORY) Out of sort memory; increase server sort buffer size");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1039
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_UNEXPECTED_EOF) Unexpected EOF found when reading file '%s' (errn");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1040
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "08004 (ER_CON_COUNT_ERROR) Too many connections");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1041
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_OUT_OF_RESOURCES) Out of memory; check if mysqld or some other process uses all available memory; if not, you may have to use 'ulimit' to allow mysqld to use more memory or you can add more swap space");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1042
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "08S01 (ER_BAD_HOST_ERROR) Can't get hostname for your address");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1043
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "08S01 (ER_HANDSHAKE_ERROR) Bad handshake");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1044
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_DBACCESS_DENIED_ERROR) Access denied for user '%s'@'%s' to database '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1045
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "28000 (ER_ACCESS_DENIED_ERROR) Access denied for user '%s'@'%s' (using passwor");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1046
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "3D000 (ER_NO_DB_ERROR) No database selected");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1047
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "08S01 (ER_UNKNOWN_COM_ERROR) Unknown command");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1048
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "23000 (ER_BAD_NULL_ERROR) Column '%s' cannot be null");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1049
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_BAD_DB_ERROR) Unknown database '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1050
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42S01 (ER_TABLE_EXISTS_ERROR) Table '%s' already exists");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE CONTINUE HANDLER FOR 1051
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42S02 (ER_BAD_TABLE_ERROR) Unknown table '%s'");
    -- -- ROLLBACK;
    -- -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1052
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "23000 (ER_NON_UNIQ_ERROR) Column '%s' in %s is ambiguous");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1053
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "08S01 (ER_SERVER_SHUTDOWN) Server shutdown in progress");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1054
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42S22 (ER_BAD_FIELD_ERROR) Unknown column '%s' in '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1055
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_WRONG_FIELD_WITH_GROUP) '%s' isn't in GROUP BY");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1056
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_WRONG_GROUP_FIELD) Can't group on '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1057
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_WRONG_SUM_SELECT) Statement has sum functions and columns in same statement");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1058
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "21S01 (ER_WRONG_VALUE_COUNT) Column count doesn't match value count");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1059
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_TOO_LONG_IDENT) Identifier name '%s' is too long");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1060
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42S21 (ER_DUP_FIELDNAME) Duplicate column name '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1061
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_DUP_KEYNAME) Duplicate key name '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1062
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "23000 (ER_DUP_ENTRY) Duplicate entry '%s' for key '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1063
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_WRONG_FIELD_SPEC) Incorrect column specifier for column '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1064
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_PARSE_ERROR) %s near '%s' at line %d");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1065
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_EMPTY_QUERY) Query was empty");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1066
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_NONUNIQ_TABLE) Not unique table/alia");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1067
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_INVALID_DEFAULT) Invalid default value for '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1068
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_MULTIPLE_PRI_KEY) Multiple primary key defined");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1069
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_TOO_MANY_KEYS) Too many keys specified; max %d keys allowed");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1070
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_TOO_MANY_KEY_PARTS) Too many key parts specified; max %d parts allowed");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1071
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_TOO_LONG_KEY) Specified key was too long; max key length is %d bytes");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1072
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_KEY_COLUMN_DOES_NOT_EXITS) Key column '%s' doesn't exist in table");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1073
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_BLOB_USED_AS_KEY) BLOB column '%s' can't be used in key specification with the used table type");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1074
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_TOO_BIG_FIELDLENGTH) Column length too big for column '%s' (max = %d); use BLOB or TEXT instead");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1075
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_WRONG_AUTO_KEY) Incorrect table definition; there can be only one auto column and it must be defined as a key");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1076
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_READY) %");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1077
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_NORMAL_SHUTDOWN) %");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1078
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_GOT_SIGNAL) %");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1079
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_SHUTDOWN_COMPLETE) %");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1080
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "08S01 (ER_FORCING_CLOSE) %");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1081
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "08S01 (ER_IPSOCK_ERROR) Can't create IP socket");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1082
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42S12 (ER_NO_SUCH_INDEX) Table '%s' has no index like the one used in CREATE INDEX; recreate the table");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1083
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_WRONG_FIELD_TERMINATORS) Field separator argument is not what is expected; check the manual");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1084
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_BLOBS_AND_NO_TERMINATED) You can't use fixed rowlength with BLOBs; please use 'fields terminated by'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1085
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_TEXTFILE_NOT_READABLE) The file '%s' must be in the database directory or be readable by all");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1086
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_FILE_EXISTS_ERROR) File '%s' already exists");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1087
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_LOAD_INFO) Record");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1088
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_ALTER_INFO) Record");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1089
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_WRONG_SUB_KEY) Incorrect sub part key; the used key part isn't a string, the used length is longer than the key part, or the storage engine doesn't support unique sub keys");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1090
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_CANT_REMOVE_ALL_FIELDS) You can't delete all columns with ALTER TABLE; use DROP TABLE instead");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1091
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_CANT_DROP_FIELD_OR_KEY) Can't DROP '%s'; check that column/key exists");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1092
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_INSERT_INFO) Record");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1093
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_UPDATE_TABLE_USED) You can't specify target table '%s' for update in FROM clause");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1094
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_NO_SUCH_THREAD) Unknown thread i");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1095
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_KILL_DENIED_ERROR) You are not owner of thread %lu");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1096
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_NO_TABLES_USED) No tables used");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1097
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_TOO_BIG_SET) Too many strings for column %s and SET");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1098
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_NO_UNIQUE_LOGFILE) Can't generate a unique log-filename %s.(1-999)");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1099
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_TABLE_NOT_LOCKED_FOR_WRITE) Table '%s' was locked with a READ lock and can't be updated");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1100
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_TABLE_NOT_LOCKED) Table '%s' was not locked with LOCK TABLES");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1101
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_BLOB_CANT_HAVE_DEFAULT) BLOB/TEXT column '%s' can't have a default value");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1102
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_WRONG_DB_NAME) Incorrect database name '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1103
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_WRONG_TABLE_NAME) Incorrect table name '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1104
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_TOO_BIG_SELECT) The SELECT would examine more than MAX_JOIN_SIZE rows; check your WHERE and use SET SQL_BIG_SELECTS=1 or SET SQL_MAX_JOIN_SIZE=# if the SELECT is okay");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1105
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_UNKNOWN_ERROR) Unknown error");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1106
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_UNKNOWN_PROCEDURE) Unknown procedure '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1107
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_WRONG_PARAMCOUNT_TO_PROCEDURE) Incorrect parameter count to procedure '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1108
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_WRONG_PARAMETERS_TO_PROCEDURE) Incorrect parameters to procedure '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1109
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42S02 (ER_UNKNOWN_TABLE) Unknown table '%s' in %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1110
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_FIELD_SPECIFIED_TWICE) Column '%s' specified twice");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1111
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_INVALID_GROUP_FUNC_USE) Invalid use of group function");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1112
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_UNSUPPORTED_EXTENSION) Table '%s' uses an extension that doesn't exist in this MySQL version");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1113
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_TABLE_MUST_HAVE_COLUMNS) A table must have at least 1 column");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1114
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_RECORD_FILE_FULL) The table '%s' is full");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1115
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_UNKNOWN_CHARACTER_SET) Unknown character se");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1116
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_TOO_MANY_TABLES) Too many tables; MySQL can only use %d tables in a join");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1117
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_TOO_MANY_FIELDS) Too many columns");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1118
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_TOO_BIG_ROWSIZE) Row size too large. The maximum row size for the used table type, not counting BLOBs, is %ld. You have to change some columns to TEXT or BLOBs");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1119
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_STACK_OVERRUN) Thread stack overru");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1120
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_WRONG_OUTER_JOIN) Cross dependency found in OUTER JOIN; examine your ON conditions");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1121
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_NULL_COLUMN_IN_INDEX) Column '%s' is used with UNIQUE or INDEX but is not defined as NOT NULL");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1122
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_FIND_UDF) Can't load function '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1123
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_INITIALIZE_UDF) Can't initialize function '%s'; %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1124
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_UDF_NO_PATHS) No paths allowed for shared library");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1125
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_UDF_EXISTS) Function '%s' already exists");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1126
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_OPEN_LIBRARY) Can't open shared library '%s' (errn");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1127
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_FIND_DL_ENTRY) Can't find symbol '%s' in library");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1128
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_FUNCTION_NOT_DEFINED) Function '%s' is not defined");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1129
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_HOST_IS_BLOCKED) Host '%s' is blocked because of many connection errors; unblock with 'mysqladmin flush-hosts'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1130
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_HOST_NOT_PRIVILEGED) Host '%s' is not allowed to connect to this MySQL server");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1131
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_PASSWORD_ANONYMOUS_USER) You are using MySQL as an anonymous user and anonymous users are not allowed to change passwords");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1132
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_PASSWORD_NOT_ALLOWED) You must have privileges to update tables in the mysql database to be able to change passwords for others");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1133
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_PASSWORD_NO_MATCH) Can't find any matching row in the user table");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1134
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_UPDATE_INFO) Rows matche");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1135
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_CREATE_THREAD) Can't create a new thread (errno %d); if you are not out of available memory, you can consult the manual for a possible OS-dependent bug");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1136
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "21S01 (ER_WRONG_VALUE_COUNT_ON_ROW) Column count doesn't match value count at row %ld");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1137
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_REOPEN_TABLE) Can't reopen table");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1138
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "22004 (ER_INVALID_USE_OF_NULL) Invalid use of NULL value");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1139
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_REGEXP_ERROR) Got error '%s' from regexp");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1140
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_MIX_OF_GROUP_FUNC_AND_FIELDS) Mixing of GROUP columns (MIN(),MAX(),COUNT(),...) with no GROUP columns is illegal if there is no GROUP BY clause");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1141
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_NONEXISTING_GRANT) There is no such grant defined for user '%s' on host '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1142
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_TABLEACCESS_DENIED_ERROR) %s command denied to user '%s'@'%s' for table '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1143
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_COLUMNACCESS_DENIED_ERROR) %s command denied to user '%s'@'%s' for column '%s' in table '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1144
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_ILLEGAL_GRANT_FOR_TABLE) Illegal GRANT/REVOKE command; please consult the manual to see which privileges can be used");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1145
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_GRANT_WRONG_HOST_OR_USER) The host or user argument to GRANT is too long");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1146
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42S02 (ER_NO_SUCH_TABLE) Table '%s.%s' doesn't exist");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1147
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_NONEXISTING_TABLE_GRANT) There is no such grant defined for user '%s' on host '%s' on table '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1148
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_NOT_ALLOWED_COMMAND) The used command is not allowed with this MySQL version");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1149
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SYNTAX_ERROR) You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1150
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_DELAYED_CANT_CHANGE_LOCK) Delayed insert thread couldn't get requested lock for table %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1151
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_TOO_MANY_DELAYED_THREADS) Too many delayed threads in use");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1152
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "08S01 (ER_ABORTING_CONNECTION) Aborted connection %ld to d");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1153
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "08S01 (ER_NET_PACKET_TOO_LARGE) Got a packet bigger than 'max_allowed_packet' bytes");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1154
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "08S01 (ER_NET_READ_ERROR_FROM_PIPE) Got a read error from the connection pipe");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1155
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "08S01 (ER_NET_FCNTL_ERROR) Got an error from fcntl()");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1156
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "08S01 (ER_NET_PACKETS_OUT_OF_ORDER) Got packets out of order");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1157
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "08S01 (ER_NET_UNCOMPRESS_ERROR) Couldn't uncompress communication packet");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1158
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "08S01 (ER_NET_READ_ERROR) Got an error reading communication packets");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1159
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "08S01 (ER_NET_READ_INTERRUPTED) Got timeout reading communication packets");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1160
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "08S01 (ER_NET_ERROR_ON_WRITE) Got an error writing communication packets");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1161
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "08S01 (ER_NET_WRITE_INTERRUPTED) Got timeout writing communication packets");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1162
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_TOO_LONG_STRING) Result string is longer than 'max_allowed_packet' bytes");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1163
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_TABLE_CANT_HANDLE_BLOB) The used table type doesn't support BLOB/TEXT columns");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1164
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_TABLE_CANT_HANDLE_AUTO_INCREMENT) The used table type doesn't support AUTO_INCREMENT columns");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1165
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_DELAYED_INSERT_TABLE_LOCKED) INSERT DELAYED can't be used with table '%s' because it is locked with LOCK TABLES");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1166
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_WRONG_COLUMN_NAME) Incorrect column name '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1167
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_WRONG_KEY_COLUMN) The used storage engine can't index column '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1168
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_WRONG_MRG_TABLE) All tables in the MERGE table are not identically defined");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1169
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "23000 (ER_DUP_UNIQUE) Can't write, because of unique constraint, to table '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1170
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_BLOB_KEY_WITHOUT_LENGTH) BLOB/TEXT column '%s' used in key specification without a key length");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1171
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_PRIMARY_CANT_HAVE_NULL) All parts of a PRIMARY KEY must be NOT NULL; if you need NULL in a key, use UNIQUE instead");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1172
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_TOO_MANY_ROWS) Result consisted of more than one row");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1173
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_REQUIRES_PRIMARY_KEY) This table type requires a primary key");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1174
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_NO_RAID_COMPILED) This version of MySQL is not compiled with RAID support");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1175
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_UPDATE_WITHOUT_KEY_IN_SAFE_MODE) You are using safe update mode and you tried to update a table without a WHERE that uses a KEY column");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1176
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_KEY_DOES_NOT_EXITS) Key '%s' doesn't exist in table '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1177
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_CHECK_NO_SUCH_TABLE) Can't open table");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1178
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_CHECK_NOT_IMPLEMENTED) The storage engine for the table doesn't support %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1179
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "25000 (ER_CANT_DO_THIS_DURING_AN_TRANSACTION) You are not allowed to execute this command in a transaction");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1180
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_ERROR_DURING_COMMIT) Got error %d during COMMIT");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1181
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_ERROR_DURING_ROLLBACK) Got error %d during ROLLBACK");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1182
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_ERROR_DURING_FLUSH_LOGS) Got error %d during FLUSH_LOGS");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1183
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_ERROR_DURING_CHECKPOINT) Got error %d during CHECKPOINT");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1184
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "08S01 (ER_NEW_ABORTING_CONNECTION) Aborted connection %ld to d");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1185
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_DUMP_NOT_IMPLEMENTED) The storage engine for the table does not support binary table dump");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1186
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_FLUSH_MASTER_BINLOG_CLOSED) Binlog closed, cannot RESET MASTER");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1187
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_INDEX_REBUILD) Failed rebuilding the index of dumped table '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1189
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "08S01 (ER_MASTER_NET_READ) Net error reading from master");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1190
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "08S01 (ER_MASTER_NET_WRITE) Net error writing to master");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1191
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_FT_MATCHING_KEY_NOT_FOUND) Can't find FULLTEXT index matching the column list");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1192
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_LOCK_OR_ACTIVE_TRANSACTION) Can't execute the given command because you have active locked tables or an active transaction");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1193
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_UNKNOWN_SYSTEM_VARIABLE) Unknown system variable '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1194
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CRASHED_ON_USAGE) Table '%s' is marked as crashed and should be repaired");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1195
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CRASHED_ON_REPAIR) Table '%s' is marked as crashed and last (automatic?) repair failed");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1196
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_WARNING_NOT_COMPLETE_ROLLBACK) Some non-transactional changed tables couldn't be rolled back");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1197
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_TRANS_CACHE_FULL) Multi-statement transaction required more than 'max_binlog_cache_size' bytes of storage; increase this mysqld variable and try again");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1198
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_SLAVE_MUST_STOP) This operation cannot be performed with a running slave; run STOP SLAVE first");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1199
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_SLAVE_NOT_RUNNING) This operation requires a running slave; configure slave and do START SLAVE");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1200
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_BAD_SLAVE) The server is not configured as slave; fix in config file or with CHANGE MASTER TO");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1201
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_MASTER_INFO) Could not initialize master info structure; more error messages can be found in the MySQL error log");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1202
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_SLAVE_THREAD) Could not create slave thread; check system resources");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1203
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_TOO_MANY_USER_CONNECTIONS) User %s already has more than 'max_user_connections' active connections");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1204
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_SET_CONSTANTS_ONLY) You may only use constant expressions with SET");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1205
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_LOCK_WAIT_TIMEOUT) Lock wait timeout exceeded; try restarting transaction");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1206
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_LOCK_TABLE_FULL) The total number of locks exceeds the lock table size");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1207
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "25000 (ER_READ_ONLY_TRANSACTION) Update locks cannot be acquired during a READ UNCOMMITTED transaction");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1208
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_DROP_DB_WITH_READ_LOCK) DROP DATABASE not allowed while thread is holding global read lock");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1209
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CREATE_DB_WITH_READ_LOCK) CREATE DATABASE not allowed while thread is holding global read lock");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1210
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_WRONG_ARGUMENTS) Incorrect arguments to %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1211
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_NO_PERMISSION_TO_CREATE_USER) '%s'@'%s' is not allowed to create new users");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1212
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_UNION_TABLES_IN_DIFFERENT_DIR) Incorrect table definition; all MERGE tables must be in the same database");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1213
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "40001 (ER_LOCK_DEADLOCK) Deadlock found when trying to get lock; try restarting transaction");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1214
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_TABLE_CANT_HANDLE_FT) The used table type doesn't support FULLTEXT indexes");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1215
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANNOT_ADD_FOREIGN) Cannot add foreign key constraint");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1216
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "23000 (ER_NO_REFERENCED_ROW) Cannot add or update a child ro");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1217
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "23000 (ER_ROW_IS_REFERENCED) Cannot delete or update a parent ro");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1221
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_WRONG_USAGE) Incorrect usage of %s and %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1222
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "21000 (ER_WRONG_NUMBER_OF_COLUMNS_IN_SELECT) The used SELECT statements have a different number of columns");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1223
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_UPDATE_WITH_READLOCK) Can't execute the query because you have a conflicting read lock");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1224
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_MIXING_NOT_ALLOWED) Mixing of transactional and non-transactional tables is disabled");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1225
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_DUP_ARGUMENT) Option '%s' used twice in statement");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1226
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_USER_LIMIT_REACHED) User '%s' has exceeded the '%s' resource (current valu");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1227
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SPECIFIC_ACCESS_DENIED_ERROR) Access denied; you need the %s privilege for this operation");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1228
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_LOCAL_VARIABLE) Variable '%s' is a SESSION variable and can't be used with SET GLOBAL");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1229
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_GLOBAL_VARIABLE) Variable '%s' is a GLOBAL variable and should be set with SET GLOBAL");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1230
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_NO_DEFAULT) Variable '%s' doesn't have a default value");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1231
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_WRONG_VALUE_FOR_VAR) Variable '%s' can't be set to the value of '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1232
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_WRONG_TYPE_FOR_VAR) Incorrect argument type to variable '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1233
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_VAR_CANT_BE_READ) Variable '%s' can only be set, not read");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1234
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_CANT_USE_OPTION_HERE) Incorrect usage/placement of '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1235
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_NOT_SUPPORTED_YET) This version of MySQL doesn't yet support '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1236
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_MASTER_FATAL_ERROR_READING_BINLOG) Got fatal error %");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1237
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_SLAVE_IGNORED_TABLE) Slave SQL thread ignored the query because of replicate-*-table rules");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1238
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_INCORRECT_GLOBAL_LOCAL_VAR) Variable '%s' is a %s variable");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1239
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_WRONG_FK_DEF) Incorrect foreign key definition for '%s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1240
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_KEY_REF_DO_NOT_MATCH_TABLE_REF) Key reference and table reference don't match");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1241
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "21000 (ER_OPERAND_COLUMNS) Operand should contain %d column(s)");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1242
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "21000 (ER_SUBQUERY_NO_1_ROW) Subquery returns more than 1 row");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1243
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_UNKNOWN_STMT_HANDLER) Unknown prepared statement handler (%.*s) given to %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1244
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CORRUPT_HELP_DB) Help database is corrupt or does not exist");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1245
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CYCLIC_REFERENCE) Cyclic reference on subqueries");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1246
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_AUTO_CONVERT) Converting column '%s' from %s to %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1247
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42S22 (ER_ILLEGAL_REFERENCE) Reference '%s' not supported (%s)");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1248
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_DERIVED_MUST_HAVE_ALIAS) Every derived table must have its own alias");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1249
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "01000 (ER_SELECT_REDUCED) Select %u was reduced during optimization");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1250
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_TABLENAME_NOT_ALLOWED_HERE) Table '%s' from one of the SELECTs cannot be used in %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1251
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "08004 (ER_NOT_SUPPORTED_AUTH_MODE) Client does not support authentication protocol requested by server; consider upgrading MySQL client");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1252
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SPATIAL_CANT_HAVE_NULL) All parts of a SPATIAL index must be NOT NULL");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1253
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_COLLATION_CHARSET_MISMATCH) COLLATION '%s' is not valid for CHARACTER SET '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1254
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_SLAVE_WAS_RUNNING) Slave is already running");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1255
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_SLAVE_WAS_NOT_RUNNING) Slave already has been stopped");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1256
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_TOO_BIG_FOR_UNCOMPRESS) Uncompressed data size too large; the maximum size is %d (probably, length of uncompressed data was corrupted)");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1257
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_ZLIB_Z_MEM_ERROR) ZLI");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1258
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_ZLIB_Z_BUF_ERROR) ZLI");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1259
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_ZLIB_Z_DATA_ERROR) ZLI");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1260
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CUT_VALUE_GROUP_CONCAT) %d line(s) were cut by GROUP_CONCAT()");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1261
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "01000 (ER_WARN_TOO_FEW_RECORDS) Row %ld doesn't contain data for all columns");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1262
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "01000 (ER_WARN_TOO_MANY_RECORDS) Row %ld was truncated; it contained more data than there were input columns");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1263
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "22004 (ER_WARN_NULL_TO_NOTNULL) Column set to default value; NULL supplied to NOT NULL column '%s' at row %ld");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1264
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "22003 (ER_WARN_DATA_OUT_OF_RANGE) Out of range value for column '%s' at row %ld");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1265
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "01000 (WARN_DATA_TRUNCATED) Data truncated for column '%s' at row %ld");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1266
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_WARN_USING_OTHER_HANDLER) Using storage engine %s for table '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1267
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_AGGREGATE_2COLLATIONS) Illegal mix of collations (%s,%s) and (%s,%s) for operation '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1268
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_DROP_USER) Cannot drop one or more of the requested users");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1269
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_REVOKE_GRANTS) Can't revoke all privileges for one or more of the requested users");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1270
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_AGGREGATE_3COLLATIONS) Illegal mix of collations (%s,%s), (%s,%s), (%s,%s) for operation '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1271
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_AGGREGATE_NCOLLATIONS) Illegal mix of collations for operation '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1272
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_VARIABLE_IS_NOT_STRUCT) Variable '%s' is not a variable component (can't be used as XXXX.variable_name)");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1273
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_UNKNOWN_COLLATION) Unknown collatio");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1274
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_SLAVE_IGNORED_SSL_PARAMS) SSL parameters in CHANGE MASTER are ignored because this MySQL slave was compiled without SSL support; they can be used later if MySQL slave with SSL is started");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1275
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_SERVER_IS_IN_SECURE_AUTH_MODE) Server is running in --secure-auth mode, but '%s'@'%s' has a password in the old format; please change the password to the new format");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1276
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_WARN_FIELD_RESOLVED) Field or reference '%s%s%s%s%s' of SELECT #%d was resolved in SELECT #%d");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1277
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_BAD_SLAVE_UNTIL_COND) Incorrect parameter or combination of parameters for START SLAVE UNTIL");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1278
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_MISSING_SKIP_SLAVE) It is recommended to use --skip-slave-start when doing step-by-step replication with START SLAVE UNTIL; otherwise, you will get problems if you get an unexpected slave's mysqld restart");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1279
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_UNTIL_COND_IGNORED) SQL thread is not to be started so UNTIL options are ignored");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1280
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_WRONG_NAME_FOR_INDEX) Incorrect index name '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1281
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_WRONG_NAME_FOR_CATALOG) Incorrect catalog name '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1282
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_WARN_QC_RESIZE) Query cache failed to set size %lu; new query cache size is %lu");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1283
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_BAD_FT_COLUMN) Column '%s' cannot be part of FULLTEXT index");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1284
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_UNKNOWN_KEY_CACHE) Unknown key cache '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1285
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_WARN_HOSTNAME_WONT_WORK) MySQL is started in --skip-name-resolve mode; you must restart it without this switch for this grant to work");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1286
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_UNKNOWN_STORAGE_ENGINE) Unknown table engine '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1287
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_UNUSED_1) '%s' is deprecated; use '%s' instead");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1288
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_NON_UPDATABLE_TABLE) The target table %s of the %s is not updatable");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1289
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_FEATURE_DISABLED) The '%s' feature is disabled; you need MySQL built with '%s' to have it working");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1290
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_OPTION_PREVENTS_STATEMENT) The MySQL server is running with the %s option so it cannot execute this statement");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1291
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_DUPLICATED_VALUE_IN_TYPE) Column '%s' has duplicated value '%s' in %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1292
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "22007 (ER_TRUNCATED_WRONG_VALUE) Truncated incorrect %s valu");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1293
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_TOO_MUCH_AUTO_TIMESTAMP_COLS) Incorrect table definition; there can be only one TIMESTAMP column with CURRENT_TIMESTAMP in DEFAULT or ON UPDATE clause");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1294
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_INVALID_ON_UPDATE) Invalid ON UPDATE clause for '%s' column");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1295
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_UNSUPPORTED_PS) This command is not supported in the prepared statement protocol yet");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1296
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_GET_ERRMSG) Got error %d '%s' from %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1297
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_GET_TEMPORARY_ERRMSG) Got temporary error %d '%s' from %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1298
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_UNKNOWN_TIME_ZONE) Unknown or incorrect time zon");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1299
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_WARN_INVALID_TIMESTAMP) Invalid TIMESTAMP value in column '%s' at row %ld");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1300
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_INVALID_CHARACTER_STRING) Invalid %s character strin");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1301
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_WARN_ALLOWED_PACKET_OVERFLOWED) Result of %s() was larger than max_allowed_packet (%ld) - truncated");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1302
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CONFLICTING_DECLARATIONS) Conflicting declaration");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1303
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "2F003 (ER_SP_NO_RECURSIVE_CREATE) Can't create a %s from within another stored routine");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1304
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_ALREADY_EXISTS) %s %s already exists");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1305
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_DOES_NOT_EXIST) %s %s does not exist");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1306
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_SP_DROP_FAILED) Failed to DROP %s %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1307
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_SP_STORE_FAILED) Failed to CREATE %s %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1308
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_LILABEL_MISMATCH) %s with no matching labe");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1309
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_LABEL_REDEFINE) Redefining label %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1310
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_LABEL_MISMATCH) End-label %s without match");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1311
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "01000 (ER_SP_UNINIT_VAR) Referring to uninitialized variable %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1312
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "0A000 (ER_SP_BADSELECT) PROCEDURE %s can't return a result set in the given context");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1313
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_BADRETURN) RETURN is only allowed in a FUNCTION");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1314
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "0A000 (ER_SP_BADSTATEMENT) %s is not allowed in stored procedures");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1315
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_UPDATE_LOG_DEPRECATED_IGNORED) The update log is deprecated and replaced by the binary log; SET SQL_LOG_UPDATE has been ignored");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1316
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_UPDATE_LOG_DEPRECATED_TRANSLATED) The update log is deprecated and replaced by the binary log; SET SQL_LOG_UPDATE has been translated to SET SQL_LOG_BIN");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1317
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "70100 (ER_QUERY_INTERRUPTED) Query execution was interrupted");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1318
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_WRONG_NO_OF_ARGS) Incorrect number of arguments for %s %s; expected %u, got %u");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1319
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_COND_MISMATCH) Undefined CONDITIO");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1320
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_NORETURN) No RETURN found in FUNCTION %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1321
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "2F005 (ER_SP_NORETURNEND) FUNCTION %s ended without RETURN");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1322
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_BAD_CURSOR_QUERY) Cursor statement must be a SELECT");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1323
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_BAD_CURSOR_SELECT) Cursor SELECT must not have INTO");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1324
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_CURSOR_MISMATCH) Undefined CURSO");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1325
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "24000 (ER_SP_CURSOR_ALREADY_OPEN) Cursor is already open");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1326
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "24000 (ER_SP_CURSOR_NOT_OPEN) Cursor is not open");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1327
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_UNDECLARED_VAR) Undeclared variabl");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1328
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_SP_WRONG_NO_OF_FETCH_ARGS) Incorrect number of FETCH variables");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  -- DECLARE CONTINUE HANDLER FOR 1329
  -- BEGIN
  --   -- CALL saveAndLog('backfillNewContestPages', "02000 (ER_SP_FETCH_NO_DATA) No data - zero rows fetched, selected, or processed");
  --   -- ROLLBACK;
  --   -- set returnCode = -1;
  -- END;

  DECLARE EXIT HANDLER FOR 1330
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_DUP_PARAM) Duplicate paramete");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1331
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_DUP_VAR) Duplicate variabl");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1332
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_DUP_COND) Duplicate conditio");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1333
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_DUP_CURS) Duplicate curso");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1334
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_SP_CANT_ALTER) Failed to ALTER %s %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1335
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "0A000 (ER_SP_SUBSELECT_NYI) Subquery value not supported");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1336
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "0A000 (ER_STMT_NOT_ALLOWED_IN_SF_OR_TRG) %s is not allowed in stored function or trigger");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1337
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_VARCOND_AFTER_CURSHNDLR) Variable or condition declaration after  cursor or handler declaration");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1338
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_CURSOR_AFTER_HANDLER) Cursor declaration after  handler declaration");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1339
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "20000 (ER_SP_CASE_NOT_FOUND) Case not found for CASE statement");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1340
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_FPARSER_TOO_BIG_FILE) Configuration file '%s' is too big");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1341
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_FPARSER_BAD_HEADER) Malformed file type header in file '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1342
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_FPARSER_EOF_IN_COMMENT) Unexpected end of file while parsing comment '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1344
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_FPARSER_EOF_IN_UNKNOWN_PARAMETER) Unexpected end of file while skipping unknown parameter '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1345
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_VIEW_NO_EXPLAIN) EXPLAIN/SHOW can not be issued; lacking privileges for underlying table");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1346
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_FRM_UNKNOWN_TYPE) File '%s' has unknown type '%s' in its header");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1347
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_WRONG_OBJECT) '%s.%s' is not %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1348
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_NONUPDATEABLE_COLUMN) Column '%s' is not updatable");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1349
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_VIEW_SELECT_DERIVED) View's SELECT contains a subquery in the FROM clause");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1350
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_VIEW_SELECT_CLAUSE) View's SELECT contains a '%s' clause");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1351
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_VIEW_SELECT_VARIABLE) View's SELECT contains a variable or parameter");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1352
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_VIEW_SELECT_TMPTABLE) View's SELECT refers to a temporary table '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1353
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_VIEW_WRONG_LIST) View's SELECT and view's field list have different column counts");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1354
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_WARN_VIEW_MERGE) View merge algorithm can't be used here for now (assumed undefined algorithm)");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1355
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_WARN_VIEW_WITHOUT_KEY) View being updated does not have complete key of underlying table in it");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1356
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_VIEW_INVALID) View '%s.%s' references invalid table(s) or column(s) or function(s) or definer/invoker of view lack rights to use them");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1357
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_SP_NO_DROP_SP) Can't drop or alter a %s from within another stored routine");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1358
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_SP_GOTO_IN_HNDLR) GOTO is not allowed in a stored procedure handler");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1359
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_TRG_ALREADY_EXISTS) Trigger already exists");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1360
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_TRG_DOES_NOT_EXIST) Trigger does not exist");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1361
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_TRG_ON_VIEW_OR_TEMP_TABLE) Trigger's '%s' is view or temporary table");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1362
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_TRG_CANT_CHANGE_ROW) Updating of %s row is not allowed in %strigger");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1363
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_TRG_NO_SUCH_ROW_IN_TRG) There is no %s row in %s trigger");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1364
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_NO_DEFAULT_FOR_FIELD) Field '%s' doesn't have a default value");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1365
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "22012 (ER_DIVISION_BY_ZERO) Division by 0");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1366
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_TRUNCATED_WRONG_VALUE_FOR_FIELD) Incorrect %s valu");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1367
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "22007 (ER_ILLEGAL_VALUE_FOR_TYPE) Illegal %s '%s' value found during parsing");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1368
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_VIEW_NONUPD_CHECK) CHECK OPTION on non-updatable view '%s.%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1369
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_VIEW_CHECK_FAILED) CHECK OPTION failed '%s.%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1370
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_PROCACCESS_DENIED_ERROR) %s command denied to user '%s'@'%s' for routine '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1371
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_RELAY_LOG_FAIL) Failed purging old relay log");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1372
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_PASSWD_LENGTH) Password hash should be a %d-digit hexadecimal number");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1373
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_UNKNOWN_TARGET_BINLOG) Target log not found in binlog index");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1374
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_IO_ERR_LOG_INDEX_READ) I/O error reading log index file");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1375
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_BINLOG_PURGE_PROHIBITED) Server configuration does not permit binlog purge");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1376
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_FSEEK_FAIL) Failed on fseek()");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1377
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_BINLOG_PURGE_FATAL_ERR) Fatal error during log purge");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1378
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_LOG_IN_USE) A purgeable log is in use, will not purge");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1379
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_LOG_PURGE_UNKNOWN_ERR) Unknown error during log purge");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1380
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_RELAY_LOG_INIT) Failed initializing relay log positio");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1381
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_NO_BINARY_LOGGING) You are not using binary logging");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1382
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_RESERVED_SYNTAX) The '%s' syntax is reserved for purposes internal to the MySQL server");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1383
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_WSAS_FAILED) WSAStartup Failed");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1384
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_DIFF_GROUPS_PROC) Can't handle procedures with different groups yet");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1385
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_NO_GROUP_FOR_PROC) Select must have a group with this procedure");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1386
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_ORDER_WITH_PROC) Can't use ORDER clause with this procedure");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1387
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_LOGGING_PROHIBIT_CHANGING_OF) Binary logging and replication forbid changing the global server %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1388
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_NO_FILE_MAPPING) Can't map fil");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1389
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_WRONG_MAGIC) Wrong magic in %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1390
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_PS_MANY_PARAM) Prepared statement contains too many placeholders");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1391
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_KEY_PART_0) Key part '%s' length cannot be 0");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1392
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_VIEW_CHECKSUM) View text checksum failed");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1393
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_VIEW_MULTIUPDATE) Can not modify more than one base table through a join view '%s.%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1394
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_VIEW_NO_INSERT_FIELD_LIST) Can not insert into join view '%s.%s' without fields list");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1395
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_VIEW_DELETE_MERGE_VIEW) Can not delete from join view '%s.%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1396
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANNOT_USER) Operation %s failed for %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1397
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "XAE04 (ER_XAER_NOTA) XAER_NOT");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1398
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "XAE05 (ER_XAER_INVAL) XAER_INVA");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1399
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "XAE07 (ER_XAER_RMFAIL) XAER_RMFAI");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1400
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "XAE09 (ER_XAER_OUTSIDE) XAER_OUTSID");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1401
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "XAE03 (ER_XAER_RMERR) XAER_RMER");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1402
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "XA100 (ER_XA_RBROLLBACK) XA_RBROLLBAC");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1403
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_NONEXISTING_PROC_GRANT) There is no such grant defined for user '%s' on host '%s' on routine '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1404
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_PROC_AUTO_GRANT_FAIL) Failed to grant EXECUTE and ALTER ROUTINE privileges");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1405
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_PROC_AUTO_REVOKE_FAIL) Failed to revoke all privileges to dropped routine");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1406
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "22001 (ER_DATA_TOO_LONG) Data too long for column '%s' at row %ld");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1407
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_BAD_SQLSTATE) Bad SQLSTAT");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1408
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_STARTUP) %");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1409
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_LOAD_FROM_FIXED_SIZE_ROWS_TO_VAR) Can't load value from file with fixed size rows to variable");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1410
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_CANT_CREATE_USER_WITH_GRANT) You are not allowed to create a user with GRANT");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1411
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_WRONG_VALUE_FOR_TYPE) Incorrect %s valu");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1412
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_TABLE_DEF_CHANGED) Table definition has changed, please retry transaction");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1413
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_DUP_HANDLER) Duplicate handler declared in the same block");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1414
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_NOT_VAR_ARG) OUT or INOUT argument %d for routine %s is not a variable");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1415
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "0A000 (ER_SP_NO_RETSET) Not allowed to return a result set from a %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1416
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "22003 (ER_CANT_CREATE_GEOMETRY_OBJECT) Cannot get geometry object from data you send to the GEOMETRY field");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1417
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_FAILED_ROUTINE_BREAK_BINLOG) A routine failed and has neither NO SQL nor READS SQL DATA in its declaration and binary logging is enabled; if non-transactional tables were updated, the binary log will miss their changes");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1418
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_BINLOG_UNSAFE_ROUTINE) This function has none of DETERMINISTIC, NO SQL, or READS SQL DATA in its declaration and binary logging is enabled (you *might* want to use the less safe log_bin_trust_function_creators variable)");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1419
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_BINLOG_CREATE_ROUTINE_NEED_SUPER) You do not have the SUPER privilege and binary logging is enabled (you *might* want to use the less safe log_bin_trust_function_creators variable)");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1420
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_EXEC_STMT_WITH_OPEN_CURSOR) You can't execute a prepared statement which has an open cursor associated with it. Reset the statement to re-execute it.");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1421
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_STMT_HAS_NO_OPEN_CURSOR) The statement (%lu) has no open cursor.");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1422
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_COMMIT_NOT_ALLOWED_IN_SF_OR_TRG) Explicit or implicit commit is not allowed in stored function or trigger.");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1423
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_NO_DEFAULT_FOR_VIEW_FIELD) Field of view '%s.%s' underlying table doesn't have a default value");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1424
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_SP_NO_RECURSION) Recursive stored functions and triggers are not allowed.");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1425
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_TOO_BIG_SCALE) Too big scale %d specified for column '%s'. Maximum is %d.");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1426
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_TOO_BIG_PRECISION) Too big precision %d specified for column '%s'. Maximum is %d.");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1427
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_M_BIGGER_THAN_D) For float(M,D), double(M,D) or decimal(M,D), M must be >= D (column '%s').");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1428
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_WRONG_LOCK_OF_SYSTEM_TABLE) You can't combine write-locking of system '%s.%s' table with other tables");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1429
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CONNECT_TO_FOREIGN_DATA_SOURCE) Unable to connect to foreign data sourc");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1430
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_QUERY_ON_FOREIGN_DATA_SOURCE) There was a problem processing the query on the foreign data source. Data source erro");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1431
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_FOREIGN_DATA_SOURCE_DOESNT_EXIST) The foreign data source you are trying to reference does not exist. Data source erro");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1432
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_FOREIGN_DATA_STRING_INVALID_CANT_CREATE) Can't create federated table. The data source connection string '%s' is not in the correct format");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1433
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_FOREIGN_DATA_STRING_INVALID) The data source connection string '%s' is not in the correct format");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1434
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_CREATE_FEDERATED_TABLE) Can't create federated table. Foreign data src erro");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1435
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_TRG_IN_WRONG_SCHEMA) Trigger in wrong schema");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1436
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_STACK_OVERRUN_NEED_MORE) Thread stack overru");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1437
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_TOO_LONG_BODY) Routine body for '%s' is too long");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1438
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_WARN_CANT_DROP_DEFAULT_KEYCACHE) Cannot drop default keycache");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1439
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_TOO_BIG_DISPLAYWIDTH) Display width out of range for column '%s' (max = %d)");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1440
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "XAE08 (ER_XAER_DUPID) XAER_DUPI");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1441
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "22008 (ER_DATETIME_FUNCTION_OVERFLOW) Datetime functio");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1442
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_UPDATE_USED_TABLE_IN_SF_OR_TRG) Can't update table '%s' in stored function/trigger because it is already used by statement which invoked this stored function/trigger.");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1443
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_VIEW_PREVENT_UPDATE) The definition of table '%s' prevents operation %s on table '%s'.");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1444
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_PS_NO_RECURSION) The prepared statement contains a stored routine call that refers to that same statement. It's not allowed to execute a prepared statement in such a recursive manner");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1445
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_SP_CANT_SET_AUTOCOMMIT) Not allowed to set autocommit from a stored function or trigger");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1446
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_MALFORMED_DEFINER) Definer is not fully qualified");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1447
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_VIEW_FRM_NO_USER) View '%s'.'%s' has no definer information (old table format). Current user is used as definer. Please recreate the view!");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1448
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_VIEW_OTHER_USER) You need the SUPER privilege for creation view with '%s'@'%s' definer");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1449
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_NO_SUCH_USER) There is no '%s'@'%s' registered");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1450
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_FORBID_SCHEMA_CHANGE) Changing schema from '%s' to '%s' is not allowed.");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1451
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "23000 (ER_ROW_IS_REFERENCED_2) Cannot delete or update a parent ro");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1452
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "23000 (ER_NO_REFERENCED_ROW_2) Cannot add or update a child ro");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1453
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_BAD_VAR_SHADOW) Variable '%s' must be quoted with `...`, or renamed");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1454
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_TRG_NO_DEFINER) No definer attribute for trigger '%s'.'%s'. The trigger will be activated under the authorization of the invoker, which may have insufficient privileges. Please recreate the trigger.");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1455
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_OLD_FILE_FORMAT) '%s' has an old format, you should re-create the '%s' object(s)");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1456
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_SP_RECURSION_LIMIT) Recursive limit %d (as set by the max_sp_recursion_depth variable) was exceeded for routine %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1457
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_SP_PROC_TABLE_CORRUPT) Failed to load routine %s. The table mysql.proc is missing, corrupt, or contains bad data (internal code %d)");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1458
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_PARTITION_REQUIRES_VALUES_ERROR) %s PARTITIONING requires definition of VALUES %s for each partition");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1459
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_PARTITION_WRONG_VALUES_ERROR) Only %s PARTITIONING can use VALUES %s in partition definition");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1460
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_PARTITION_MAXVALUE_ERROR) MAXVALUE can only be used in last partition definition");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1461
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_PARTITION_SUBPARTITION_ERROR) Subpartitions can only be hash partitions and by key");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1462
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_PARTITION_SUBPART_MIX_ERROR) Must define subpartitions on all partitions if on one partition");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1463
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_PARTITION_WRONG_NO_PART_ERROR) Wrong number of partitions defined, mismatch with previous setting");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1464
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_PARTITION_WRONG_NO_SUBPART_ERROR) Wrong number of subpartitions defined, mismatch with previous setting");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1465
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CONST_EXPR_IN_PARTITION_FUNC_ERROR) Constant/Random expression in (sub)partitioning function is not allowed");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1466
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_NO_CONST_EXPR_IN_RANGE_OR_LIST_ERROR) Expression in RANGE/LIST VALUES must be constant");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1467
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_FIELD_NOT_FOUND_PART_ERROR) Field in list of fields for partition function not found in table");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1468
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_LIST_OF_FIELDS_ONLY_IN_HASH_ERROR) List of fields is only allowed in KEY partitions");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1469
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_INCONSISTENT_PARTITION_INFO_ERROR) The partition info in the frm file is not consistent with what can be written into the frm file");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1470
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_PARTITION_FUNC_NOT_ALLOWED_ERROR) The %s function returns the wrong type");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1471
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_PARTITIONS_MUST_BE_DEFINED_ERROR) For %s partitions each partition must be defined");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1472
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_RANGE_NOT_INCREASING_ERROR) VALUES LESS THAN value must be strictly increasing for each partition");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1473
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_INCONSISTENT_TYPE_OF_FUNCTIONS_ERROR) VALUES value must be of same type as partition function");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1474
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_MULTIPLE_DEF_CONST_IN_LIST_PART_ERROR) Multiple definition of same constant in list partitioning");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1475
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_PARTITION_ENTRY_ERROR) Partitioning can not be used stand-alone in query");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1476
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_MIX_HANDLER_ERROR) The mix of handlers in the partitions is not allowed in this version of MySQL");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1477
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_PARTITION_NOT_DEFINED_ERROR) For the partitioned engine it is necessary to define all %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1478
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_TOO_MANY_PARTITIONS_ERROR) Too many partitions (including subpartitions) were defined");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1479
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_SUBPARTITION_ERROR) It is only possible to mix RANGE/LIST partitioning with HASH/KEY partitioning for subpartitioning");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1480
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_CREATE_HANDLER_FILE) Failed to create specific handler file");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1481
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_BLOB_FIELD_IN_PART_FUNC_ERROR) A BLOB field is not allowed in partition function");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1482
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_UNIQUE_KEY_NEED_ALL_FIELDS_IN_PF) A %s need to include all fields in the partition function");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1483
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_NO_PARTS_ERROR) Number of %s = 0 is not an allowed value");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1484
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_PARTITION_MGMT_ON_NONPARTITIONED) Partition management on a not partitioned table is not possible");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1485
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_FOREIGN_KEY_ON_PARTITIONED) Foreign key condition is not yet supported in conjunction with partitioning");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1487
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_DROP_LAST_PARTITION) Cannot remove all partitions, use DROP TABLE instead");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1488
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_COALESCE_ONLY_ON_HASH_PARTITION) COALESCE PARTITION can only be used on HASH/KEY partitions");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1489
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_REORG_HASH_ONLY_ON_SAME_NO) REORGANISE PARTITION can only be used to reorganise partitions not to change their numbers");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1490
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_REORG_NO_PARAM_ERROR) REORGANISE PARTITION without parameters can only be used on auto-partitioned tables using HASH PARTITIONs");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1491
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_ONLY_ON_RANGE_LIST_PARTITION) %s PARTITION can only be used on RANGE/LIST partitions");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1492
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_ADD_PARTITION_SUBPART_ERROR) Trying to Add partition(s) with wrong number of subpartitions");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1493
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_ADD_PARTITION_NO_NEW_PARTITION) At least one partition must be added");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1494
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_COALESCE_PARTITION_NO_PARTITION) At least one partition must be coalesced");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1495
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_REORG_PARTITION_NOT_EXIST) More partitions to reorganise than there are partitions");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1496
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_SAME_NAME_PARTITION) Duplicate partition name %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1497
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_NO_BINLOG_ERROR) It is not allowed to shut off binlog on this command");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1498
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CONSECUTIVE_REORG_PARTITIONS) When reorganising a set of partitions they must be in consecutive order");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1499
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_REORG_OUTSIDE_RANGE) Reorganize of range partitions cannot change total ranges except for last partition where it can extend the range");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1500
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_PARTITION_FUNCTION_FAILURE) Partition function not supported in this version for this handler");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1501
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_PART_STATE_ERROR) Partition state cannot be defined from CREATE/ALTER TABLE");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1502
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_LIMITED_PART_RANGE) The %s handler only supports 32 bit integers in VALUES");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1503
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_PLUGIN_IS_NOT_LOADED) Plugin '%s' is not loaded");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1504
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_WRONG_VALUE) Incorrect %s valu");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1505
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_NO_PARTITION_FOR_GIVEN_VALUE) Table has no partition for value %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1506
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_FILEGROUP_OPTION_ONLY_ONCE) It is not allowed to specify %s more than once");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1507
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CREATE_FILEGROUP_FAILED) Failed to create %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1508
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_DROP_FILEGROUP_FAILED) Failed to drop %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1509
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_TABLESPACE_AUTO_EXTEND_ERROR) The handler doesn't support autoextend of tablespaces");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1510
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_WRONG_SIZE_NUMBER) A size parameter was incorrectly specified, either number or on the form 10M");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1511
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_SIZE_OVERFLOW_ERROR) The size number was correct but we don't allow the digit part to be more than 2 billion");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1512
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_ALTER_FILEGROUP_FAILED) Failed to alte");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1513
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_BINLOG_ROW_LOGGING_FAILED) Writing one row to the row-based binary log failed");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1514
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_BINLOG_ROW_WRONG_TABLE_DEF) Table definition on master and slave does not match");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1515
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_BINLOG_ROW_RBR_TO_SBR) Slave running with --log-slave-updates must use row-based binary logging to be able to replicate row-based binary log events");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1516
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_EVENT_ALREADY_EXISTS) Event '%s' already exists");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1518
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_EVENT_DOES_NOT_EXIST) Unknown event '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1519
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_EVENT_CANT_ALTER) Failed to alter event '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1520
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_EVENT_DROP_FAILED) Failed to drop %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1521
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_EVENT_INTERVAL_NOT_POSITIVE_OR_TOO_BIG) INTERVAL is either not positive or too big");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1522
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_EVENT_ENDS_BEFORE_STARTS) ENDS is either invalid or before STARTS");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1523
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_EVENT_EXEC_TIME_IN_THE_PAST) Activation (AT) time is in the past");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1524
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_EVENT_OPEN_TABLE_FAILED) Failed to open mysql.event");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1525
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_EVENT_NEITHER_M_EXPR_NOR_M_AT) No datetime expression provided");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1526
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_COL_COUNT_DOESNT_MATCH_CORRUPTED) Column count of mysql.%s is wrong. Expected %d, found %d. Table probably corrupted");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1527
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANNOT_LOAD_FROM_TABLE) Cannot load from mysql.%s. Table probably corrupted. See error log.");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1528
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_EVENT_CANNOT_DELETE) Failed to delete the event from mysql.event");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1530
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_EVENT_SAME_NAME) Same old and new event name");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1531
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_EVENT_DATA_TOO_LONG) Data for column '%s' too long");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1532
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_DROP_INDEX_FK) Cannot drop index '%s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1533
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_WRITE_LOCK_LOG_TABLE) You can't write-lock a log table. Only read access is possible.");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1534
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_CANT_READ_LOCK_LOG_TABLE) You can't use usual read lock with log tables. Try READ LOCAL instead.");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1535
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_WRONG_NAME) Incorrect routine name '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1536
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "23000 (ER_FOREIGN_DUPLICATE_KEY) Upholding foreign key constraints for table '%s', entry '%s', key %d would lead to a duplicate entry");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1537
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_COL_COUNT_DOESNT_MATCH_PLEASE_UPDATE) Column count of mysql.%s is wrong. Expected %d, found %d. Created with MySQL %d, now running %d. Please use scripts/mysql_fix_privilege_tables");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1538
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_TABLE_NEEDS_UPGRADE) Table upgrade required. Please do REPAIR TABLE `%s` to fix it!");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1539
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_ILLEGAL_HA_CREATE_OPTION) Table storage engine '%s' does not support the create option '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1540
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "25001 (ER_CANT_CHANGE_TX_ISOLATION) Transaction isolation level can't be changed while a transaction is in progress");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1541
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_WARN_DEPRECATED) The syntax '%s' is deprecated and will be removed in MySQL %s. Please use %s instead.");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1542
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 (ER_SP_NO_AGGREGATE) AGGREGATE is not supported for stored functions");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1543
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_TEMP_TABLE_PREVENTS_SWITCH_OUT_OF_RBR) Cannot switch out of the row-based binary log format when the session has open temporary tables");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1544
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_STORED_FUNCTION_PREVENTS_SWITCH_BINLOG_FORMAT) Cannot change the binary logging format inside a stored function or trigger");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1545
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_NDB_CANT_SWITCH_BINLOG_FORMAT) The NDB cluster engine does not support changing the binlog format on the fly yet");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR 1546
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 (ER_PARTITION_NO_TEMPORARY) Cannot create temporary table with partitions");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;


  DECLARE EXIT HANDLER FOR SQLSTATE '23000'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "23000 ER_DUP_KEY Can't write; duplicate key in table '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE 'HY001'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY001 ER_OUTOFMEMORY Out of memory; restart server and try again (needed %d bytes)");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE 'HY000'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "HY000 ER_UNEXPECTED_EOF Unexpected EOF found when reading file '%s' (errno: %d)");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '08004'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "08004 ER_CON_COUNT_ERROR Unexpected EOF found when reading file '%s' (errno: %d)");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '08S01'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "08S01 ER_BAD_HOST_ERROR Out of memory; check if mysqld or some other process uses all available memory; if not, you may have to use 'ulimit' to allow mysqld to use more memory or you can add more swap space");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '28000'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "28000 ER_ACCESS_DENIED_ERROR Access denied for user '%s'@'%s' to database '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '3D000'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "3D000 ER_NO_DB_ERROR Access denied for user '%s'@'%s' (using password: %s)");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '42S01'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42S01 ER_TABLE_EXISTS_ERROR Unknown database '%s'");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '42S02'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42S02 ER_BAD_TABLE_ERROR Table '%s' already exists");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '42S22'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42S22 ER_BAD_FIELD_ERROR Server shutdown in progress");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '21S01'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "21S01 ER_WRONG_VALUE_COUNT Statement has sum functions and columns in same statement");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '42S21'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42S21 ER_DUP_FIELDNAME Identifier name '%s' is too long");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '42S12'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42S12 ER_NO_SUCH_INDEX Can't create IP socket");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '25000'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "25000 ER_CANT_DO_THIS_DURING_AN_TRANSACTION The storage engine for the table doesn't support %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '40001'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "40001 ER_LOCK_DEADLOCK Deadlock found when trying to get lock; try restarting transaction");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '21000'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "21000 ER_WRONG_NUMBER_OF_COLUMNS_IN_SELECT The used SELECT statements have a different number of columns");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '01000'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "01000 ER_WARN_TOO_FEW_RECORDS Row %ld doesn't contain data for all columns");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '22004'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "22004 ER_WARN_NULL_TO_NOTNULL Row %ld was truncated; it contained more data than there were input columns");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '2F003'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "2F003 ER_SP_NO_RECURSIVE_CREATE Can't create a %s from within another stored routine");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '0A000'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "0A000 ER_SP_BADSELECT PROCEDURE %s can't return a result set in the given context");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '70100'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "70100 ER_QUERY_INTERRUPTED Query execution was interrupted");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '42000'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "42000 ER_SP_WRONG_NO_OF_ARGS Query execution was interrupted");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '2F005'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "2F005 ER_SP_NORETURNEND No RETURN found in FUNCTION %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '22012'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "22012 ER_DIVISION_BY_ZERO Field '%s' doesn't have a default value");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '22007'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "22007 ER_ILLEGAL_VALUE_FOR_TYPE Incorrect %s value: '%s' for column '%s' at row %ld");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE 'XAE04'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "XAE04 ER_XAER_NOTA Operation %s failed for %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE 'XAE07'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "XAE07 ER_XAER_RMFAIL XAER_RMFAIL: The command cannot be executed when global transaction is in the %s state");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE 'XAE09'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "XAE09 ER_XAER_OUTSIDE XAER_RMFAIL: The command cannot be executed when global transaction is in the %s state");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE 'XAE03'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "XAE03 ER_XAER_RMERR XAER_OUTSIDE: Some work is done outside global transaction");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE 'XA100'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "XA100 ER_XA_RBROLLBACK XAER_RMERR: Fatal error occurred in the transaction branch - check your data for consistency");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '22001'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "22001 ER_DATA_TOO_LONG Data too long for column '%s' at row %ld");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '22003'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "22003 ER_CANT_CREATE_GEOMETRY_OBJECT Not allowed to return a result set from a %s");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE 'XAE08'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "XAE08 ER_XAER_DUPID Display width out of range for column '%s' (max = %d)");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  DECLARE EXIT HANDLER FOR SQLSTATE '22008'
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', "22008 ER_DATETIME_FUNCTION_OVERFLOW XAER_DUPID: The XID already exists");
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  -- Gigantic error handler ends.


  DECLARE EXIT HANDLER for SQLEXCEPTION
  BEGIN
    -- CALL saveAndLog('backfillNewContestPages', 'Got exception, bailing!!');  -- save the logs if things go badly
    -- ROLLBACK;
    -- set returnCode = -1;
  END;


  -- START TRANSACTION;
  -- CALL dolog('backfillNewContestPages', 'started backfillNewContestPages');

  -- CALL dolog('backfillNewContestPages', 'Just before CALL `createContestMetadata`');
  CALL `createContestMetadata`;
  -- CALL dolog('backfillNewContestPages', 'Just after  CALL `createContestMetadata`');

  seo_contest: begin
    -- Loop through each page and update it's slots

    DECLARE no_more_pages BOOLEAN DEFAULT FALSE;
    DECLARE v_loopIndex INT DEFAULT 0;

    DECLARE CONTINUE HANDLER FOR NOT FOUND SET no_more_pages = true;
    OPEN cur_page;

    page_loop: LOOP
      SET v_loopIndex = v_loopIndex + 1;
      FETCH cur_page
      INTO
        p_id, p_url, p_geo, p_niche_id, p_ctype_id, p_c1, p_c2, p_c3, p_c4, p_c5, p_b1, p_b2, p_b3, p_b4, p_b5;

      -- CALL dolog('backfillNewContestPages', CONCAT_WS(': ', 'at loop iteration',  v_loopIndex, 'Processing page', p_id));

      IF no_more_pages THEN
        -- CALL saveAndLog('backfillNewContestPages', 'No More Pages!');
        LEAVE page_loop;
      END IF;


      -- CALL dolog('backfillNewContestPages', 'p_id, p_url, p_geo, p_niche_id, p_ctype_id, p_c1, p_c2, p_c3, p_c4, p_c5, p_b1, p_b2, p_b3, p_b4, p_b5');
      -- CALL dolog('backfillNewContestPages', CONCAT_WS(', ', p_id, p_url, p_geo, p_niche_id, p_ctype_id, p_c1, p_c2, p_c3, p_c4, p_c5, p_b1, p_b2, p_b3, p_b4, p_b5));

      -- Create a table of all the contests and a weighting on how desirable the contest is for this page, the higher the weight, the more desirable the contest
      -- CALL dolog('backfillNewContestPages', 'dropping and recreating table tmp_contest_weights');
      DROP TABLE IF EXISTS tmp_contest_weights;
      CREATE TABLE tmp_contest_weights (
        `contest_id` INT(11) NOT NULL,
        `desireability` FLOAT DEFAULT NULL,
        PRIMARY KEY (`contest_id`)
      ) ENGINE = MEMORY;

      -- Initial weights are 1/the number of times a contest appears in the seo_contest table, frequently appearing contests are less desirable
      -- CALL dolog('backfillNewContestPages', 'Just before INSERT INTO tmp_contest_weights');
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
      -- CALL dolog('backfillNewContestPages', 'Just after  INSERT INTO tmp_contest_weights');
      -- CALL dolog('backfillNewContestPages', 'Just before dropping and recreating table tmp_geo');
      DROP TABLE IF EXISTS tmp_geo;
      CREATE TEMPORARY TABLE tmp_geo (
        `geographic` VARCHAR(255) DEFAULT NULL,
        PRIMARY KEY (`geographic`)
      ) ENGINE = MEMORY;

      -- If the page has contests on it - i.e. at least one slot is non-null
      -- CALL dolog('backfillNewContestPages', 'Just after  dropping and recreating table tmp_geo');
      IF NOT ISNULL(coalesce(p_c1, p_c2, p_c3, p_c4, p_c5, p_b1, p_b2, p_b3, p_b4, p_b5)) THEN
        -- CALL dolog('backfillNewContestPages', 'ISNULL(coalesce(p_c1, p_c2, p_c3, p_c4, p_c5, p_b1, p_b2, p_b3, p_b4, p_b5)');
        -- Get all the geographic data for the contests on this page (city, state, country)

        -- CALL dolog('backfillNewContestPages', 'Just before insert into tmp_geo');
        INSERT INTO tmp_geo (`geographic`)
        SELECT DISTINCT `geographic` FROM `contest_metadata`
        WHERE `contest_id` IN (p_c1, p_c2, p_c3, p_c4, p_c5, p_b1, p_b2, p_b3, p_b4, p_b5);
        -- CALL dolog('backfillNewContestPages', 'Just after  insert into tmp_geo');

        -- Remove the contests already on this page from the weighting table to avoid repeats
        -- CALL dolog('backfillNewContestPages', 'Just before delete from tmp_contest_weights');
        delete from tmp_contest_weights where contest_id in (p_c1, p_c2, p_c3, p_c4, p_c5, p_b1, p_b2, p_b3, p_b4, p_b5);
        -- CALL dolog('backfillNewContestPages', 'Just after  delete from tmp_contest_weights');

      ELSEIF NOT ISNULL(p_geo) THEN
        -- CALL dolog('backfillNewContestPages', 'NOT ISNULL(p_geo)');
        -- If the page has no contests on it but has geographic data, assume the geographic data is a city and attempt to look it up
        -- in the seo_cities table to get state and country

        -- CALL dolog('backfillNewContestPages', 'Just before insert into tmp_geo');
        insert into tmp_geo (`geographic`)
        select `city` from `seo_cities` where `city` = p_geo
        union
        select `state` from `seo_cities` where `city` = p_geo
        union
        select `country` from `seo_cities` where `city` = p_geo
        ;
        -- CALL dolog('backfillNewContestPages', 'Just after  insert into tmp_geo');
      END IF;
      -- CALL dolog('backfillNewContestPages', 'Just after  tmp_geo stuff');


      -- CALL dolog('backfillNewContestPages', 'Just before updating tmp_contest_weights');
      -- Contests with matching geographic data and niche data are the most desirable so they get the largest weighting multiplier
      IF NOT ISNULL(p_geo) and exists(select * from tmp_geo) and not isnull(p_niche_id) THEN
        -- CALL dolog('backfillNewContestPages', 'if 1');
        update tmp_contest_weights set desireability = 1.15 * desireability where contest_id IN
       (select distinct contest_id from contest_metadata where geographic IN (select geographic from tmp_geo) AND niche_id = p_niche_id);

      -- Matching niche and contest type are the next most desirable
      ELSEIF NOT ISNULL(p_ctype_id) and not isnull(p_niche_id) THEN
        -- CALL dolog('backfillNewContestPages', 'if 2');
        update tmp_contest_weights set desireability = 1.125 * desireability where contest_id IN
       (select distinct contest_id from contest_metadata where niche_id = p_niche_id AND contest_type_id = p_ctype_id);

      -- Just matching niche is next
      ELSEIF NOT ISNULL(p_niche_id) THEN
        -- CALL dolog('backfillNewContestPages', 'if 3');
        update tmp_contest_weights set desireability = 1.10 * desireability where contest_id IN
       (select distinct contest_id from contest_metadata where niche_id = p_niche_id);

      -- Contest type + geographic data
      ELSEIF NOT ISNULL(p_ctype_id) and not isnull(p_geo) THEN
        -- CALL dolog('backfillNewContestPages', 'if 4');
        update tmp_contest_weights set desireability = 1.075 * desireability where contest_id IN
       (select distinct contest_id from contest_metadata where geographic IN (select geographic from tmp_geo) AND contest_type_id = p_ctype_id);

      -- Just geographic data
      ELSEIF(not isnull(p_geo) and exists(select * from tmp_geo)) THEN
        -- CALL dolog('backfillNewContestPages', 'if 5');
        update tmp_contest_weights set desireability = 1.05 * desireability where contest_id IN
       (select distinct contest_id from contest_metadata where geographic IN (select geographic from tmp_geo));

      -- Just contest type
      ELSEIF(not isnull(p_ctype_id)) THEN
        -- CALL dolog('backfillNewContestPages', 'if 6');
        update tmp_contest_weights set desireability = 1.025 * desireability where contest_id IN
       (select distinct contest_id from contest_metadata where contest_type_id = p_ctype_id);

      END IF;
      -- CALL dolog('backfillNewContestPages', 'Just after  updating tmp_contest_weights');

      -- Select the 5 more desirable contests
      -- Assign the most desirable contests to b1-b5
      -- CALL dolog('backfillNewContestPages', 'Just before Assign the most desirable contests to b1-b5');
      -- TODO: pretty sure you could do this in one query, rather than using 5 subqueries.
      update seo_contest set
        b1 = (select `contest_id` from `tmp_contest_weights` order by `desireability` desc, `contest_id` desc limit 1 offset 0),
        b2 = (select `contest_id` from `tmp_contest_weights` order by `desireability` desc, `contest_id` desc limit 1 offset 1),
        b3 = (select `contest_id` from `tmp_contest_weights` order by `desireability` desc, `contest_id` desc limit 1 offset 2),
        b4 = (select `contest_id` from `tmp_contest_weights` order by `desireability` desc, `contest_id` desc limit 1 offset 3),
        b5 = (select `contest_id` from `tmp_contest_weights` order by `desireability` desc, `contest_id` desc limit 1 offset 4)
      where id = p_id;

      -- CALL dolog('backfillNewContestPages', 'Just after  Assign the most desirable contests to b1-b5');

      -- CALL dolog('backfillNewContestPages', 'Just before drop table if exists tmp_contest_weights');
      drop table if exists tmp_contest_weights;
      -- CALL dolog('backfillNewContestPages', 'Just after  drop table if exists tmp_contest_weights');
      -- CALL dolog('backfillNewContestPages', 'end loop page_loop');
    end loop page_loop;
    close cur_page;
  end seo_contest;

  drop table if exists contest_metadata;
  -- set returnCode = 0;
  -- COMMIT;
END$$


/*
 * backfillAllContestPages
 *
 * Removes all backfilled contests from seo contest pages and re-backfills to get a better distribution
 *
 */
DROP PROCEDURE IF EXISTS `backfillAllContestPages` $$
CREATE DEFINER=`root`@`localhost` PROCEDURE `backfillAllContestPages`()
BEGIN

  DECLARE EXIT HANDLER for SQLEXCEPTION
  BEGIN
    -- CALL saveAndLog('backfillAllContestPages', 'Got exception, bailing!!');  -- save the logs if things go badly
    -- ROLLBACK;
    -- set returnCode = -1;
  END;

  -- START TRANSACTION;

  -- CALL dolog('backfillAllContestPages', 'Just before resetting b1 - b5');
  update `seo_contest` set `b1` = NULL, `b2` = NULL, `b3` = NULL, `b4` = NULL, `b5` = NULL;
  -- CALL dolog('backfillAllContestPages', 'Just after  resetting b1 - b5');
  -- CALL dolog('backfillAllContestPages', 'Just before calling backfillNewContestPages');
  CALL backfillNewContestPages(@returnCode);
  -- CALL dolog('backfillAllContestPages', 'Just after  calling backfillNewContestPages');

  -- Clean up
  DROP TABLE IF EXISTS contest_metadata;
  DROP TABLE IF EXISTS tmp_geo;
  DROP TABLE IF EXISTS tmp_contest_weights;

  -- COMMIT;

END$$


DELIMITER ;


-- DROP TABLE IF EXISTS tmplog;
-- DROP TABLE IF EXISTS log;

-- CALL `setupLogging`;
-- CALL `backfillNewContestPages`;

-- DROP PROCEDURE IF EXISTS `backfillNewContestPages`;
-- DROP PROCEDURE IF EXISTS `createContestMetadata`;
-- DROP PROCEDURE IF EXISTS `setuptmplog`;
-- DROP PROCEDURE IF EXISTS `saveAndLog`;
