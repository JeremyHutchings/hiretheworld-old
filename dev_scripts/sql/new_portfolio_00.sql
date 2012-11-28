DROP TABLE IF EXISTS htw.portfolio_comments, htw.portfolio_sections, htw.portfolio_skills, htw.portfolio_items;
RENAME TABLE htw.portfolio_item TO htw.portfolio_items;

ALTER TABLE htw.portfolio_sets 
DROP privacy_level_id, 
ADD description MEDIUMTEXT, 
ADD url VARCHAR(256), 
ADD featured TINYINT, 
ADD contest_id INT(11), 
ADD last_modified DATE,
ADD visible TINYINT,
ADD deleted TINYINT;

ALTER TABLE htw.portfolio_items 
DROP category, DROP allow_comments, 
ADD visible TINYINT,
ADD file_id INT(11) NULL DEFAULT NULL;
