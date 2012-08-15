#!/bin/bash

# first parameter:  main application branch name - defaults to 'development'
# second parameter: mkt branch - defaults to 'master'
# third parameter:  sub-server running on dev

# if first or second parameter is '.', do a git pull only (for that parameter)

# change to proper working directory
WD="$(cd "${0%/*}" 2>/dev/null; echo "$PWD"/"${0##*/}")"
cd `dirname $WD`'/..'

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

if [ $# -ge 3 ]; then
  REMOTE_BASEPATH="${REMOTE_BASEPATH}_${3}"
fi

if [ $APP_BR = '.' ]; then
  REMOTE_CMD_APP="git pull;"
else
  REMOTE_CMD_APP="git checkout $APP_BR; git pull origin $APP_BR;"
fi

if [ $MKT_BR = '.' ]; then
  REMOTE_CMD_MKT="git pull;"
else
  REMOTE_CMD_MKT="git checkout $MKT_BR; git pull origin $MKT_BR;"
fi

REMOTE_CMD="cd $REMOTE_BASEPATH; $REMOTE_CMD_APP cd mkt/blog; $REMOTE_CMD_MKT cd ../..; /usr/bin/php list_app_paths.php > app_paths.php;"

# check for git conflicts before continuing
GITCONFLICTS=`find | egrep -i "(\/crons|\.(css|js|php|pl|py|rb|sh|sql|txt|xml))$" | xargs -d\\\n egrep "^(<{7}|={7}|>{7})(\s|$)"`
if [ "$GITCONFLICTS" != "" ]; then  
  echo "FOUND GIT CONFLICT MARKERS!" 
  echo "$GITCONFLICTS"
  exit
fi

$SSHCMD $REMOTE_CMD
$SSHCMD "$REMOTE_BASEPATH/dev_scripts/update_config_version.pl"
$SSHCMD "rm -f $REMOTE_BASEPATH/assets_cache/*.css; rm -f $REMOTE_BASEPATH/assets_cache/*.js";
$SSHCMD "cd $REMOTE_BASEPATH; echo '-- SQL scripts available to run:'; ls dev_scripts/sql/*.sql;"

