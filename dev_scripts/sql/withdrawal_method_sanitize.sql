/* Updating the credential fields for withdrawal methods */ 
DELETE FROM withdrawal_methods WHERE TYPE = 0; 
UPDATE withdrawal_methods SET credential1 = address WHERE credential1 IS NULL AND TYPE = 1; 

UPDATE withdrawal_methods 
SET credential1 = ( SELECT CONCAT ( first_name, last_name ) FROM users WHERE id = user_id ) 
WHERE credential1 IS NULL 
AND TYPE = 3; 

UPDATE withdrawal_methods 
SET credential2 = ( SELECT countries.id 
FROM countries 
JOIN addresses ON addresses.country_id = countries.id 
JOIN users ON users.id = addresses.user_id 
WHERE users.id = withdrawal_methods.user_id GROUP BY withdrawal_methods.id ) 
WHERE TYPE = 3; 

UPDATE withdrawal_methods SET credential1 = address WHERE credential1 IS NULL AND TYPE = 2; 

ALTER TABLE withdrawal_methods DROP COLUMN address; 
