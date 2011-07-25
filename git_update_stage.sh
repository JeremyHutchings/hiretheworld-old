ssh -p9023 htw@dev.hiretheworld.com "cd ~/public_html/htw_stage; git checkout production; git pull origin production; git submodule update; /usr/bin/php list_app_paths.php > app_paths.php;"
