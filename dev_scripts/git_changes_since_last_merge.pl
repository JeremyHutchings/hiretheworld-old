#!/usr/bin/perl

use strict;

# get current branch name
my $branch = `git branch | grep "*"`;
$branch =~ s/\*\s+//;

my $changes = `git log --pretty=oneline HEAD..origin/$branch`;

