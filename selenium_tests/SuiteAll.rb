require "rubygems"
gem "test-unit"
require 'test/unit'
Dir[File.dirname(__FILE__) + '/Test*.rb'].each {|file| require file }

# takes a cmd line arg to specify which site to check out
$site = ARGV[0] unless ARGV[0].nil?
