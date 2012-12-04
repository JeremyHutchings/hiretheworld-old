-- restore backed up portfolio_items table

-- First we check for the existence of p_items_bak; if it errors out,
-- comment out the next 4 lines. It just means you don't have the back
-- up table, which is created in the next step
SELECT 1 FROM portfolio_items_bak LIMIT 1;
DROP TABLE IF EXISTS portfolio_items;
CREATE TABLE portfolio_items LIKE portfolio_items_bak;
INSERT `portfolio_items` SELECT * FROM `portfolio_items_bak`;

-- back-up portfolio_items table before mucking around with it
DROP TABLE IF EXISTS portfolio_items_bak;
CREATE TABLE portfolio_items_bak LIKE portfolio_items;
INSERT `portfolio_items_bak` SELECT * FROM `portfolio_items`;

-- clear the sets table -- it shouldn't have anything in it
TRUNCATE TABLE portfolio_sets;

-- create sets around existing portfolio_items
INSERT INTO `portfolio_sets` (
  user_id,
  cover_item_id,
  title,
  description,
  url,
  featured,
  last_modified,
  sort_order
)
SELECT
  user_id,
  id,
  title,
  description,
  url,
  featured,
  ddate,
  1
FROM `portfolio_items`
WHERE deleted <> 1;

-- update portfolio_items with set_id
UPDATE portfolio_items AS pi
  INNER JOIN portfolio_sets ps ON ps.cover_item_id = pi.id
  SET pi.set_id = ps.id;

-- update portfolio_items with file id
UPDATE portfolio_items AS pi
  INNER JOIN files ON files.source_id = pi.id AND files.type = 11
  SET pi.file_id = files.id;

-- ---------------- --
-- HC SVNT DRACONES --
-- ---------------- --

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
    AND e_sp.project_visible = 1; -- deleted, not_interested, withdrawn and old_withdrawn entries have a flag of 0

  -- Make a continue handler for not found
  DECLARE CONTINUE HANDLER FOR NOT FOUND
  BEGIN
    SET no_more_rows = TRUE;
  END;

  -- Catch all the exceptions
  /*DECLARE EXIT HANDLER for SQLEXCEPTION
  BEGIN
    CALL saveAndLog('generate_sets_from_contests', 'Got exception, bailing!!');  -- save the logs if things go badly
    -- ROLLBACK;
    -- set returnCode = -1;
  END;
  */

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
    ORDER BY e.rating;

    UPDATE portfolio_sets AS ps
      INNER JOIN portfolio_items pi on pi.set_id = ps.id
      SET ps.cover_item_id = pi.id;

    select ps.id, ps.user_id, ps.cover_item_id, ps.title, ps.last_modified from portfolio_sets ps where user_id = user_id and ps.contest_id is not null order by cover_item_id desc limit 10;

    #LEAVE CONTEST_USER_LOOP; -- quit after the first contest-user pair for now
  END LOOP;
END$$

DELIMITER ;

CALL generate_sets_from_contests();

DROP PROCEDURE IF EXISTS `generate_sets_from_contests`;
