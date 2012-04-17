#!/bin/bash

zcat cities.txt.gz > maxmind_cities.txt

mysql -uroot geocode < init.sql
mysqlimport -uroot --local --ignore-lines=1 --fields-optionally-enclosed-by="\"" --fields-terminated-by=, --lines-terminated-by="\n" geocode ~/data/geo/geolite.maxmind.com/maxmind_cities.txt
mysql -uroot geocode < post.sql

rm *.txt
