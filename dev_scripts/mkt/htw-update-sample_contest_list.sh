#!/usr/bin/sh

CONTEST_LIST=547,539,518,434,226,205,136,104,508,451

python ~/bin/htw-get-sample-contest-list.py ${CONTEST_LIST} > ./static/includes/contests/sample-contests-list.php
python ~/bin/htw-get-sample-contest-thumbnails.py ${CONTEST_LIST}
