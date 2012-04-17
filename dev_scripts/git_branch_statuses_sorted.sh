#!/bin/bash

./git_branch_statuses.rb unix_ts | sort -t, -n +1 -2 | perl -pe 's/^(.+?),\d+/$1/'

