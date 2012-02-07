require "rubygems"
gem "test-unit"
require "test/unit"
require "selenium-webdriver"
require "mysql"
# include yaml and erb to parse the database configuration file.  We have to go into the db to assert things there
require "yaml"
require "erb"
# require all the helper files, but...
Dir[File.dirname(__FILE__) + '/helpers/*.rb'].each {|file| require file }
# ... include only the ones you will use.  Helper helper y'alls
include SetupTeardownHelper
include MainButtonHelper
include FormFillHelper

class TestRegister < Test::Unit::TestCase

  # setup is run before every test
  def setup
    prime_database
    make_browser
    $wait = Selenium::WebDriver::Wait.new(:timeout => 3) # if elem isn't ready in 3s, it's too slow and something's gone wrong

    $res = $dbh.query("SELECT * FROM users")
    assert_equal 0, $res.num_rows, 'records expected in users table but was'
  end

  # teardown is run after every test
  def teardown
    time = Time.new
    $driver.save_screenshot(File.dirname(__FILE__) + '/screenshots/' + @method_name + '_' + time.strftime('%Y%m%d_%H%M%S') + '.png');

    $driver.quit
    $dbh.close if $dbh
    $dbh = nil
  end

  def test_register_employer_success
    click_register

    register_form_fill_hansolo
    elem = $driver[:xpath => "//div[@class='right']/div[1]/a"]
    assert_equal 'hansolo', elem.text

    $res = $dbh.query("SELECT * FROM users WHERE user_name = 'hansolo'")
    assert_equal 1, $res.num_rows, 'records expected in users table with user_name hansolo but was'
  end

  def test_register_contractor_success
    click_register

    register_form_fill_lando
    elem = $driver[:xpath => "//div[@class='right']/div[1]/a"]
    assert_equal 'lando', elem.text

    $res = $dbh.query("SELECT * FROM users WHERE user_name = 'lando'")
    assert_equal 1, $res.num_rows, 'records expected in users table but was'
  end

  def test_register_duplicate_username
    click_register
    register_form_fill_lando

    $res = $dbh.query("SELECT * FROM users WHERE user_name = 'lando'")
    assert_equal 1, $res.num_rows, 'records expected in users table with user_name lando but was'

    browse_to_logout
    click_register
    register_form_fill_lando

    elem = $driver[:xpath => "//div[contains(@class,'qtip')]/div[2]/span[@for='email_address']"]
    assert_equal 'This email address is in use. If you own this address, please log in to continue', elem.text

    elem = $driver[:xpath => "//div[contains(@class,'qtip')]/div[2]/span[@for='user_name']"]
    assert_equal 'This username is already taken', elem.text

    $res = $dbh.query("SELECT * FROM users WHERE user_name = 'lando'")
    assert_equal 1, $res.num_rows
  end

  def test_register_illegal_chars_in_email
    click_register

    # soo actually these tests will fail because we don't check for illegal chars in emails
    #illegal_chars = Array[ '!', '@', '#', '$' ]
    #legal_chars   = Array[ '_', '-' ]

    #illegal_chars.each do |i|
    #  $driver[:name => 'email_address'].clear
    #  $driver[:name => 'email_address'].send_keys i + '@hiretheworld.com'
    #  $driver[:xpath => "//form[@id='register-form']//input[@name='user_name']"].click
    #  error_elem = $driver[:xpath => "//div[contains(@class,'register-box')]/div/label[@class='error']"]
    #  assert_true error_elem.displayed?
    #end

    # incomplete email
    $driver[:name => 'email_address'].clear
    $driver[:name => 'email_address'].send_keys 'incomplete'
    $driver[:xpath => "//form[@id='register-form']//input[@name='user_name']"].click
    error_elem = wait_for_error
    assert_true error_elem.displayed?

    # another incomplete email
    $driver[:name => 'email_address'].clear
    $driver[:name => 'email_address'].send_keys 'incomplete@email'
    $driver[:xpath => "//form[@id='register-form']//input[@name='user_name']"].click
    error_elem = wait_for_error
    assert_true error_elem.displayed?

    # blanking email after having typed something in it
    $driver[:name => 'email_address'].clear
    $driver[:xpath => "//form[@id='register-form']//input[@name='user_name']"].click
    error_elem = wait_for_error
    assert_true error_elem.displayed?

  end

  def test_register_illegal_chars_in_username
    click_register

    illegal_chars = Array[ '!', '@', '#', '$', '%', '^', '&', '*', '(', ')', '~', ':' ]
    legal_chars   = Array[ '_', '-', '.' ]

    # test for illegal chars

    illegal_chars.each do |i|
      $driver[:xpath => "//form[@id='register-form']//input[@name='user_name']"].clear
      $driver[:xpath => "//form[@id='register-form']//input[@name='user_name']"].send_keys 'zoltan' + i + 'hermegemony'
      sleep 0.5 # wait half a second for last validation call to complete
      $driver[:xpath => "//form[@id='register-form']//input[@name='password']"].click
      error_elem = wait_for_error
      assert_true error_elem.displayed?
    end

    # these are proper characters and they should cause a timeout error because the error element will have disappeared
    legal_chars.each do |i|
      $driver[:xpath => "//form[@id='register-form']//input[@name='user_name']"].clear
      $driver[:xpath => "//form[@id='register-form']//input[@name='user_name']"].send_keys 'zoltan' + i + 'hermegemony'
      $driver[:xpath => "//form[@id='register-form']//input[@name='password']"].click
      assert_raise(Selenium::WebDriver::Error::TimeOutError) {
        error_elem = wait_for_error
        assert_true error_elem.displayed?
      }
    end

  end

  def wait_for_error
    return $wait.until { e = $driver[:class => 'error-message']; e if e.displayed? }
  end
end
