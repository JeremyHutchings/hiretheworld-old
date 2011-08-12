#!/bin/bash

ssh -p9023 htw@stage.hiretheworld.com "cd ~/public_html/htw_stage; git checkout production; git pull origin production; git submodule update; /usr/bin/php list_app_paths.php > app_paths.php;"
ssh -p9023 htw@stage.hiretheworld.com "/usr/bin/php /home/htw/db_sync_stage_from_live.php"
ssh -p9023 htw@stage.hiretheworld.com "cd ~/public_html/htw_stage; echo '-- SQL scripts available to run:'; ls dev_scripts/sql/*.sql;"

