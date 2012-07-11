#!/bin/bash

HEADLESS=0
if [ $# -ge 1 ]; then
  if [ "$1" == "headless" ]; then
    HEADLESS=1
  fi
fi

RUNDB='db'
if [ $# -eq $HEADLESS ]; then
  echo 'YOU FIAL. WHERE IS YOUR TEST NAME?'
  exit
fi

if [ $HEADLESS -eq 1 ]; then
  if [ $# -ge 3 ]; then
    RUNDB=$3
  fi
else
  if [ $# -ge 2 ]; then
    RUNDB=$2
  fi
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

if [ $HEADLESS -eq 1 ]; then
  if [ $# -eq 4 ]; then
    ruby $2 headless --name $4
  else
    ruby $2 headless
  fi
else
  if [ $# -eq 3 ]; then
    ruby $1 --name $3
  else
    ruby $1
  fi
fi