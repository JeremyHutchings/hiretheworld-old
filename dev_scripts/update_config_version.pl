#!/usr/bin/perl

use strict;

use Cwd 'abs_path';
use File::Basename;

my $config_path = "application/config/config.php";

my $dir = dirname(abs_path($0));
my $basedir = dirname(abs_path($dir));

$config_path = "$basedir/$config_path";

# open file
open(FILE, $config_path);
my @lines = <FILE>;
close(FILE);

# open file for overwrite
open(FILE, ">$config_path");

# filter on file
foreach my $line (@lines)
{
  if ($line =~ /^(\$config\['version'\]\s*=\s*')(\d+)\.(\d+)\.(\d+)(';\s*)$/)
  {
    # increment the last part of the version number only
    my $version = $4;
    $version++;

    $line = "$1$2.$3.$version$5";
  }

  print FILE $line;
}

close(FILE);

