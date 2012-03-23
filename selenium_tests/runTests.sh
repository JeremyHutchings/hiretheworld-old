#!/bin/bash

RUNDB='db'
if [ $# -eq 0 ]; then
  echo 'YOU FIAL. WHERE IS YOUR TEST NAME?'
  exit
fi
if [ $# -ge 2 ]; then
  RUNDB=$2
fi
if [ $RUNDB == "db" ]; then
  echo "DROPPING HTW_TEST DATABASE"
  echo "drop database IF EXISTS htw_test" | mysql -uroot
  echo "CREATING HTW_TEST FROM HTW"
  echo "create database htw_test" | mysql -uroot
  mysqldump -uroot --opt --skip-comments --no-data htw | mysql -uroot htw_test
  mysql -uroot htw_test < selenium_scripts.sql

fi

../dev_scripts/update_config_version.pl

if [ $# -eq 3 ]; then
  ruby $1 --name $3
else
  ruby $1
fi
