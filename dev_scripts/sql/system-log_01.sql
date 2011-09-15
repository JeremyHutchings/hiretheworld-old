DROP TABLE IF EXISTS `users_log_messages`;
DROP TABLE IF EXISTS `users_subscriptions`;
DROP TABLE IF EXISTS `system_log`;

CREATE TABLE `system_log` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'running id of log entries',
  `modified` datetime NOT NULL COMMENT 'timestamp of the log entry',
  `processed` datetime DEFAULT NULL COMMENT 'date the log entry was first processed',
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

CREATE TABLE `users_subscriptions` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'subscription id',
  `modified` datetime DEFAULT NULL COMMENT 'date the subscription was last modified',
  `processed` datetime DEFAULT NULL COMMENT 'date the subscription was last processed',
  `global_type` int(11) NOT NULL DEFAULT '0' COMMENT 'global model object type to subscribe to',
  `object_type` int(11) NOT NULL DEFAULT '0' COMMENT 'base model object type to subscribe to',
  `object_key` int(11) NOT NULL DEFAULT '0' COMMENT 'object type-specific key (e.g. job filter id)',
  `message_type` int(11) NOT NULL DEFAULT '0' COMMENT 'message type to subscribe to',
  `immediate_global` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'boolean: follow the globa immediate options',
  `digest_global` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'boolean: follow the global digest options',
  `immediate` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'boolean: should the message be delivered immediately?',
  `digest_mon` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'boolean: want digest on monday',
  `digest_tue` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'boolean: want digest on tuesday',
  `digest_wed` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'boolean: want digest on wednesday',
  `digest_thu` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'boolean: want digest on thursday',
  `digest_fri` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'boolean: want digest on friday',
  `digest_sat` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'boolean: want digest on saturday',
  `digest_sun` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'boolean: want digest on sunday',
  `want_email` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'boolean: should this subscription be emailed?',
  `want_rss` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'boolean: should this subscription go on an rss feed?',
  `want_dashboard` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'boolean: should this subscription go on the dashboard?',
  PRIMARY KEY (`id`),
  KEY `object_type` (`object_type`),
  KEY `message_type` (`message_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 ROW_FORMAT=FIXED COMMENT='user subscriptions into activity log';

CREATE TABLE `users_log_messages` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'message id',
  `log_id` bigint(20) NOT NULL COMMENT 'foreign key into system_log.id',
  `subscription_id` bigint(20) NOT NULL COMMENT 'foreign key into users_subscriptions.id',
  `emailed` datetime DEFAULT NULL COMMENT 'timestamp of when the message was emailed',
  `want_rss` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'boolean: show this message in an rss feed?',
  `want_dashboard` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'boolean: show this message on the dashboard?',
  PRIMARY KEY (`id`),
  KEY `emailed` (`emailed`),
  KEY `log_id` (`log_id`),
  KEY `sub_id` (`subscription_id`),
  CONSTRAINT `log_id` FOREIGN KEY (`log_id`) REFERENCES `system_log` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `sub_id` FOREIGN KEY (`subscription_id`) REFERENCES `users_subscriptions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 ROW_FORMAT=FIXED COMMENT='log of messages that has been pushed to the user';
