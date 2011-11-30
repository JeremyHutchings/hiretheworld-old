UPDATE countries
SET country_code = 672
WHERE name = 'Antarctica';

UPDATE countries
SET name = 'Côte d\'Ivoire'
WHERE name = 'CÃ´te D\'Ivoire';

UPDATE countries
SET country_code = 1809
WHERE name = "Dominican Republic";

UPDATE countries
SET country_code = 1
WHERE name = "Puerto Rico";

DELETE from countries
WHERE name = 'Great Britain';

DELETE from countries
WHERE id = 196;