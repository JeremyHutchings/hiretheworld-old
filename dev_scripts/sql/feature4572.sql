-- drop comment join tables because we won't need them anymore
DROP TABLE IF EXISTS dt_projects_comments;
DROP TABLE IF EXISTS dt_designs_comments;

-- transfer anonymous field data from fr_job_comments to comments table
ALTER TABLE `comments` ADD COLUMN `anonymous` TINYINT(1)  NOT NULL DEFAULT 0 AFTER `deleted`;

UPDATE fr_job_comments AS f
INNER JOIN comments AS c ON f.comment_id = c.id

SET c.anonymous = f.anonymous;

DROP TABLE IF EXISTS fr_job_comments;

-- transfer seen field data from fr_candidates_comments to comments table
ALTER TABLE `comments` ADD COLUMN `seen` TINYINT(1)  NOT NULL DEFAULT 0 AFTER `anonymous`;

UPDATE fr_candidates_comments AS f
INNER JOIN comments AS c ON f.comment_id = c.id

SET c.seen = f.seen;

DROP TABLE IF EXISTS fr_candidates_comments;
DROP TABLE IF EXISTS dt_winners_comments;

