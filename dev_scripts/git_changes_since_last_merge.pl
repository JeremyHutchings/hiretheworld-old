#!/usr/bin/perl

# get changes since last merge
use strict;

# get current branch name
my $branch = `git branch | grep "*"`;
$branch =~ s/\*\s+//;
chomp($branch);

# run git fetch
system('git fetch > /dev/null');

# get log changes since last merge
my $changes = `git log --pretty=oneline HEAD..origin/$branch`;
my @changes = split /\n/, $changes;

# store any #\d+ patterns
my %refs = ();

# store changelog without hash
my @changelog;

foreach my $change (@changes)
{
  # extract change log text
  if ($change =~ /\w+\s+(.*)$/)
  {
    push(@changelog, $1);
  }

  # extract matching reference numbers
  my @matches = ($change =~ /#(\d+)/g);
  foreach my $match (@matches)
  {
    $refs{$match} = 1;
  }

}

my $time = localtime();
print "changes merged into branch \"$branch\" at $time:\n\n";

my @keys = sort(keys(%refs));
my $keys = join(", ", @keys);
print "redmine tickets referenced:\n\n$keys\n\n";

print "----- ----- ----- ----- ----- ----- ----- ----- ----- ----- ----- -----\n\n\n\n";

my $changelog = join("\n\n----- ----- ----- ----- ----- -----\n\n", @changelog);
print "change log:\n\n----- ----- ----- ----- ----- ----- ----- ----- ----- ----- ----- -----\n\n$changelog\n\n----- ----- ----- ----- ----- -----\n\n";

