-- transform project_global_status
DELIMITER //

DROP PROCEDURE IF EXISTS `temp_proc`//
CREATE PROCEDURE temp_proc()
BEGIN
  DECLARE max_global_status INTEGER;
  SELECT MAX(`project_global_status`) INTO max_global_status FROM `projects`;
  IF (max_global_status <= 5) THEN
    UPDATE `projects` SET `project_global_status` = POW(2, `project_global_status` - 1) WHERE `project_global_status` > 0;
  END IF;
END//

DELIMITER ;

CALL temp_proc();

DROP PROCEDURE IF EXISTS `temp_proc`;

-- change comment
ALTER TABLE `projects` MODIFY COLUMN `project_global_status` TINYINT(4)  NOT NULL DEFAULT 0 COMMENT 'global status (globally unified status definition - each state is a flag, but a job can only be in one state at a time.)';
