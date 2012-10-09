ALTER TABLE `dt_project_types`     ADD COLUMN `url_name` VARCHAR(15) NOT NULL AFTER `name`;
UPDATE `htw`.`dt_project_types` SET `url_name`='logo' WHERE `id`='1';
UPDATE `htw`.`dt_project_types` SET `url_name`='custom' WHERE `id`='35';
UPDATE `htw`.`dt_project_types` SET `url_name`='button-icon' WHERE `id`='7';
UPDATE `htw`.`dt_project_types` SET `url_name`='banner' WHERE `id`='9';
UPDATE `htw`.`dt_project_types` SET `url_name`='twitter' WHERE `id`='11';
UPDATE `htw`.`dt_project_types` SET `url_name`='business-card' WHERE `id`='13';
UPDATE `htw`.`dt_project_types` SET `url_name`='book-cover' WHERE `id`='15';
UPDATE `htw`.`dt_project_types` SET `url_name`='brochure' WHERE `id`='17';
UPDATE `htw`.`dt_project_types` SET `url_name`='packaging' WHERE `id`='18';
UPDATE `htw`.`dt_project_types` SET `url_name`='company-naming' WHERE `id`='29';
UPDATE `htw`.`dt_project_types` SET `url_name`='product-naming' WHERE `id`='30';
UPDATE `htw`.`dt_project_types` SET `url_name`='tagline' WHERE `id`='32';
UPDATE `htw`.`dt_project_types` SET `url_name`='website' WHERE `id`='33';
UPDATE `htw`.`dt_project_types` SET `url_name`='clothing' WHERE `id`='34';

INSERT INTO `contest_questions`(`id`,`project_type_id`,`question_name`,`question_text`,`tooltip`,`brief_statement`,`mandatory`,`display_order`,`display_side`,`max_length`,`type`,`options`) VALUES ( NULL,'1','example_links','Links to examples you like',NULL,'Examples we like','0','11','1',NULL,1,NULL);
INSERT INTO `contest_questions`(`id`,`project_type_id`,`question_name`,`question_text`,`tooltip`,`brief_statement`,`mandatory`,`display_order`,`display_side`,`max_length`,`type`,`options`) VALUES ( NULL,'35','example_links','Links to examples you like',NULL,'Examples we like','0','11','1',NULL,1,NULL);
INSERT INTO `contest_questions`(`id`,`project_type_id`,`question_name`,`question_text`,`tooltip`,`brief_statement`,`mandatory`,`display_order`,`display_side`,`max_length`,`type`,`options`) VALUES ( NULL,'7','example_links','Links to examples you like',NULL,'Examples we like','0','11','1',NULL,1,NULL);

INSERT INTO `contest_questions`(`id`,`project_type_id`,`question_name`,`question_text`,`tooltip`,`brief_statement`,`mandatory`,`display_order`,`display_side`,`max_length`,`type`,`options`) VALUES ( NULL,'9','example_links','Links to examples you like',NULL,'Examples we like','0','11','1',NULL,1,NULL);

INSERT INTO `contest_questions`(`id`,`project_type_id`,`question_name`,`question_text`,`tooltip`,`brief_statement`,`mandatory`,`display_order`,`display_side`,`max_length`,`type`,`options`) VALUES ( NULL,'11','example_links','Links to examples you like',NULL,'Examples we like','0','11','1',NULL,1,NULL);

INSERT INTO `contest_questions`(`id`,`project_type_id`,`question_name`,`question_text`,`tooltip`,`brief_statement`,`mandatory`,`display_order`,`display_side`,`max_length`,`type`,`options`) VALUES ( NULL,'13','example_links','Links to examples you like',NULL,'Examples we like','0','11','1',NULL,1,NULL);

INSERT INTO `contest_questions`(`id`,`project_type_id`,`question_name`,`question_text`,`tooltip`,`brief_statement`,`mandatory`,`display_order`,`display_side`,`max_length`,`type`,`options`) VALUES ( NULL,'15','example_links','Links to examples you like',NULL,'Examples we like','0','11','1',NULL,1,NULL);

INSERT INTO `contest_questions`(`id`,`project_type_id`,`question_name`,`question_text`,`tooltip`,`brief_statement`,`mandatory`,`display_order`,`display_side`,`max_length`,`type`,`options`) VALUES ( NULL,'17','example_links','Links to examples you like',NULL,'Examples we like','0','11','1',NULL,1,NULL);

INSERT INTO `contest_questions`(`id`,`project_type_id`,`question_name`,`question_text`,`tooltip`,`brief_statement`,`mandatory`,`display_order`,`display_side`,`max_length`,`type`,`options`) VALUES ( NULL,'18','example_links','Links to examples you like',NULL,'Examples we like','0','11','1',NULL,1,NULL);

INSERT INTO `contest_questions`(`id`,`project_type_id`,`question_name`,`question_text`,`tooltip`,`brief_statement`,`mandatory`,`display_order`,`display_side`,`max_length`,`type`,`options`) VALUES ( NULL,'33','example_links','Links to examples you like',NULL,'Examples we like','0','11','1',NULL,1,NULL);

INSERT INTO `contest_questions`(`id`,`project_type_id`,`question_name`,`question_text`,`tooltip`,`brief_statement`,`mandatory`,`display_order`,`display_side`,`max_length`,`type`,`options`) VALUES ( NULL,'15','dimensions','What are the dimensions of your book cover?',NULL,'Dimensions of the book cover','1','11','1',NULL,1,NULL);

INSERT INTO `contest_questions`(`id`,`project_type_id`,`question_name`,`question_text`,`tooltip`,`brief_statement`,`mandatory`,`display_order`,`display_side`,`max_length`,`type`,`options`) VALUES ( NULL,'13','dimensions','What are the dimensions of your business card',NULL,'Dimensions of the business card','1','11','1',NULL,1,NULL);

INSERT INTO `contest_questions`(`id`,`project_type_id`,`question_name`,`question_text`,`tooltip`,`brief_statement`,`mandatory`,`display_order`,`display_side`,`max_length`,`type`,`options`) VALUES ( NULL,'13','information','What information goes on the card',NULL,'Information that must be displayed on the business card','0','11','1',NULL,1,NULL);

INSERT INTO `contest_questions`(`id`,`project_type_id`,`question_name`,`question_text`,`tooltip`,`brief_statement`,`mandatory`,`display_order`,`display_side`,`max_length`,`type`,`options`) VALUES ( NULL,'18','dimensions','What are the dimensions of the packaging',NULL,'Dimensions of the package','1','11','1',NULL,1,NULL);

