ALTER TABLE `promo_codes`
  ADD COLUMN `project_id` INT NULL  AFTER `domain` ,
  ADD COLUMN `created_date` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP()  AFTER `project_id` ;

ALTER TABLE `dt_projects`
  ADD COLUMN `show_in_wrapup` TINYINT(1) NOT NULL DEFAULT 0  AFTER `mkt_material_checked` ;

update dt_projects set show_in_wrapup = 1 where owner_id IN(
  select id from users where
    user_name IN ('rchopra','ReaList', 'Meshmonkey')
);

ALTER TABLE `promo_codes`
ADD UNIQUE INDEX `unique_code` (`code` ASC) ;
