#!/bin/bash

unzip -p zips.csv.zip zips.csv > sourceforge_pc_us.txt

mysql -uroot geocode < init.sql
mysqlimport -uroot --local --ignore-lines=1 --fields-optionally-enclosed-by="\"" --fields-terminated-by=", " --lines-terminated-by="\n" geocode ~/data/geo/misc/sourceforge.net/sourceforge_pc_us.txt
mysql -uroot geocode < post.sql

rm *.txt
