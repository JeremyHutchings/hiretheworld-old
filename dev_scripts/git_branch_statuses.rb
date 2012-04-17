#!/usr/bin/ruby

# handle command line arguments
unix_ts = false
ARGV.each do |argv|
  unix_ts = true if argv == 'unix_ts'
end

# prune remote branch index
`git remote prune origin`

# get list of all remote branches
branches = `git branch -r`

puts 'branch,last commit author,last commit date,last commit date (relative)'

# call git log on each branch
branches.each do |branch|
  next if branch.include? 'origin/HEAD'
  branch = branch.strip
  print branch + ','

  if unix_ts
    puts `git log -n1 --date=local --pretty=%ct,%cn,%cd,%cr #{branch}`
  else
    puts `git log -n1 --date=local --pretty=%cn,%cd,%cr #{branch}`
  end
end

time = Time.new
puts 'last updated: ' + time.strftime('%Y-%m-%d %H:%M:%S')
