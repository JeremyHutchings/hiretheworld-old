-- add prj_* columns
ALTER TABLE `invoices` ADD COLUMN `prj_subtotal` DECIMAL(9,2)  NOT NULL DEFAULT 0 COMMENT 'subtotal of amount funded from the project account (pretax of prj_total) - this is an information field only' AFTER `amt_total`,
 ADD COLUMN `prj_total` DECIMAL(9,2)  NOT NULL DEFAULT 0 COMMENT 'amount funded from the project account - this is an information field only' AFTER `prj_subtotal`;

-- (assume) all current freelance payments transfer from escrow
UPDATE invoices SET prj_subtotal=(amt_freelancer+amt_htw), prj_total=amt_total WHERE (action & 0x7f000000 = 0x02000000) AND (action & 0x00000002 = 0x00000002) AND status = 1;

