DROP TABLE IF EXISTS htw.portfolio_comments, htw.portfolio_sections, htw.portfolio_skills, htw.portfolio_items;
RENAME TABLE htw.portfolio_item TO htw.portfolio_items;

ALTER TABLE htw.portfolio_sets 
DROP privacy_level_id, 
ADD description MEDIUMTEXT NULL DEFAULT NULL, 
ADD url VARCHAR(256) NULL DEFAULT NULL, 
ADD featured TINYINT DEFAULT 0, 
ADD contest_id INT(11) NULL DEFAULT NULL, 
ADD last_modified DATE NOT NULL,
ADD visible TINYINT DEFAULT 1,
ADD deleted TINYINT DEFAULT 0;

ALTER TABLE htw.portfolio_items 
DROP category, DROP allow_comments, 
CHANGE sort_order sort_order INT(11) NOT NULL DEFAULT 1,
ADD visible TINYINT DEFAULT 1,
ADD file_id INT(11) NULL DEFAULT NULL;
