delete from addresses where country_id = 0 and street is null and state is null;

-- New Zealand
update addresses set country_id = 158 where id in (3185, 3227);
-- USA
update addresses set country_id = 233 where id in (3320, 8554, 8555, 8559, 8560);
-- Serbia
update addresses set country_id = 256 where id in (3337);
-- Argentina
update addresses set country_id = 11 where id in (3273);
-- Indonesia
update addresses set country_id = 102 where id in (3208, 3386, 3205, 8547, 8549, 8551, 8552, 8553, 8562, 8563);
-- Greece
update addresses set country_id = 84 where id in (3581);
