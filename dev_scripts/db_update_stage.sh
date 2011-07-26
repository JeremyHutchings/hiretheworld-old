#!/bin/bash

ssh -p9023 htw@stage.hiretheworld.com "/usr/bin/php /home/htw/db_sync_stage_from_live.php"
