DROP TABLE IF EXISTS `routes`;
CREATE TABLE `routes` (
  `id` BIGINT  NOT NULL AUTO_INCREMENT COMMENT 'id field is also used for sorting: lower ids take precedence after other sorting has been applied',
  `uri` VARCHAR(200)  NOT NULL COMMENT 'uri to match on; uri\'s are intended to be segment matched; do NOT include preceeding or trailing slashes; this is NOT a unique field',
  `uri_length` INTEGER  NOT NULL COMMENT 'uri\'s are matched by descending length priority (calculated length)',
  `priority` INTEGER  NOT NULL DEFAULT 0 COMMENT 'priority may be used to raise the sorting priority of important rows; priority is sorted descending',
  `subsystem` TINYINT  NOT NULL DEFAULT 0 COMMENT 'subsystem 0 routes to APP, 1 to MKT; subsystem of the longest matching uri is used',
  `mode` INTEGER  DEFAULT NULL COMMENT 'if mode is an integer http status (intended to be 301, 302, 403, 404), that status will be returned; if null, do an internal rerouting; http status modes take precedence',
  `key` TEXT  DEFAULT NULL COMMENT 'for internal rerouting: a key to code igniter\'s $routes array; regex is assumed if key is enclosed by slashes',
  `target` TEXT  DEFAULT NULL COMMENT 'data to support mode OR if internal rerouting, then value part of code igniter\'s $routes array',
  `access_count` INTEGER  NOT NULL DEFAULT 0 COMMENT 'access count for this rule',
  `access_time` DATETIME DEFAULT NULL COMMENT 'last time this rule was accessed',
  PRIMARY KEY (`id`),
  INDEX `uri`(`uri`)
)
ENGINE = InnoDB
CHARACTER SET utf8 COLLATE utf8_general_ci
COMMENT = 'routing table for adding relevant routes to code igniter\'s $routes array';

