CREATE  TABLE `users_designer_funnel` (
  `id` INT(11) NOT NULL COMMENT 'user id',
  `profile` TINYINT NULL DEFAULT 0 COMMENT 'boolean: has user done the profile bits?' ,
  `copyright_infringement` TINYINT NULL DEFAULT 0 COMMENT 'boolean: has user agreed to not copy stuff?' ,
  `code_of_conduct` TINYINT NULL DEFAULT 0 COMMENT 'boolean: has user agreed to abide by our code of conduct?' ,
  `portfolio` TINYINT NULL DEFAULT 0 COMMENT 'boolean: has user done the portfolio bits?' ,
  `entry` TINYINT NULL DEFAULT 0 COMMENT 'boolean: has user submitted an entry to a contest?' ,
  PRIMARY KEY (`user_id`) );
