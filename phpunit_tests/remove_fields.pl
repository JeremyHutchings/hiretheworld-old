#!/usr/bin/perl

# remove field(s) from fixture file piped into stdin

use strict;
use warnings;

my $numArgs = @ARGV;
die("at least one field name is required\n") if ($numArgs == 0);

# if multi == 1, skip lines until the next proper field
my $multi = 0;

my @lines = <STDIN>;
foreach my $line (@lines)
{
  if ($line =~ /^-/)
  {
    # don't handle record breaking lines for now
  }
  elsif ($line =~ /^\s+(\w+):\s*(.*)$/)
  {
    $multi = 0;

    my $field = $1;
    my $symbol = $2;

    if (grep $_ eq $field, @ARGV)
    {
      print "found $field\n";
      if ($symbol =~ /^|/)
      {
        $multi = 1;
      }

      next;
    }

  }
  elsif ($multi == 1)
  {
    next;
  }

  print "$line";
}
