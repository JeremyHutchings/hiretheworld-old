require "rubygems"
gem "test-unit"
require 'test/unit'
Dir[File.dirname(__FILE__) + '/Test*.rb'].each {|file| require file }

$site = ARGV[0] unless ARGV[0].nil?
