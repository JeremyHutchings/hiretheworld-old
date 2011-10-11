#!/bin/bash

unzip -p zipcode.zip zipcode.csv > civicspace_pc_us.txt

mysql -uroot geocode < init.sql
mysqlimport -uroot --local --ignore-lines=1 --fields-optionally-enclosed-by="\"" --fields-terminated-by=, --lines-terminated-by="\n" geocode ~/data/geo/misc/civicspace_pc_us.txt
mysqlimport -uroot --local --fields-optionally-enclosed-by="\"" --fields-terminated-by=, --lines-terminated-by="\n" geocode ~/data/geo/misc/fips_3166_2.csv
mysqlimport -uroot --local --fields-optionally-enclosed-by="\"" --fields-terminated-by=, --lines-terminated-by="\n" geocode ~/data/geo/misc/fips_10_4.csv
mysql -uroot geocode < post.sql

rm *.txt
