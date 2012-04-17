/*

    Auto feature people's top 5 skills, so existing users have some featured skills out of the gate

*/

DELIMITER $$

DROP PROCEDURE IF EXISTS `create_featured_skills` $$
CREATE DEFINER=`root`@`localhost` PROCEDURE `create_featured_skills`()
BEGIN

    DECLARE v_user_id int(11);

    -- Select all users who have valid skills
    DECLARE cur_user CURSOR FOR
      select distinct
      users.id from
      `users`
      right outer join users_skills on users.id = users_skills.user_id
      right outer join skills on users_skills.skill_id = skills.id
      where users.id is not null
      order by users.id;

    users: begin
        -- Loop through all those users and update their users_skills records to feature up to five of their best skills

        DECLARE no_more_users BOOLEAN DEFAULT FALSE;

        DECLARE CONTINUE HANDLER FOR NOT FOUND SET `no_more_users` = true;
        OPEN cur_user;
        users_loop: LOOP
            FETCH cur_user
            INTO
                v_user_id;

            IF `no_more_users` THEN LEAVE users_loop; END IF;

            --  update this users users_skills records to feature their best skills
            update users_skills set featured = 1
              where user_id = v_user_id
              and skill_id in (
                select * from (
                  select
                  skill_id
                  from
                  users_skills
                  inner join skills on users_skills.skill_id = skills.id
                  where user_id = v_user_id
                  order by level desc
                  limit 5
                ) alias
              )
            ;

        END LOOP users_loop;
        CLOSE cur_user;
    end users;
END$$
DELIMITER ;

call `create_featured_skills`;
DROP PROCEDURE IF EXISTS `create_featured_skills`;
