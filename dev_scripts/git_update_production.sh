#!/bin/bash
# change to proper working directory
WD="$(cd "${0%/*}" 2>/dev/null; echo "$PWD"/"${0##*/}")"
cd `dirname $WD`'/..'

SSHCMD="ssh htw@hiretheworld.com"
REMOTE_BASEPATH="~/public_html/hiretheworld.com"

$SSHCMD "cd $REMOTE_BASEPATH/mkt/blog; git checkout master; git pull; git add -A; git commit -m \"* Auto adding the blog files\"; git push;"
git stash
git checkout master
git pull origin master
git checkout production
git pull origin production
git merge master
git push
cd mkt/blog
git checkout master
git pull origin master
git add .
git commit -m "* Updating blog files"
git push
cd ../..

# check for git conflicts before continuing
GITCONFLICTS=`find | egrep -i "(\/crons|\.(css|js|php|pl|py|rb|sh|sql|txt|xml))$" | xargs -d\\\n egrep "^(<{7}|={7}|>{7})(\s|$)"`
if [ "$GITCONFLICTS" != "" ]; then  
  echo "FOUND GIT CONFLICT MARKERS!" 
  echo "$GITCONFLICTS"
  exit
fi

$SSHCMD "cd $REMOTE_BASEPATH; ./dev_scripts/email_git_changes.sh;"
$SSHCMD "cd $REMOTE_BASEPATH; git checkout -- .; git checkout production; git pull; cd mkt/blog; git checkout master; git pull; cd ../..;"
$SSHCMD "cd $REMOTE_BASEPATH; /usr/bin/php list_app_paths.php > app_paths.php;"
$SSHCMD "cd $REMOTE_BASEPATH; ./dev_scripts/update_config_version.pl";
$SSHCMD "cd $REMOTE_BASEPATH; rm -f ./assets_cache/*.css; rm -f ./assets_cache/*.js";
$SSHCMD "cd $REMOTE_BASEPATH; ./dev_scripts/check_permissions.php";
$SSHCMD "cd $REMOTE_BASEPATH; echo '-- SQL scripts available to run:'; ls dev_scripts/sql/*.sql;"
