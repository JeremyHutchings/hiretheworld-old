#!/bin/bash
# change to proper working directory
WD="$(cd "${0%/*}" 2>/dev/null; echo "$PWD"/"${0##*/}")"
cd `dirname $WD`'/..'

./dev_scripts/git_changes_since_last_merge.pl | mutt -e "set content_type=text/html" -s "production server updating" samson@hiretheworld.com duncan@hiretheworld.com arash@hiretheworld.com lois@hiretheworld.com terry@hiretheworld.com andrew.king@hiretheworld.com

