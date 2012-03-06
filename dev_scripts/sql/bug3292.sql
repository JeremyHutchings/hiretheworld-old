delete from addresses where country_id = 0 and street is null;

-- New Zealand
update addresses set country_id = 158 where id in (3185, 3227);
-- USA
update addresses set country_id = 233 where id in (3320);
-- Serbia
update addresses set country_id = 256 where id in (3337);
-- Argentina
update addresses set country_id = 11 where id in (3273);
-- Indonesia
update addresses set country_id = 102 where id in (3208, 3386, 3205);
-- Greece
update addresses set country_id = 84 where id in (3581);
