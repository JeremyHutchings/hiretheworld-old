#!/usr/bin/ruby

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
  puts `git log -n1 --date=local --pretty=%cn,%cd,%cr #{branch}`
end

time = Time.new
puts 'last updated: ' + time.strftime('%Y-%m-%d %H:%M:%S')
