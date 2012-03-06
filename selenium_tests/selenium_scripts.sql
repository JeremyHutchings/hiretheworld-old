DROP PROCEDURE IF EXISTS `selenium_populate`;

DROP PROCEDURE IF EXISTS `selenium_truncate`;

DELIMITER $$

CREATE PROCEDURE `selenium_populate`()
BEGIN
  DECLARE tbl CHAR(200);
  DECLARE done INT DEFAULT FALSE;
  DECLARE tbls CURSOR FOR SELECT CONCAT('insert into htw_test.', name, ' select * from htw.', name) FROM  htw.selenium_tables;
  DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;

  OPEN tbls;
  LOOP1: LOOP
    FETCH tbls INTO tbl;
    IF done THEN
      LEAVE LOOP1;
    END IF;
    SET @tbl := tbl;
    PREPARE stmt FROM @tbl;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;

  END LOOP LOOP1;
  CLOSE tbls;
END$$

CREATE PROCEDURE `selenium_truncate`()
BEGIN
  DECLARE tbl CHAR(200);
  DECLARE done INT DEFAULT FALSE;
  DECLARE tbls CURSOR FOR SELECT CONCAT('truncate table ', TABLE_NAME) FROM information_schema.tables WHERE table_name NOT IN ( SELECT NAME FROM htw.selenium_tables ) AND table_type = 'base table' AND table_schema = 'htw_test';
  DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;

  OPEN tbls;
  LOOP1: LOOP
    FETCH tbls INTO tbl;
    IF done THEN
      LEAVE LOOP1;
    END IF;
    SET @tbl := tbl;
    PREPARE stmt FROM @tbl;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;

  END LOOP LOOP1;
  CLOSE tbls;
END$$

DELIMITER ;

CALL selenium_populate;