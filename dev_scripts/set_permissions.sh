#!/bin/bash
# change to proper working directory
WD="$(cd "${0%/*}" 2>/dev/null; echo "$PWD"/"${0##*/}")"
cd `dirname $WD`'/..'
WD=`pwd`

# set permissions for the entire project
# - the operations in this script need to be separated out because they
#   require elevated permissions (using sudo)

# blog
cd mkt/blog/wp-content/
sudo chown -R www-data uploads
sudo chmod -R g+w uploads
cd $WD

# forum
cd tether
sudo chown -R www-data cache
sudo chown -R www-data conf
sudo chown -R www-data uploads
sudo chmod -R g+w cache
sudo chmod -R g+w conf
sudo chmod -R g+w uploads
cd $WD
