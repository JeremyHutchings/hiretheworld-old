require "rubygems"
gem "test-unit"
require 'test/unit'

# test suite automatically runs all tests that are required, no additional calls needed
Dir[File.dirname(__FILE__) + '/Test*.rb'].each { |file| require file unless (file.include? 'RetryErrors.rb' or file.include? 'prepareIRB.rb' or file.include? 'TestOldPathToHired.rb') }

# check arguments for browser or headless specification
ARGV.each { |arg|
    if arg.downcase.include? 'chrome'
        $browser = 'chrome'
    elsif arg.downcase.include? 'firefox'
        $browser = 'firefox'
    elsif arg.downcase.include? 'internetexplorer'
        $browser = 'ie'
    elsif arg.downcase.include? 'headless'
        $headless = true 
    end}

