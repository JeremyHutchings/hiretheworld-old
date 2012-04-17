#!/bin/bash

# first parameter: main application branch name - defaults to 'master'
# second parameter: mkt branch - checked out and pulled if specified

APP_BR="production"
if [ $# -ge 1 ]; then
  APP_BR=$1
fi

SSHCMD="ssh htw@192.168.102.129"
REMOTE_BASEPATH="~/public_html/htw_stage"

$SSHCMD "cd $REMOTE_BASEPATH; git checkout $APP_BR; git pull origin $APP_BR; git submodule update; /usr/bin/php list_app_paths.php > app_paths.php;"

if [ $# -ge 2 ]; then
  MKT_BR=$2

  $SSHCMD "cd $REMOTE_BASEPATH; cd mkt; git checkout $MKT_BR; git pull origin $MKT_BR;"
fi

$SSHCMD "$REMOTE_BASEPATH/dev_scripts/update_config_version.pl";
$SSHCMD "rm -f $REMOTE_BASEPATH/assets_cache/*.css; rm -f $REMOTE_BASEPATH/assets_cache/*.js";
$SSHCMD "/usr/bin/php /home/htw/db_sync_stage_from_live.php"
$SSHCMD "cd $REMOTE_BASEPATH; echo '-- SQL scripts available to run:'; ls dev_scripts/sql/*.sql;"

