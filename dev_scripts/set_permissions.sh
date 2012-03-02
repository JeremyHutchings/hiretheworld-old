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
setPermissions "." "assets_cache"

# app upload
setPermissions "application" "tmp"

# sitemap generation
setPermissions "application" "sitemaps"

# marketing home images
setPermissions "mkt/images" "home4"

# marketing cropped images
setPermissions "mkt/images" "featured-marketing-cropped"

# marketing credibility numbers
setPermissions "mkt/static/includes" "credibility_numbers"

# blog
setPermissions "mkt/blog/wp-content/" "uploads"

# forum
setPermissions "forum" "cache conf uploads"
