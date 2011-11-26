#!/usr/bin/perl

use strict;

my $branch = `git branch | grep "*"`;
$branch =~ s/\*\s+//;

my $changes = `git log --pretty=oneline HEAD..origin/$branch`;

