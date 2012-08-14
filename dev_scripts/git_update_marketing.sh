#!/bin/bash
# change to proper working directory
WD="$(cd "${0%/*}" 2>/dev/null; echo "$PWD"/"${0##*/}")"
cd `dirname $WD`'/..'

ssh htw@hiretheworld.com "cd ~/public_html/hiretheworld.com/mkt/blog; git checkout master; git pull; git add .; git commit -m \"* Auto adding the blog files\"; git push;"
git stash
git checkout master
git pull
git push
git checkout production
git pull
git merge master
git push
cd mkt/blog
git checkout master
git pull
git add .
git commit -m "* Updating blog files"
git push
cd ../..
ssh htw@hiretheworld.com "cd ~/public_html/hiretheworld.com/mkt/blog; git checkout master; git pull;"
