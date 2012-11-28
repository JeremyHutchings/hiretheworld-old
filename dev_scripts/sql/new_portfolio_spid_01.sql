-- add a system project id field to all BaseProject derrived classes

ALTER TABLE `dt_projects`
  ADD COLUMN `spid` BIGINT(20) DEFAULT NULL COMMENT 'system project id' AFTER `id`,
  ADD UNIQUE INDEX `spid`(`spid`);

ALTER TABLE `dt_entries`
  ADD COLUMN `spid` BIGINT(20) DEFAULT NULL COMMENT 'system project id' AFTER `id`,
  ADD UNIQUE INDEX `spid`(`spid`);

ALTER TABLE `fr_jobs`
  ADD COLUMN `spid` BIGINT(20) DEFAULT NULL COMMENT 'system project id' AFTER `id`,
  ADD UNIQUE INDEX `spid`(`spid`);

ALTER TABLE `fr_assignments`
  ADD COLUMN `spid` BIGINT(20) DEFAULT NULL COMMENT 'system project id' AFTER `id`,
  ADD UNIQUE INDEX `spid`(`spid`);

ALTER TABLE `vt_contests`
  ADD COLUMN `spid` BIGINT(20) DEFAULT NULL COMMENT 'system project id' AFTER `id`,
  ADD UNIQUE INDEX `spid`(`spid`);

ALTER TABLE `portfolio_sets`
  ADD COLUMN `spid` BIGINT(20) DEFAULT NULL COMMENT 'system project id' AFTER `id`,
  ADD UNIQUE INDEX `spid`(`spid`);

ALTER TABLE `portfolio_items`
  ADD COLUMN `spid` BIGINT(20) DEFAULT NULL COMMENT 'system project id' AFTER `id`,
  ADD UNIQUE INDEX `spid`(`spid`);

ALTER TABLE `users`
  ADD COLUMN `spid` BIGINT(20) DEFAULT NULL COMMENT 'system project id' AFTER `id`,
  ADD UNIQUE INDEX `spid`(`spid`);

