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
    if ($1 !~ /^Merge branch\s/)
    {
      push(@changelog, $1);
    }

  }

  # extract matching reference numbers
  my @matches = ($change =~ /#(\d+)/g);
  foreach my $match (@matches)
  {
    $refs{$match} = 1;
  }

}

print "<html><body>";

my $time = localtime();
print "<h1>changes merged into branch \"$branch\" on $time:</h1>\n";

my $keys = '';
my @keys = sort(keys(%refs));
foreach my $key (@keys)
{
  $keys .= "<li><a href=\"http://redmine.hiretheworld.com/issues/$key\">$key</a></li>\n";
}
$keys = "<ul>\n$keys</ul>";

print "<h2>redmine tickets referenced:</h2>\n\n$keys\n\n";


my $changelog = join("\n<hr />\n", @changelog);
print "<h2>change log:</h2>\n<hr />\n$changelog\n<hr />\n";

print "</body></html>";