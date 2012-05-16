args = ""
ARGV.each { |arg| args+=" "+arg }
f = File.open("errors.log") or die "Unable to open file..."
errors=[]  # start with an empty array
f.each_line {|line|
  errors.push line
}
if errors.length > 0
	puts 'Attempting to resolve errors'
	puts 'Note: This script does not retry failures'
	try = 1
	while try <= 3
		puts "Try number: "+try.to_s
		errors.each_with_index{|name, i|
			test = /(.+?)\((.+?)\)/.match(name)
			if system "./runTests.sh \""+test[2]+".rb"+args+"\" nodb "+test[1] 
				errors[i] = false
			end
		}
		errors.delete(false)
		if errors.length == 0
			puts 'All errors resolved successfully!'
			break
		end
		try+=1
	end
	File.open('errors.log', 'w'){|f|
	  errors.each{|errors|
	    f << error
	    f << "\n"
	  }
	}
	if errors.length != 0
		puts 'Errors unresolved'
	end
else
	puts 'There are no errors in errors.log'
end