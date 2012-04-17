#!/bin/bash

#unzip -p data/CA.zip CA.txt > geonames_main.txt
unzip -p data/allCountries.zip allCountries.txt > geonames_main.txt
unzip -p data/alternateNames.zip alternateNames.txt > geonames_alt.txt
grep -v "^#" data/countryInfo.txt > geonames_country.txt
cat data/admin1CodesASCII.txt > geonames_admin1Codes.txt
cat data/featureCodes_en.txt > geonames_featureCodes.txt
unzip -p data/allCountries_pc.zip allCountries.txt > geonames_pc.txt

mysql -uroot geocode < init.sql
#mysqlimport -uroot --local --fields-optionally-enclosed-by="\"" --fields-terminated-by="\t" --lines-terminated-by="\n" geocode ~/data/geo/geonames.org/geonames_main.txt
#mysqlimport -uroot --local --fields-optionally-enclosed-by="\"" --fields-terminated-by="\t" --lines-terminated-by="\n" geocode ~/data/geo/geonames.org/geonames_alt.txt
#mysqlimport -uroot --local --fields-optionally-enclosed-by="\"" --fields-terminated-by="\t" --lines-terminated-by="\n" geocode ~/data/geo/geonames.org/geonames_country.txt
mysqlimport -uroot --local --columns="id,name,asciiname,alternatenames,latitude,longitude,fclass,fcode,country,cc2,admin1,admin2,admin3,admin4,population,elevation,gtopo30,timezone,moddate" geocode ~/data/geo/geonames.org/geonames_main.txt
mysqlimport -uroot --local --columns="id,geonameid,isoLanguage,alternateName,isPreferredName,isShortName" geocode ~/data/geo/geonames.org/geonames_alt.txt
mysqlimport -uroot --local geocode ~/data/geo/geonames.org/geonames_country.txt
mysqlimport -uroot --local geocode ~/data/geo/geonames.org/geonames_admin1Codes.txt
mysqlimport -uroot --local geocode ~/data/geo/geonames.org/geonames_featureCodes.txt
mysqlimport -uroot --local --columns="cc2,pc,name,admin1_name,admin1_code,admin2_name,admin2_code,admin3_name,admin3_code,latitude,longitude,accuracy" geocode ~/data/geo/geonames.org/geonames_pc.txt
mysql -uroot geocode < post.sql

rm *.txt
