#!/bin/bash

unzip -p postal_codes.zip postal_codes.csv > populardata_pc_ca.txt
unzip -p zip_codes.zip ZIP_CODES.txt > populardata_pc_us.txt

mysql -uroot geocode < init.sql
mysqlimport -uroot --local --ignore-lines=1 --fields-optionally-enclosed-by="\"" --fields-terminated-by="\|" --lines-terminated-by="\r\n" geocode ~/data/geo/populardata.com/populardata_pc_ca.txt
mysqlimport -uroot --local --fields-optionally-enclosed-by="\"" --fields-terminated-by=, --lines-terminated-by="\r\n" geocode ~/data/geo/populardata.com/populardata_pc_us.txt
mysql -uroot geocode < post.sql

rm *.txt
