#!/bin/bash
echo "DROPPING HTW_TEST DATABASE"
echo "drop database IF EXISTS htw_test" | mysql -uroot
echo "CREATING HTW_TEST FROM HTW"
echo "create database htw_test" | mysql -uroot
mysqldump -uroot --opt --skip-comments --no-data htw | mysql -uroot htw_test
mysql -uroot htw_test < selenium_scripts.sql

../dev_scripts/update_config_version.pl
