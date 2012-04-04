drop table if exists `skill_url_new`;
create temporary table `skill_url_new` as
  select
  id,
  lower(
  trim(TRAILING '.' FROM
  trim(TRAILING '-' FROM

  replace(
  replace(
  replace(
  replace(
  replace(
  replace(
  replace(
  replace(
  replace(
  replace(
  replace(
  replace(
  replace(
  replace(
  replace(
  replace(
  replace(
  replace(
  replace(
  replace(
      trim(name),
  ' etc...', ''),
  ' etc..', ''),
  ' etc', ''),
  ' ', '-'),
  '，', ','),
  ',', '-'),
  '&', 'and'),
  '#', '-sharp'),
  ':', ''),
  '\'', '-'),
  '/', '-'),
  '--', '-'),
  '....', ''),
  '...', ''),
  '..', ''),
  '--', '-'),
  '!', ''),
  '(', '-'),
  ')', '-'),
  '--', '-')

  )
  )

  ) as skill_url_new
  from skills_and_subcategories
  order by id
;

update skills_and_subcategories, skill_url_new
  set skills_and_subcategories.skill_url = skill_url_new.skill_url_new
  where skills_and_subcategories.id = skill_url_new.id
;

ALTER TABLE `skills_and_subcategories`
CHANGE COLUMN `skill_url` `skill_url` VARCHAR(50) NOT NULL COMMENT 'The ideal URL fragment for this skills page';
