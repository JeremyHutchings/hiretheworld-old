args = ""
ARGV.each { |arg| args+=" "+arg }
File.open('errors.log', 'w'){|f|
  f << ''
}
# test suite automatically runs all tests that are required, no additional calls needed
Dir[File.dirname(__FILE__) + '/Test*.rb'].each { |file| system "./runTests.sh \""+file+args+"\" nodb" unless (file.include? 'RetryErrors.rb' or file.include? 'prepareIRB.rb') }