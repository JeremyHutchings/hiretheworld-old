DELETE p.*
FROM projects AS p
LEFT JOIN dt_projects AS t ON p.project_id = t.spid
WHERE t.spid IS NULL AND p.project_type = 2;

DELETE p.*
FROM projects AS p
LEFT JOIN fr_jobs AS t ON p.project_id = t.spid
WHERE t.spid IS NULL AND p.project_type = 3;

DELETE p.*
FROM projects AS p
LEFT JOIN portfolio_sets AS t ON p.project_id = t.spid
WHERE t.spid IS NULL AND p.project_type = 81;

DELETE p.*
FROM projects AS p
LEFT JOIN portfolio_items AS t ON p.project_id = t.spid
WHERE t.spid IS NULL AND p.project_type = 82;

DELETE p.*
FROM projects AS p
LEFT JOIN users AS t ON p.project_id = t.spid
WHERE t.spid IS NULL AND p.project_type = 99;

DELETE p.*
FROM projects AS p
LEFT JOIN fr_assignments AS t ON p.project_id = t.spid
WHERE t.spid IS NULL AND p.project_type = 101;

DELETE p.*
FROM projects AS p
LEFT JOIN dt_entries AS t ON p.project_id = t.spid
WHERE t.spid IS NULL AND p.project_type = 102;

