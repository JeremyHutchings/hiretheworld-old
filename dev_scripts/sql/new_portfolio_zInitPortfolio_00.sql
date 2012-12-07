-- restore backed up portfolio_items table

-- First we check for the existence of p_items_bak; if it errors out,
-- comment out the next 4 lines. It just means you don't have the back
-- up table, which is created in the next step
#SELECT 1 FROM portfolio_items_bak LIMIT 1;
#DROP TABLE IF EXISTS portfolio_items;
#CREATE TABLE portfolio_items LIKE portfolio_items_bak;
#INSERT `portfolio_items` SELECT * FROM `portfolio_items_bak`;

-- back-up portfolio_items table before mucking around with it
#DROP TABLE IF EXISTS portfolio_items_bak;
#CREATE TABLE portfolio_items_bak LIKE portfolio_items;
#INSERT `portfolio_items_bak` SELECT * FROM `portfolio_items`;

-- ------------------------------------------------------------------------- --
-- In part 1, we migrate existing portfolio items by creating sets to        --
-- contain each item.                                                        --
-- ------------------------------------------------------------------------- --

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
WHERE deleted <> 1
AND url NOT LIKE '%hiretheworld.com%'
AND description NOT LIKE '%automatically%'; -- skip the items which were automatically generated winning entries

-- update portfolio_items with set_id
UPDATE portfolio_items AS pi
  INNER JOIN portfolio_sets ps ON ps.cover_item_id = pi.id
  SET pi.set_id = ps.id;

-- update portfolio_items with file id
UPDATE portfolio_items AS pi
  INNER JOIN files ON files.source_id = pi.id AND files.type = 11
  SET pi.file_id = files.id;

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
  project_name,
  project_date
)
SELECT
  IF(visible > 0, 1, 0) AS project_visible,
  featured AS project_featured,
  last_modified AS project_modified,
  81 AS project_type,
  id AS project_job_id,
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
