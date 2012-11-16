DROP TABLE IF EXISTS `security_checks`;
CREATE TABLE `security_checks` (
  `id` INTEGER  NOT NULL AUTO_INCREMENT,
  `checktime` DATETIME  NOT NULL DEFAULT 0 COMMENT 'time the security check was run (this table should be append-only)',
  `test_count` TINYINT  NOT NULL DEFAULT 0 COMMENT '(convenience) number of tests available at checktime',
  `run_count` TINYINT  NOT NULL DEFAULT 0 COMMENT '(convenience) number of tests run',
  `pass_count` TINYINT  NOT NULL DEFAULT 0 COMMENT '(convenience) number of tests passed',
  `confidence` FLOAT  NOT NULL DEFAULT 0 COMMENT 'calculated confidence at the time the test set was run',
  `project_id` BIGINT(20)  NOT NULL COMMENT 'system project id of contest',
  `entry_id` BIGINT(20)  NOT NULL COMMENT 'system project id of entry',
  `modified` DATETIME  NOT NULL COMMENT 'time the security check was run at',
  `c1a` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Has the designer submitted an entry any time before this contest went live?',
  `c1b` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Has the designer submitted more than [threshold] entries since the contest went live?',
  `c1c` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Has the designer only submitted entries to this contest?',
  `c1d` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Did the designer beat more than [threshold%] "elite" designers?',
  `c1e` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Did the designer submit less than the average number of entries before winning?',
  `c1f` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Did the designer win before the average time from registration to first win?',
  `c2a` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Was the project\'s health status unhealthy?',
  `c2b` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Did the contest end early?',
  `c2c` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Did the employer rate less than [threshold %] entries of "elite" designs before the contest ended?',
  `c2d` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Was the maximum rating for "elite" designers who entered less than [threshold] stars?',
  `c2e` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Did the employer respond to less than  [threshold %] comments from "elite" designers?',
  `c2f` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Did beanstream return a negative address match on the provided credit card?',
  `c3a` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Did the files get uploaded and approved in less than [threshold] hours?',
  `c3b` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Did the contest end without the expected number of entries for the contest type and prize amount?',
  `c3c` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Did both employer and freelancer register at around the same time?',
  `c3d` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Did the freelancer register within [threshold] hours of the contest ending?',
  `c3e` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Did the freelancer submit most of his entries (over all contests) within [threshold] hours of the contest ending?',
  `c3f` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Was the freelancer flagged for copying? (requires that we build a flagging system)',
  `c4a1` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Is the user more than 150 km from their address? (employer)',
  `c4a2` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Is the user more than 150 km from their address? (freelancer)',
  `c4b1` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Does the user not have a verified email address? (employer)',
  `c4b2` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Does the user not have a verified email address? (freelancer)',
  `c5a1` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Is the designer and employer within 150km of each other (using latest known location at query time)?',
  `c5a2` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Is the designer and employer within 150km of each other (using oldest known location)?',
  `c5b1` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Is the user account relatively dynamic geographically? (employer)',
  `c5b2` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Is the user account relatively dynamic geographically? (freelancer)',
  `c5c1` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Did the provided address match none of the ip addresses associated with the user? (employer)',
  `c5c2` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Did the provided address match none of the ip addresses associated with the user? (freelancer)',
  `c5d` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Has any other user shared the same ip address with the employer during the contest timeframe?',
  `c5e` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Have the employer and freelancer ever shared the same (single) ip address?',
  `c5f` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Did the employer and freelancer share the same class C netblock within the contest timeframe?',
  `c5g1` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Has the user been detected in more than on location at the same time? (employer)',
  `c5g2` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Has the user been detected in more than on location at the same time? (freelancer)',
  `c5h1` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Has the user been detected moving too fast? (employer)',
  `c5h2` TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'Has the user been detected moving too fast? (freelancer)',
  PRIMARY KEY (`id`)
)
ENGINE = MyISAM
COMMENT = 'see verification and moderation document';

ALTER TABLE `security_checks`
 ADD INDEX `project_id`(`project_id`),
 ADD INDEX `entry_id`(`entry_id`);

ALTER TABLE `dt_projects` ADD COLUMN `admin_status` SMALLINT(6)  DEFAULT 0 AFTER `status`;

-- support withdrawal_date
ALTER TABLE `users` ADD COLUMN `withdrawal_date` DATETIME  DEFAULT NULL COMMENT 'only allow withdrawals for this user if this value is not null AND less than the current time' AFTER `registration_date`;

-- reset withdrawal_date
UPDATE users SET withdrawal_date = NULL;

