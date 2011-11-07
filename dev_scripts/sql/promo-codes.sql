/* Anthony, 11/04/11 */
alter table users_promo_codes add project_id int(11) default 0;
alter table users_promo_codes add site_id int(11) default 1;
insert into users_promo_codes(project_id, user_id, promo_code_id, site_id) select id, owner_id, promo_code_id, 2 from dt_projects where promo_code_id is not null;
alter table users_promo_codes drop index user_id;
create unique index user_project_code_idx on users_promo_codes (user_id, promo_code_id, project_id, site_id);