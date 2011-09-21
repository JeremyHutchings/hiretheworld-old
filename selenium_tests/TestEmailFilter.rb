require "rubygems"
gem "test-unit"
require "test/unit"
require "selenium-webdriver"
require "mysql"
# include yaml and erb to parse the database configuration file.  We have to go into the db to assert things there
require "yaml"
require "erb"
# require all the helper files, but...
Dir[File.dirname(__FILE__) + '/helpers/*Helper.rb'].each {|file| require file }
# ... include only the ones you will use.  Helper helper y'alls
include SetupTeardownHelper
include MainButtonHelper
#include EmailFormHelper 
include PathToPaymentFormHelper 
include JobFormHelper 
include FormFillHelper 
include DTP2PButtonHelper

class TestDTPathToPayment < Test::Unit::TestCase

  # setup is run before every test
  def setup
    `ruby #{File.dirname(__FILE__)}/helpers/DBCleanLocal.rb`

    db = YAML.load(ERB.new(File.read(File.dirname(__FILE__) + "/config/database.yml")).result)
    db_host     = db['local']['host']
    db_username = db['local']['username']
    db_password = db['local']['password']
    db_database = db['local']['database']
    $dbh = Mysql.real_connect(db_host, db_username, db_password, db_database) if $dbh.nil?

    make_browser
    $wait = Selenium::WebDriver::Wait.new(:timeout => 10) # if elem isn't ready in 10s, it's too slow and something's gone wrong
  end

  def browse_to_new_project
    $driver.navigate.to $site + "/designtourney/projects/new"
    wait_for_page_load
  end

  def browse_to_new_job
    $driver.navigate.to $site + "/freelance/jobs/create"
    wait_for_page_load
  end

  def browse_to_register
    $driver.navigate.to $site + "/users/register"
    wait_for_page_load
  end

  def browse_to_login
    $driver.navigate.to $site + "/users/login"
    wait_for_page_load
  end

  def browse_to_logout
    $driver.navigate.to $site + "/users/logout"
    wait_for_page_load
  end

  # teardown is run after every test
  def teardown
    time = Time.new
    $driver.save_screenshot(File.dirname(__FILE__) + '/screenshots/' + @method_name + '_' + time.strftime('%Y%m%d_%H%M%S') + '.png');

    $driver.quit
    $dbh.close if $dbh
    $dbh = nil
  end

  def test_create_a_contest
    browse_to_new_project

    click_logo_design
    form_fill_first_page 

    click $driver[:id => 'from-create-brief']
    $wait.until { $driver[:id => 'standard'].displayed? }

    $res = $dbh.query("SELECT * FROM system_log WHERE message_type = 1 AND object_key = 1 AND object_type = 2")
    assert_equal 1, $res.num_rows, 'records expected in system_logs table but was'

    click $driver[:id => 'from-contest-details']
    $wait.until { $driver[:name => 'cardOwner'].displayed? }

    form_fill_third_page
    click $driver[:id => 'from-start-contest']

    $wait.until { $driver[:id => "notification-message-container"].displayed? }
    assert_true $driver[:xpath => "//div[@id='notification-message-container']/div/div"].text.include? "Congratulations" 

    $res = $dbh.query("SELECT * FROM system_log WHERE message_type = 50004 AND object_key = 1 AND object_type = 50")
    assert_equal 1, $res.num_rows, 'records expected in system_logs table but was'

  end

  def test_create_a_job
    browse_to_register 
    
    browse_to_register
    register_form_fill_hansolo
    wait_for_page_load

    browse_to_new_job
    form_fill_job
    click $driver[:class => 'btn-submit']

    $res = $dbh.query("SELECT * FROM system_log WHERE message_type = 1 AND object_key = 1 AND object_type = 3")
    assert_equal 1, $res.num_rows, 'records expected in system_logs table but was'

    $wait.until { $driver[:id => "notification-message-container"].displayed? }
    assert_true $driver[:xpath => "//div[@id='notification-message-container']/div/div"].text.include? "looking great" 

    form_fill_contact_info
    click $driver[:class => 'btn-submit']

    $wait.until { $driver[:id => "notification-message-container"].displayed? }
    assert_true $driver[:xpath => "//div[@id='notification-message-container']/div/div"].text.include? "personal information" 

  end

  def wait_for_error
    return $wait.until { e = $driver[:class => 'error']; e if e.displayed? }
  end

  def assert_no_error
    assert_raise(Selenium::WebDriver::Error::NoSuchElementError) {
      $driver[:class => 'error'].displayed?
    }
  end

  def first_page_asserts
    assert_equal 'Magic/More Magic', $driver[:name => 'organization_name'].attribute('value')
    assert_equal 'As mentioned above, we make magic and more magic.', $driver[:name => 'question_38'].attribute('value')
    assert_equal 'People who like magic and more magic, as opposed to less magic.', $driver[:name => 'question_39'].attribute('value')
    assert_equal 'Im putting shit into question 41', $driver[:name => 'question_41'].attribute('value')
    assert_true $driver[:id => 'style_id_4'].displayed?
  end

  def second_page_asserts
    $wait.until { $driver[:id => 'standard'].displayed? }
    assert_equal '500', $driver[:id => 'prize_1'].attribute('value') 
    assert_equal '350', $driver[:id => 'prize_2'].attribute('value') 
    assert_equal 'true', $driver[:id => 'standard'][:checked]
    assert_equal 'true', $driver[:id => 'nda'][:checked]
    assert_equal 'true', $driver[:id => 'see'][:checked]
    assert_equal 'true', $driver[:id => 'ps'][:checked]
    assert_equal 'true', $driver[:id => 'ptd'][:checked]
  end

  def third_page_asserts
    
  end

end