-- step 1a: set for all confirmed entries
UPDATE users AS u
INNER JOIN
(
  SELECT user_id, TIMESTAMPADD(DAY, 48, MIN(confirmed)) AS withdrawal_date
  FROM
  (
    SELECT e.designer_id AS user_id, w.confirmed
    FROM dt_entries AS e
    INNER JOIN dt_projects_winners AS w ON e.id = w.entry_id AND w.confirmed IS NOT NULL

    UNION

    SELECT p.owner_id AS user_id, w.confirmed
    FROM dt_entries AS e
    INNER JOIN dt_projects_winners AS w ON e.id = w.entry_id AND w.confirmed IS NOT NULL
    INNER JOIN dt_projects AS p ON w.project_id = p.id
  ) AS t2
  GROUP BY t2.user_id
) AS t1 ON u.id = t1.user_id AND (u.withdrawal_date IS NULL OR u.withdrawal_date > t1.withdrawal_date)
SET u.withdrawal_date = t1.withdrawal_date;

-- step 1b: set for all ended contracts
UPDATE users AS u
INNER JOIN
(
  SELECT user_id, TIMESTAMPADD(DAY, 48, MIN(end_date)) AS withdrawal_date
  FROM
  (
    SELECT provider_id AS user_id, end_date
    FROM fr_assignments
    WHERE reason_id = 1 AND end_date IS NOT NULL

    UNION

    SELECT j.owner_id AS user_id, f.end_date
    FROM fr_assignments AS f
    INNER JOIN fr_jobs AS j ON f.job_id = j.id
    WHERE f.reason_id = 1 AND f.end_date IS NOT NULL
  ) AS t2
  GROUP BY t2.user_id
) AS t1 ON u.id = t1.user_id AND (u.withdrawal_date IS NULL OR u.withdrawal_date > t1.withdrawal_date)
SET u.withdrawal_date = t1.withdrawal_date;

-- step 2a: set again for all withdrawals
UPDATE users AS u
INNER JOIN
(
  SELECT user_id, MIN(withdrawal_date) AS withdrawal_date
  FROM
  (
    SELECT user_id, MIN(date) AS withdrawal_date
    FROM withdrawals
    WHERE status = 2
    GROUP BY user_id

    UNION

    SELECT e.designer_id AS user_id, MIN(r.date) AS withdrawal_date
    FROM dt_entries AS e
    INNER JOIN dt_projects_winners AS w ON e.id = w.entry_id AND w.confirmed IS NOT NULL
    INNER JOIN dt_projects AS p ON e.project_id = p.id
    INNER JOIN withdrawals AS r ON p.owner_id = r.user_id AND r.status = 2
    GROUP BY e.designer_id

    UNION

    SELECT p.owner_id AS user_id, MIN(r.date) AS withdrawal_date
    FROM dt_entries AS e
    INNER JOIN dt_projects_winners AS w ON e.id = w.entry_id AND w.confirmed IS NOT NULL
    INNER JOIN dt_projects AS p ON e.project_id = p.id
    INNER JOIN withdrawals AS r ON e.designer_id = r.user_id AND r.status = 2
    GROUP BY p.owner_id
  ) AS t2
  GROUP BY t2.user_id
) AS t1 ON u.id = t1.user_id AND (u.withdrawal_date IS NULL OR u.withdrawal_date > t1.withdrawal_date)
SET u.withdrawal_date = t1.withdrawal_date;

-- step 2b: set again for all withdrawals
UPDATE users AS u
INNER JOIN
(
  SELECT user_id, MIN(withdrawal_date) AS withdrawal_date
  FROM
  (
    SELECT user_id, MIN(date) AS withdrawal_date
    FROM withdrawals
    WHERE status = 2
    GROUP BY user_id

    UNION

    SELECT f.provider_id AS user_id, MIN(r.date) AS withdrawal_date
    FROM fr_assignments AS f
    INNER JOIN fr_jobs AS j ON f.job_id = j.id AND f.reason_id = 1 AND f.end_date IS NOT NULL
    INNER JOIN withdrawals AS r ON j.owner_id = r.user_id AND r.status = 2
    GROUP BY f.provider_id

    UNION

    SELECT j.owner_id AS user_id, MIN(r.date) AS withdrawal_date
    FROM fr_assignments AS f
    INNER JOIN fr_jobs AS j ON f.job_id = j.id AND f.reason_id = 1 AND f.end_date IS NOT NULL
    INNER JOIN withdrawals AS r ON f.provider_id = r.user_id AND r.status = 2
    GROUP BY j.owner_id
  ) AS t2
  GROUP BY t2.user_id
) AS t1 ON u.id = t1.user_id AND (u.withdrawal_date IS NULL OR u.withdrawal_date > t1.withdrawal_date)
SET u.withdrawal_date = t1.withdrawal_date;

