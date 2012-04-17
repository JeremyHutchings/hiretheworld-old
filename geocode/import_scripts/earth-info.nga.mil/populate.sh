#!/bin/bash

#unzip -p aa.zip aa.txt > nga.txt
#unzip -p ca.zip ca.txt > nga.txt
#unzip -p af.zip af.txt > nga.txt
unzip -p geonames_dd_dms_date_20110926.zip geonames_dd_dms_date_20110926.txt > nga.txt

mysql -uroot geocode < init.sql
mysqlimport -uroot --local --ignore-lines=1 --fields-optionally-enclosed-by="\"" --fields-terminated-by="\t" --lines-terminated-by="\n" geocode ~/data/geo/earth-info.nga.mil/nga.txt
mysql -uroot geocode < post.sql

rm *.txt
