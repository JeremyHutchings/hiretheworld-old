#!/bin/bash

ssh -p9023 htw@dev.hiretheworld.com "cd ~/public_html/htw_dev; git checkout master; git pull origin master; cd mkt; git checkout master; git pull origin master; cd ..; /usr/bin/php list_app_paths.php > app_paths.php;"
ssh -p9023 htw@dev.hiretheworld.com "cd ~/public_html/htw_dev; echo '-- SQL scripts available to run:'; ls dev_scripts/sql/*.sql;"

