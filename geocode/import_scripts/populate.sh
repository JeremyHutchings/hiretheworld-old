#!/bin/bash

# get working directory
WD="$(cd "${0%/*}" 2>/dev/null; echo "$PWD"/"${0##*/}")"
cd `dirname $WD`
WD=`pwd`

SUBDIRS="earth-info.nga.mil geolite.maxmind.com geonames.org misc misc/sourceforge.net populardata.com htw"

for i in $SUBDIRS
do
  cd $i
  ./populate.sh
  cd $WD
done

