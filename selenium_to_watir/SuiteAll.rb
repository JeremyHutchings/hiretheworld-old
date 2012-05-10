require "rubygems"
gem "test-unit"
require 'test/unit'

# test suite automatically runs all tests that are required, no additional calls needed
Dir[File.dirname(__FILE__) + '/Test*.rb'].each { |file| require file }

# first command line argument lets you pick which site to use; defaults to localhost
$site = ARGV[0] unless ARGV[0].nil?

# second argument lets you pick browser; defaults to firefox
$browser = ARGV[1].intern unless ARGV[1].nil?
