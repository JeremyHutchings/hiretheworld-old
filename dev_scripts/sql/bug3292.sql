delete from addresses where country_id = 0 and street is null;

update addresses set country_id = 158 where