#!/usr/bin/sh

# CONTEST_LIST=547,539,518,434,226,205,136,104,508,451
# script returns a random list of 10 contest_ids
CONTEST_LIST=`python ./htw-get-mkt-materials.py`

python ./htw-get-sample-contest-list.py ${CONTEST_LIST} > ../../mkt/static/includes/contests/sample-contests-list.php
python ./htw-get-sample-contest-thumbnails.py ${CONTEST_LIST}
