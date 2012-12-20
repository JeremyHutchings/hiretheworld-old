UPDATE portfolio_items AS pi
INNER JOIN files AS f ON pi.file_id = f.id
INNER JOIN projects AS p ON pi.spid = p.project_id
SET p.project_date = f.date;

UPDATE projects AS p
INNER JOIN portfolio_sets AS ps ON p.project_id = ps.spid
SET p.project_date = '2012-01-01 00:00:00'
WHERE p.project_date IS NULL AND p.project_visible = 1 AND p.project_deleted = 0;

