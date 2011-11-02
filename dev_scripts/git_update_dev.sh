#!/bin/bash

# first parameter: main application branch name - defaults to 'development'
# second parameter: mkt branch - defaults to 'master'

APP_BR="development"
MKT_BR="master"

if [ $# -ge 1 ]; then
  APP_BR=$1
fi

if [ $# -ge 2 ]; then
  MKT_BR=$2
fi

SSHCMD="ssh htw@cypress.hiretheworld.com"
REMOTE_BASEPATH="~/public_html/htw_dev"

$SSHCMD "cd $REMOTE_BASEPATH; git checkout $APP_BR; git pull origin $APP_BR; cd mkt; git checkout $MKT_BR; git pull origin $MKT_BR; cd ..; /usr/bin/php list_app_paths.php > app_paths.php;"
$SSHCMD "$REMOTE_BASEPATH/dev_scripts/update_config_version.pl";
$SSHCMD "cd $REMOTE_BASEPATH; echo '-- SQL scripts available to run:'; ls dev_scripts/sql/*.sql;"

