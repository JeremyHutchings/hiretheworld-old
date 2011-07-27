require "rubygems"
gem "test-unit"
require "test/unit"
require "selenium-webdriver"
Dir[File.dirname(__FILE__) + '/helpers/*.rb'].each {|file| require file }
include MainButtonHelper
include FormFillHelper

class TestLoginSuccess < Test::Unit::TestCase

  def setup
    puts `sh /home/lochan/selenium_test_cases/clean-db.sh`
    $site = 'http://crone.local' if $site.nil?
    $browser = :firefox if $driver.nil?
    $driver = Selenium::WebDriver.for $browser
    $driver.get $site
    $wait = Selenium::WebDriver::Wait.new(:timeout => 5)
  end

  def teardown
    $driver.quit
  end

  def test_login_bad_username
    click_login
    assert_true $driver[:name => 'user_name'].displayed?
    assert_true $driver[:name => 'password'].displayed?

    login_form_fill_hansolo
    elem = $driver[:xpath => "//div[contains(@class,'login-box')]/div/label[@class='error']"]
    assert_equal 'Invalid user name', elem.text
  end

  def test_login_bad_password
    click_register
    register_form_fill_lando
    browse_to_logout
    click_login
    assert_true $driver[:name => 'user_name'].displayed?
    assert_true $driver[:name => 'password'].displayed?
    
    $driver[:name => 'user_name'].send_keys 'lando'
    $driver[:name => 'password'].send_keys '123456'
    $driver[:xpath => "//form[@id='login-form']/div/div[6]/a"].click
    wait_for_page_load

    elem = $driver[:xpath => "//div[contains(@class,'login-box')]/div/label[@class='error']"]
    assert_equal 'Invalid password', elem.text
  end

  def test_login_success
    click_register
    register_form_fill_lando
    browse_to_logout
    click_login
    assert_true $driver[:name => 'user_name'].displayed?
    assert_true $driver[:name => 'password'].displayed?
   
    login_form_fill_lando

    elem = $driver[:xpath => "//ul[@id='navRight']/li[4]/a"]
    assert_equal 'lando', elem.text
  end

end
