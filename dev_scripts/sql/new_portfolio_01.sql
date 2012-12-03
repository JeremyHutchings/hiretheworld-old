-- back-up portfolio_items table before mucking around with it
CREATE TABLE portfolio_items_bak LIKE portfolio_items;
INSERT `portfolio_items_bak` SELECT * FROM `portfolio_items`;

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
  DECLARE cur1 CURSOR FOR
    SELECT p.id, e.designer_id
    FROM dt_projects p
    JOIN dt_entries e ON e.project_id = p.id
    JOIN projects e_sp ON e_sp.spid = e.id
    WHERE p.deleted = 0
    AND e_sp.project_visible = 1; -- deleted, withdrawn and old_withdrawn entries have a flag of 0
  OPEN cur1;
    CONTEST_LOOP: LOOP
      FETCH cur1 INTO contest_id, user_id;
      CALL generate_sets(contest_id, user_id);
    END LOOP;
  CLOSE cur1;
END$$

CREATE PROCEDURE generate_set(contest_id INT, user_id INT)
BEGIN
  DECLARE cur1 CURSOR FOR 
    SELECT e.id, e.description
    FROM dt_entries e
    JOIN projects e_sp ON e_sp.id = e.spid
    WHERE e.project_id = contest_id
    AND e_sp.project_visible = 1;
  DECLARE sort_order INT DEFAULT 0;
  DECLARE set_id INT DEFAULT 0;

  INSERT INTO portfolio_sets (contest_id, title, description, user_id)
  SELECT 
    p.id as contest_id,
    p.name as title,
    p.public_description as description
  FROM dt_projects
  WHERE p.id = contest_id;

  SET set_id = LAST_INSERT_ID;
  UPDATE portfolio_sets SET user_id = user_id WHERE id = set_id;

  OPEN cur1;
  ENTRIES: LOOP
    FETCH cur1 INTO title, description, entry_id, entry_description, user_id;
    
    
    
  END LOOP;
  CLOSE cur1;
END$$

CALL generate_sets_from_contests(); 
