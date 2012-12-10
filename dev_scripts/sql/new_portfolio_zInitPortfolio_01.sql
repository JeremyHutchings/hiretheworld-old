-- -------------------------------------------------------------------------- --
-- In part 2, we generate sets from dead contests. We find distinct contest   --
-- and user pairs and loop through them, creating a set for each one, then    --
-- creating portfolio items from each eligible entry.                         --
--                                                                            --
--                          !! HC SVNT DRACONES !!                            --
-- -------------------------------------------------------------------------- --

ALTER TABLE `portfolio_sets`
DROP PRIMARY KEY
, ADD PRIMARY KEY (`id`)
, DROP INDEX `spid` ;

ALTER TABLE `portfolio_items`
DROP INDEX `spid` ;

DELIMITER $$

-- generate sets and items from contest entries
DROP PROCEDURE IF EXISTS generate_sets_from_contests $$

CREATE PROCEDURE generate_sets_from_contests()
BEGIN

  DECLARE contest_id INT;
  DECLARE user_id INT;
  DECLARE set_id INT;

  DECLARE no_more_rows BOOLEAN;

  -- fetch eligible contests and users pair
  DECLARE contest_user_cur CURSOR FOR
    SELECT DISTINCT p.id, e.designer_id
    FROM dt_projects p
    JOIN dt_entries e ON e.project_id = p.id
    JOIN projects e_sp ON e_sp.project_id = e.spid
    WHERE p.deleted = 0
    AND p.status = 4 -- use only dead projects
    AND e_sp.project_visible = 1; -- deleted, not_interested, withdrawn and old_withdrawn entries have a flag of 0

  -- Make a continue handler for not found
  DECLARE CONTINUE HANDLER FOR NOT FOUND
  BEGIN
    SET no_more_rows = TRUE;
  END;

  -- Catch all the exceptions
  -- DECLARE EXIT HANDLER for SQLEXCEPTION
  -- BEGIN
    -- CALL saveAndLog('generate_sets_from_contests', 'Got exception, bailing!!');  -- save the logs if things go badly
    -- ROLLBACK;
    -- set returnCode = -1;
  -- END;

  OPEN contest_user_cur;
  CONTEST_USER_LOOP: LOOP
    IF no_more_rows THEN
      CLOSE contest_user_cur;
      LEAVE CONTEST_USER_LOOP;
    END IF;
    FETCH contest_user_cur INTO contest_id, user_id;
    INSERT INTO portfolio_sets (
      `contest_id`,
      `title`,
      `description`,
      `last_modified`,
      `user_id`
    )
    SELECT
      contest_id,
      p.name,
      p.public_description,
      DATE_ADD(p.start_date, INTERVAL p.length DAY),
      user_id
    FROM dt_projects p
    WHERE p.id = contest_id;

    SET set_id = LAST_INSERT_ID();

    INSERT INTO portfolio_items (
      user_id,
      set_id,
      description,
      `file_id`
    )
    SELECT
      user_id,
      set_id,
      e.description,
      f.id
    FROM dt_entries e
    JOIN projects e_sp ON e_sp.project_id = e.spid
    JOIN files f ON f.source_id = e.id
    WHERE e.project_id = contest_id
    AND e.designer_id = user_id
    AND f.type = 13
    AND e_sp.project_visible = 1
    ORDER BY e.rating desc;

    #select ps.id, ps.user_id, ps.cover_item_id, ps.title, ps.last_modified from portfolio_sets ps where user_id = user_id and ps.contest_id is not null order by cover_item_id desc limit 10; -- uncomment this to watch the progress, but it will make things slower

  END LOOP;
END$$

DELIMITER ;

CALL generate_sets_from_contests();

DROP PROCEDURE IF EXISTS `generate_sets_from_contests`;

ALTER TABLE portfolio_sets
  ADD KEY (`user_id`),
  ADD UNIQUE KEY `spid` (`spid`);

ALTER TABLE portfolio_items
  ADD KEY (`user_id`),
  ADD KEY (`set_id`),
  ADD UNIQUE KEY `spid` (`spid`);

-- patch cover_item_id for all the sets
UPDATE portfolio_sets AS ps
  INNER JOIN portfolio_items pi on pi.set_id = ps.id
  SET ps.cover_item_id = pi.id;

-- add product tags
INSERT INTO tag_links (
  tag_id,
  source_id
)
SELECT
  tags.id,
  pi.id
FROM tags
INNER JOIN dt_project_types types ON types.name = LOWER(tags.tag_name)
JOIN dt_projects ON dt_projects.project_type_id = types.id
JOIN portfolio_sets ps ON ps.contest_id = dt_projects.id
JOIN portfolio_items pi ON pi.set_id = ps.id;

-- emit a system log entry for each contest that exists in the portfolio_sets table
INSERT INTO system_log (
  modified,
  global_type,
  global_key,
  object_type,
  object_key,
  message_type
)
SELECT DISTINCT
  NOW(),
  1 as global_type,
  dt_projects.spid as global_key,
  2 as object_type,
  dt_projects.id as object_key,
  2300 as message_type -- 2300 is set-generated
FROM dt_projects
  INNER JOIN portfolio_sets on portfolio_sets.contest_id = dt_projects.id;

-- ------------------------------ --
-- create system project records  --
-- ------------------------------ --

-- clear project rows
DELETE FROM projects WHERE project_type IN (81, 82);

-- create new system project rows for new types

INSERT INTO projects
(
  project_visible,
  project_featured,
  project_modified,
  project_type,
  project_job_id,
  project_owner_id,
  project_name,
  project_date
)
SELECT
  IF(visible > 0, 1, 0) AS project_visible,
  featured AS project_featured,
  last_modified AS project_modified,
  81 AS project_type,
  id AS project_job_id,
  user_id AS project_owner_id,
  title AS project_name,
  last_modified AS project_date
FROM portfolio_sets;

INSERT INTO projects
(
  project_visible,
  project_deleted,
  project_featured,
  project_modified,
  project_type,
  project_job_id,
  project_owner_id,
  project_name,
  project_date
)
SELECT
  IF(visible > 0 AND deleted = 0, 1, 0) AS project_visible,
  deleted AS project_deleted,
  featured AS project_featured,
  ddate AS project_modified,
  82 AS project_type,
  id AS project_job_id,
  user_id AS project_owner_id,
  title AS project_name,
  ddate AS project_date
FROM portfolio_items;

-- put the spids back into sets and items
UPDATE portfolio_sets AS t
INNER JOIN projects AS p ON t.id = p.project_job_id AND p.project_type = 81
SET t.spid = p.project_id;

UPDATE portfolio_items AS t
INNER JOIN projects AS p ON t.id = p.project_job_id AND p.project_type = 82
SET t.spid = p.project_id;

-- drop the 'sort' index to portfolio_items and replace it with 'set_id'
ALTER TABLE `portfolio_items` DROP INDEX `sort`,
  DROP INDEX `set_id`,
  ADD INDEX `set_id` USING BTREE(`set_id`, `sort_order`);
