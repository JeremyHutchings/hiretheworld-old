UPDATE dt_project_types
SET minimum_price = 200
WHERE id IN (1, 13);

UPDATE dt_project_types
SET minimum_price = 300
WHERE id IN (15, 17);

UPDATE dt_project_types
SET minimum_price = 500
WHERE id IN (18);

UPDATE dt_project_types
SET minimum_price = 600
WHERE id IN (33);