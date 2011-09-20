DROP TABLE IF EXISTS `feed_log`;
DROP TABLE IF EXISTS `subscriptions`;
DROP TABLE IF EXISTS `system_log`;

CREATE TABLE `system_log` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'running id of log entries',
  `modified` datetime NOT NULL COMMENT 'timestamp of the log entry',
  `processed` datetime DEFAULT NULL COMMENT 'date the log entry was first processed',
  `successor` bigint(20) DEFAULT NULL COMMENT 'the id of the later log entry that succeeds this entry',
  `global_type` int(11) NOT NULL DEFAULT '0' COMMENT 'type id of a global aggregate object (assigned by the log object); 0 means the base model',
  `global_key` bigint(20) DEFAULT NULL COMMENT 'primary key into the global aggregate object of global_type; may be null',
  `object_type` int(11) NOT NULL DEFAULT '0' COMMENT 'type id of base model object (assigned by the log object); 0 means the global object',
  `object_key` int(11) DEFAULT NULL COMMENT 'primary key into the base model object of object_type; may be null if object_type is null',
  `message_type` int(11) NOT NULL DEFAULT '0' COMMENT 'message type is interpreted by base model objects (of object_type)',
  `message_text` text COMMENT 'optional message text',
  `message_text_only` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'use the message text only instead of passing the log entry into a render function',
  PRIMARY KEY (`id`),
  KEY `modified` (`modified`),
  KEY `global_key` (`global_key`),
  KEY `object_type` (`object_type`),
  KEY `object_key` (`object_key`),
  KEY `message_type` (`message_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='system activity message log (may be used by all BaseModel objects)';

CREATE TABLE `subscriptions` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'subscription id',
  `modified` datetime NOT NULL COMMENT 'date the subscription was last modified, or the creation date',
  `processed` datetime NOT NULL COMMENT 'date the subscription was last processed, or two weeks (arbitrary) before the creation date on creation (we are only interested in log messages since the subscription was last processed)',
  `user_id` int(11) NOT NULL COMMENT 'user id from users.id',
  `global_type` int(11) NOT NULL DEFAULT '0' COMMENT 'global model object type to subscribe to',
  `object_type` int(11) NOT NULL DEFAULT '0' COMMENT 'base model object type to subscribe to',
  `object_key` int(11) NOT NULL DEFAULT '0' COMMENT 'object type-specific primary key (e.g. job filter id)',
  `message_type` int(11) NOT NULL DEFAULT '0' COMMENT 'message type to subscribe to',
  `global_mask` int(11) NOT NULL DEFAULT '0' COMMENT 'binary flags: negation of this value is used as a mask to delivery_options',
  `delivery_options` int(11) NOT NULL DEFAULT '0' COMMENT 'binary flags: delivery options tell the system when to run this subscription',
  `want_email` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'boolean: should this subscription be emailed?',
  `want_rss` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'boolean: should this subscription go on an rss feed?',
  `want_dashboard` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'boolean: should this subscription go on the dashboard?',
  PRIMARY KEY (`id`),
  KEY `object_type` (`object_type`),
  KEY `message_type` (`message_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 ROW_FORMAT=FIXED COMMENT='user subscriptions into activity log';

CREATE TABLE `feed_log` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'message id',
  `user_id` int(11) NOT NULL COMMENT 'user id from users.id',
  `log_id` bigint(20) NOT NULL COMMENT 'foreign key into system_log.id',
  `subscription_id` bigint(20) NOT NULL COMMENT 'foreign key into subscriptions.id (subscription that created this entry)',
  `emailed` datetime DEFAULT NULL COMMENT 'timestamp of when the message was emailed',
  `want_rss` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'boolean: show this message in an rss feed?',
  `want_dashboard` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'boolean: show this message on the dashboard?',
  PRIMARY KEY (`id`),
  KEY `emailed` (`emailed`),
  KEY `log_id` (`log_id`),
  KEY `sub_id` (`subscription_id`),
  CONSTRAINT `log_id` FOREIGN KEY (`log_id`) REFERENCES `system_log` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `sub_id` FOREIGN KEY (`subscription_id`) REFERENCES `subscriptions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 ROW_FORMAT=FIXED COMMENT='log of messages that has been pushed to the user';
