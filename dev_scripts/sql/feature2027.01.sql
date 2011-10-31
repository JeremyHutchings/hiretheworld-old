DROP TABLE IF EXISTS `ledger`;
CREATE TABLE `ledger` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'ledger row id',
  `modified` datetime NOT NULL COMMENT 'row modification time',
  `transaction_id` bigint(20) NOT NULL COMMENT 'ledger row id of the first half the transaction',
  `available` tinyint(1) NOT NULL COMMENT 'are funds available?',
  `state` char(1) NOT NULL COMMENT 'transaction state (e.g. proposed, completed, disputed, rejected)',
  `type` int(11) NOT NULL COMMENT 'transaction type',
  `user_id` int(11) DEFAULT NULL COMMENT 'user to debit/credit (htw is the null user)',
  `project_id` bigint(20) DEFAULT NULL COMMENT 'system project id subaccount: default account if null',
  `debit` decimal(8,2) DEFAULT '0.00' COMMENT 'debit amount',
  `credit` decimal(8,2) DEFAULT '0.00' COMMENT 'credit amount',
  `note` text DEFAULT NULL COMMENT 'transaction comment',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='ledger for recording transactions'
