#!/bin/bash
# change to proper working directory
WD="$(cd "${0%/*}" 2>/dev/null; echo "$PWD"/"${0##*/}")"
cd `dirname $WD`'/..'
WD=`pwd`

# set permissions for the entire project
# - the operations in this script need to be separated out because they
#   require elevated permissions (using sudo)

# chown/chmod subdirectories
# - 1st argument is the target base directory
# - 2nd argument is a list of subdirectories to chown/chmod
function setPermissions()
{
  TARGET=$1
  SUBDIR=$2

  for i in $SUBDIR
  do
    mkdir -p $TARGET/$i
    sudo chown -R www-data $TARGET/$i
    sudo chmod -R g+w $TARGET/$i
  done
}

# assets_cache
setPermissions "." "assets_cache assets_cache/images"

# app upload
setPermissions "application" "tmp"

# sitemap generation
setPermissions "." "sitemaps"

# marketing images
# marketing credibility numbers & semi-scalable landing pages
setPermissions "mkt" "images static"

# landing page config files
setPermissions "dev_scripts/mkt" "landing-pages"

# blog
setPermissions "mkt/blog/wp-content/" "plugins themes upgrade uploads"

# forum
setPermissions "forum" "cache conf uploads"

# openfire
setPermissions "openfire" "conf lock logs run"
# openfire also needs write permission to its own directory (only)
sudo chown www-data openfire
# openfire needs explicit permission to write to its config file
if [ ! -f openfire/conf/openfire.xml ];
then
  cp openfire/conf/openfire.xml.default openfire/conf/openfire.xml
fi
sudo chown www-data:www-data openfire/conf/openfire.xml
