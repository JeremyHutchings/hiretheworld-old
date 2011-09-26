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

class TestStickySystemMessages < Test::Unit::TestCase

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

  def test_new_user
    click_register
    register_form_fill_hansolo
    assert_true $driver[:class => 'system-message-container'].displayed?
    assert_true $driver[:class => 'system-message-content'].text.include? "email"
  end

  def test_forced_confirm_user
    click_register
    register_form_fill_lando
    click_logout
    $dbh.query("UPDATE users SET confirmed = 1 WHERE user_name = 'lando'")
    click_login
    login_form_fill_lando
    # confirm email is confirm by looking at checkbox
    assert_equal 'done', $driver[:xpath => '//ul[@class="checklist"]/li[2]'].attribute('class')
    # check the lack of global sticky
    assert_raise(Selenium::WebDriver::Error::NoSuchElementError) {
      assert_true $driver[:class => 'system-message-container'].displayed?
    }
  end
end
