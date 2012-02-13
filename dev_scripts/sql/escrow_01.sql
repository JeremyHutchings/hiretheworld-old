SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `ledger`;
DROP TABLE IF EXISTS `invoices`;

CREATE TABLE `invoices` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'invoice row id',
  `created` datetime NOT NULL COMMENT 'row creation time',
  `modified` datetime NOT NULL COMMENT 'row modification time',
  `user_id` int(11) NULL COMMENT 'user the invoice is for',
  `secondary_user_id` int(11) NULL COMMENT 'secondary user that gets attached to this invoice',
  `project_id` bigint(20) DEFAULT NULL COMMENT 'system project id the invoice is for',
  `action` INTEGER  NOT NULL DEFAULT 0 COMMENT 'action that created this invoice',
  `note` text COMMENT 'invoice comment',
  `amt_freelancer` DECIMAL(9,2)  NOT NULL DEFAULT 0 COMMENT 'amount going to freelancer',
  `amt_htw` DECIMAL(9,2)  NOT NULL DEFAULT 0 COMMENT 'amount going to htw',
  `amt_tax` DECIMAL(9,2)  NOT NULL DEFAULT 0 COMMENT 'amount charged as tax',
  `amt_total` DECIMAL(9,2)  NOT NULL DEFAULT 0 COMMENT 'total amount',
  `status` INTEGER  NOT NULL DEFAULT 0 COMMENT 'transaction status of invoice',
  `payment_transaction_id` bigint(20) DEFAULT NULL COMMENT 'associated payment transaction id',
  `payment_id` INTEGER DEFAULT NULL COMMENT 'corresponding id in payments table',
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `project_id` (`project_id`),
  CONSTRAINT `invoices_project_id` FOREIGN KEY (`project_id`) REFERENCES `projects` (`project_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `invoices_payment_transaction_id` FOREIGN KEY `invoices_payment_transaction_id` (`payment_transaction_id`) REFERENCES `ledger` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='system generated invoices (for users)';


CREATE TABLE `ledger` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT COMMENT 'ledger row id',
  `modified` datetime NOT NULL COMMENT 'row modification time',
  `transaction_id` bigint(20) DEFAULT 0 NOT NULL COMMENT 'ledger row id of the first half the transaction',
  `status` int(11) NOT NULL DEFAULT 0 COMMENT 'transaction status (e.g. proposed, completed, cancelled, disputed)',
  `type` int(11) NOT NULL DEFAULT 0 COMMENT 'account type',
  `user_id` int(11) DEFAULT NULL COMMENT 'user to debit/credit (htw is the null user)',
  `project_id` bigint(20) DEFAULT NULL COMMENT 'system project id subaccount: default account if null',
  `currency` char(2) NOT NULL DEFAULT 'us' COMMENT 'two letter country code of currency in use',
  `debit` decimal(9,2) NOT NULL DEFAULT '0.00' COMMENT 'debit amount',
  `credit` decimal(9,2) NOT NULL DEFAULT '0.00' COMMENT 'credit amount',
  `attr` int(11) NOT NULL DEFAULT 1 NOT NULL COMMENT 'attribute: e.g. normal or htw credit?',
  `payment_method_id` int(11) DEFAULT NULL COMMENT 'payment method used to fund a user\'s default account',
  `withdrawal_method_id` int(11) DEFAULT NULL COMMENT 'withdrawal method used to withdraw from a user\'s default account',
  `note` text COMMENT 'transaction comment',
  `invoice_id` bigint(20) DEFAULT NULL COMMENT 'invoice id',
  `parent_id` BIGINT(20) DEFAULT NULL COMMENT 'optional id of parent transaction',
  PRIMARY KEY (`id`),
  KEY `transaction_id` (`transaction_id`),
  KEY `user_id` (`user_id`),
  KEY `project_id` (`project_id`),
  KEY `invoice_id` (`invoice_id`),
  CONSTRAINT `ledger_project_id` FOREIGN KEY (`project_id`) REFERENCES `projects` (`project_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `ledger_invoice_id` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `ledger_parent_id` FOREIGN KEY (`parent_id`) REFERENCES `ledger` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='ledger for recording transactions';

SET FOREIGN_KEY_CHECKS = 1;

