#!/usr/bin/perl

use strict;

my $branch = `git branch | grep "*"`;
$branch =~ s/\*\s+//;

print $branch;
