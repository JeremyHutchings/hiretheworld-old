CREATE OR REPLACE VIEW summary_rating AS
SELECT `pr`.`source_id`  AS `source_id`,
       `pr`.`rating_id`  AS `rating_id`,
       `pr`.`site`       AS `site`,
       `pr`.`value`      AS `value`,
       `pr`.`date`       AS `date`,
       `w`.`project_id`  AS `project_id`,
       `pz`.`amount`     AS `project_weight`,
       `e`.`designer_id` AS `user_id`,
       'pr'              AS `user_type`,
       `p`.`owner_id`    AS `rated_by`
FROM   ((((`provider_ratings` `pr`
           JOIN `dt_projects_winners` `w`
             ON(( `w`.`id` = `pr`.`source_id` )))
          JOIN `dt_entries` `e`
            ON(( `e`.`id` = `w`.`entry_id` )))
         JOIN `dt_projects` `p`
           ON(( `p`.`id` = `w`.`project_id` )))
        JOIN `dt_prizes` `pz`
          ON(( ( `pz`.`project_id` = `w`.`project_id` )
               AND ( `pz`.`prize_rank` = `w`.`prize_rank` ) )))
where pr.site=2
UNION ALL
SELECT `pr`.`source_id`  AS `source_id`,
       `pr`.`rating_id`  AS `rating_id`,
       `pr`.`site`       AS `site`,
       `pr`.`value`      AS `value`,
       `pr`.`date`       AS `date`,
       `a`.`job_id`      AS `project_id`,
       `j`.`budget`      AS `project_weight`,
       `a`.`provider_id` AS `user_id`,
       'pr'              AS `user_type`,
       `j`.`owner_id`    AS `rated_by`
FROM   ((`provider_ratings` `pr`
         JOIN `fr_assignments` `a`
           ON(( `a`.`id` = `pr`.`source_id` )))
        JOIN `fr_jobs` `j`
          ON(( `a`.`job_id` = `j`.`id` )))
where pr.site=3
UNION ALL
SELECT `cr`.`source_id`  AS `source_id`,
       `cr`.`rating_id`  AS `rating_id`,
       `cr`.`site`       AS `site`,
       `cr`.`value`      AS `value`,
       `cr`.`date`       AS `date`,
       `w`.`project_id`  AS `project_id`,
       1                 AS `project_weight`,
       `p`.`owner_id`    AS `user_id`,
       'cl'              AS `user_type`,
       `e`.`designer_id` AS `rated_by`
FROM   (((`client_ratings` `cr`
          JOIN `dt_projects_winners` `w`
            ON(( `w`.`id` = `cr`.`source_id` )))
         JOIN `dt_entries` `e`
           ON(( `e`.`id` = `w`.`entry_id` )))
        JOIN `dt_projects` `p`
          ON(( `p`.`id` = `w`.`project_id` )))
where cr.site=2
UNION ALL
SELECT `cr`.`source_id`  AS `source_id`,
       `cr`.`rating_id`  AS `rating_id`,
       `cr`.`site`       AS `site`,
       `cr`.`value`      AS `value`,
       `cr`.`date`       AS `date`,
       `a`.`job_id`      AS `project_id`,
       1                 AS `project_weight`,
       `j`.`owner_id`    AS `user_id`,
       'cl'              AS `user_type`,
       `a`.`provider_id` AS `rated_by`
FROM   ((`client_ratings` `cr`
         JOIN `fr_assignments` `a`
           ON(( `a`.`id` = `cr`.`source_id` )))
        JOIN `fr_jobs` `j`
          ON(( `a`.`job_id` = `j`.`id` )))  
where cr.site=3

