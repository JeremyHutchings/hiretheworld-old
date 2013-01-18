CREATE  TABLE `users_designer_funnel` (
  `id` INT(11) NOT NULL COMMENT 'user id',
  `profile` TINYINT NULL DEFAULT 0 COMMENT 'boolean: has user done the profile bits?' ,
  `copyright_infringement` TINYINT NULL DEFAULT 0 COMMENT 'boolean: has user agreed to not copy stuff?' ,
  `code_of_conduct` TINYINT NULL DEFAULT 0 COMMENT 'boolean: has user agreed to abide by our code of conduct?' ,
  `portfolio` TINYINT NULL DEFAULT 0 COMMENT 'boolean: has user done the portfolio bits?' ,
  `entry` TINYINT NULL DEFAULT 0 COMMENT 'boolean: has user submitted an entry to a contest?' ,
  PRIMARY KEY (`id`) );

ALTER TABLE `users` ADD COLUMN `show_getting_started` TINYINT(1) NULL DEFAULT 0  AFTER `designer_level` ;

INSERT INTO users_designer_funnel (id, entry, portfolio)
	SELECT id, IFNULL(t1.c > 0, 0) AS entry, IFNULL(t2.c > 0, 0) AS portfolio FROM users
		LEFT JOIN (SELECT designer_id, COUNT(*) AS c FROM dt_entries GROUP BY designer_id) AS t1
			ON users.id = t1.designer_id
		LEFT JOIN (SELECT s.user_id AS user_id, COUNT(*) AS c FROM portfolio_sets AS s
				INNER JOIN portfolio_items AS i
					ON i.set_id = s.id
				WHERE i.deleted = 0 AND i.visible = 1 AND contest_id IS NULL
				GROUP BY s.user_id) AS t2
			ON users.id = t2.user_id;
