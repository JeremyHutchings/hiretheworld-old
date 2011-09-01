#!/usr/bin/sh

# find out absolute path to the dev_script/mkt directory
DIR="$( cd -P "$( dirname "$0" )" && pwd )"

# CONTEST_LIST=547,539,518,434,226,205,136,104,508,451
# script returns a random list of 10 contest_ids
CONTEST_LIST=`python ${DIR}/htw-get-mkt-materials.py`

python ${DIR}/htw-get-sample-contest-list.py ${CONTEST_LIST} > ${DIR}/../../mkt/static/includes/contests/sample-contests-list.php
python ${DIR}/htw-get-sample-contest-thumbnails.py ${CONTEST_LIST}
