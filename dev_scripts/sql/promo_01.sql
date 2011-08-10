ALTER TABLE  `campaigns` ADD  `promo_code_id` INT NULL;
              
CREATE TABLE  `htw`.`users_promo_codes` (
`user_id` INT NOT NULL ,
`promo_code_id` INT NOT NULL
) ENGINE = INNODB;

ALTER TABLE  `htw`.`users_promo_codes` ADD UNIQUE (
`user_id` ,
`promo_code_id`
);


ALTER TABLE  `promo_codes` ADD  `amount` FLOAT NULL AFTER  `percentage`;
ALTER TABLE  `promo_codes` DROP  `percentage`;
ALTER TABLE  `promo_codes` ADD  `type` SMALLINT NOT NULL AFTER  `amount`;
ALTER TABLE  `promo_codes` CHANGE  `type`  `type` TINYINT( 2 ) NOT NULL;