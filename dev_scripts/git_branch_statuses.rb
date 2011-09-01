# get list of all remote branches
branches = `git branch -r`

puts 'branch,last commit author,last commit date,last commit date (relative)'

# call git log on each branch
branches.each do |branch|
  next if branch.include? 'origin/master'
  print branch.strip + ','
  puts `git log -n1 --date=local --pretty=%cn,%cd,%cr #{branch.strip}`
end

time = Time.new
puts 'last updated: ' + time.strftime('%Y-%m-%d %H:%M:%S')
