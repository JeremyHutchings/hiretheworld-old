#!/bin/bash
# change to proper working directory
WD="$(cd "${0%/*}" 2>/dev/null; echo "$PWD"/"${0##*/}")"
cd `dirname $WD`'/..'
WD=`pwd`

cp .htaccess.default .htaccess
cp index.default.php index.php
cp application/config/config.default.php application/config/config.php
cp application/config/database.default.php application/config/database.php

git clone ssh://git@hiretheworld.repositoryhosting.com/hiretheworld/openfire.git
cp openfire/conf/openfire.xml.default openfire/conf/openfire.xml

cd mkt
git clone ssh://git@hiretheworld.repositoryhosting.com/hiretheworld/htw-blog.git blog
cd ..

php list_app_paths.php > app_paths.php

dev_scripts/set_permissions.sh
