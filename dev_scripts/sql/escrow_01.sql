DROP TABLE IF EXISTS `ledger`;
CREATE TABLE `ledger` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'ledger row id',
  `modified` datetime NOT NULL COMMENT 'row modification time',
  `transaction_id` bigint(20) DEFAULT 0 NOT NULL COMMENT 'ledger row id of the first half the transaction',
  `status` int(11) NOT NULL DEFAULT 0 COMMENT 'transaction status (e.g. proposed, completed, cancelled, disputed)',
  `type` int(11) NOT NULL DEFAULT 0 COMMENT 'account type',
  `user_id` int(11) DEFAULT NULL COMMENT 'user to debit/credit (htw is the null user)',
  `project_id` bigint(20) DEFAULT NULL COMMENT 'system project id subaccount: default account if null',
  `currency` char(2) NOT NULL DEFAULT 'us' COMMENT 'two letter country code of currency in use',
  `debit` decimal(8,2) NOT NULL DEFAULT '0.00' COMMENT 'debit amount',
  `credit` decimal(8,2) NOT NULL DEFAULT '0.00' COMMENT 'credit amount',
  `attr` int(11) NOT NULL DEFAULT 1 NOT NULL COMMENT 'attribute: e.g. normal or htw credit?',
  `payment_method_id` int(11) DEFAULT NULL COMMENT 'payment method used to fund a user\'s default account',
  `withdrawal_method_id` int(11) DEFAULT NULL COMMENT 'withdrawal method used to withdraw from a user\'s default account',
  `note` text COMMENT 'transaction comment',
  PRIMARY KEY (`id`),
  KEY `transaction_id` (`transaction_id`),
  KEY `project_id` (`project_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `project_id` FOREIGN KEY (`project_id`) REFERENCES `projects` (`project_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='ledger for recording transactions'
