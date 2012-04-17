#!/bin/bash

mysql -uroot geocode < init.sql
mysqldump -uroot --create-options htw countries provinces | mysql -uroot geocode
mysql -uroot geocode < post.sql

