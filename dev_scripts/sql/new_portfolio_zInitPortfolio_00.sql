-- restore backed up portfolio_items table
SELECT 1 FROM portfolio_items_bak LIMIT 1;
DROP TABLE IF EXISTS portfolio_items;
CREATE TABLE portfolio_items LIKE portfolio_items_bak;
INSERT `portfolio_items` SELECT * FROM `portfolio_items_bak`;

-- back-up portfolio_items table before mucking around with it
-- DROP TABLE portfolio_items_bak;
-- CREATE TABLE portfolio_items_bak LIKE portfolio_items;
-- INSERT `portfolio_items_bak` SELECT * FROM `portfolio_items`;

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
  id AS cover_item_id,
  title,
  description,
  url,
  featured,
  ddate,
  1 AS sort_order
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

-- generate sets and items from contest entries
DROP PROCEDURE IF EXISTS fetch_contests;
DROP PROCEDURE IF EXISTS generate_set;
DELIMITER $$
CREATE PROCEDURE fetch_contests()
BEGIN
  DECLARE contest_id INT;
  DECLARE user_id INT;
  DECLARE sort_order INT DEFAULT 1;
  DECLARE set_id INT DEFAULT 0;
  DECLARE title VARCHAR(255);
  DECLARE description TEXT;
  DECLARE last_modified DATETIME;
  DECLARE file_id INT;
  DECLARE no_more_rows BOOLEAN;

  DECLARE cur1 CURSOR FOR
    SELECT p.id, e.designer_id
    FROM dt_projects p
    JOIN dt_entries e ON e.project_id = p.id
    JOIN projects e_sp ON e_sp.project_id = e.spid
    WHERE p.deleted = 0
    AND e_sp.project_visible = 1; -- deleted, withdrawn and old_withdrawn entries have a flag of 0
  DECLARE cur2 CURSOR FOR
    SELECT e.description, f.id
    FROM dt_entries e
    JOIN projects e_sp ON e_sp.project_id = e.spid
    JOIN files f ON f.source_id = e.id
    WHERE e.project_id = contest_id
    AND f.type = 13
    AND e_sp.project_visible = 1;

 -- Declare 'handlers' for exceptions
  DECLARE CONTINUE HANDLER FOR NOT FOUND
    SET no_more_rows = TRUE;

  OPEN cur1;
  CONTEST_LOOP: LOOP
    IF no_more_rows THEN
        CLOSE cur1;
        LEAVE CONTEST_LOOP;
    END IF;
    FETCH cur1 INTO contest_id, user_id;
    INSERT INTO portfolio_sets (contest_id, title, description, last_modified)
    SELECT 
        p.id as contest_id,
        p.name as title,
        p.public_description as description,
        DATE_ADD(p.start_date, INTERVAL p.length DAY) AS last_modified
    FROM dt_projects p
    WHERE p.id = contest_id;
    
    SET set_id = LAST_INSERT_ID();
    UPDATE portfolio_sets SET user_id = user_id WHERE id = set_id;

    SET sort_order = 1;

    
    
    OPEN cur2;
    ENTRIES_LOOP: LOOP
        IF no_more_rows THEN
            CLOSE cur2;
            LEAVE ENTRIES_LOOP;
        END IF;
        FETCH cur2 INTO description, user_id;
        #INSERT INTO portfolio_items (user_id, set_id, description, sort_order, `file_id`)
        #VALUES (user_id, set_id, description, sort_order, file_id);
        SET sort_order = sort_order + 1;
        select user_id, set_id, file_id, sort_order;
    END LOOP;
    LEAVE CONTEST_LOOP;
  END LOOP;
END$$

#CALL fetch_contests(); 
