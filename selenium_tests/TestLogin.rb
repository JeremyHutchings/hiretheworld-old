require "rubygems"
gem "test-unit"
require "test/unit"
require "selenium-webdriver"
# require all the helper files, but...
Dir[File.dirname(__FILE__) + '/helpers/*.rb'].each {|file| require file }
# ... include only the ones you will use.  Helper helper y'alls
include MainButtonHelper
include FormFillHelper

class TestLogin < Test::Unit::TestCase

  # setup is run before every test
  def setup
    `php #{File.dirname(__FILE__)}/../dev_scripts/db_clean_local.php`
    $site = 'http://localhost' if $site.nil?
    $browser = :firefox if $driver.nil?
    $driver = Selenium::WebDriver.for $browser
    $driver.get $site
    $wait = Selenium::WebDriver::Wait.new(:timeout => 5)
  end

  # teardown is run after every test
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
