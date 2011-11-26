#!/usr/bin/perl

# get changes since last merge
use strict;

# get current branch name
my $branch = `git branch | grep "*"`;
$branch =~ s/\*\s+//;

my $changes = `git log --pretty=oneline HEAD..origin/$branch`;

