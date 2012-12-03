-- back-up portfolio_items table before mucking around with it
CREATE TABLE `portfolio_items_bak` LIKE `portfolio_items`;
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
  id as cover_item_id,
  title,
  description,
  url,
  featured,
  ddate,
  1 as sort_order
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

-- generate sets from contest entries