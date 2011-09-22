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

  def browse_to_browse
    $driver.navigate.to $site + "/browse"
    wait_for_page_load
  end

  def browse_to_new_job
    $driver.navigate.to $site + "/freelance/jobs/create"
    wait_for_page_load
  end

  def browse_to_admin_jobs
    $driver.navigate.to $site + "/admin/jobs"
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

    $res = $dbh.query("SELECT * FROM system_log WHERE message_type = 1 AND object_key = 1 AND object_type = 50")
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

  def test_create_a_job register = true
    if register
      browse_to_register 
      
      register_form_fill_hansolo
      wait_for_page_load
    end

    browse_to_new_job
    form_fill_job
    click $driver[:class => 'btn-submit']

    $res = $dbh.query("SELECT * FROM system_log WHERE message_type = 1 AND object_key = 1 AND object_type = 50")
    assert_equal 1, $res.num_rows, 'records expected in system_logs table but was'

    if register
      $wait.until { $driver[:id => "notification-message-container"].displayed? }
      assert_true $driver[:xpath => "//div[@id='notification-message-container']/div/div"].text.include? "looking great" 
    
      form_fill_contact_info
      click $driver[:class => 'btn-submit']

      $wait.until { $driver[:id => "notification-message-container"].displayed? }
      assert_true $driver[:xpath => "//div[@id='notification-message-container']/div/div"].text.include? "personal information" 
    end
    # Set the user as admin, so that we can approve the job
    $dbh.query("UPDATE users SET user_type_id = 3 WHERE id = 1")

    browse_to_admin_jobs

    click $driver[:link_text => '[Approve]']
    $wait.until { $driver[:id => "notification-message-container"].displayed? }
    
    $res = $dbh.query("SELECT * FROM system_log WHERE message_type = 50004 AND object_key = 1 AND object_type = 50")
    assert_equal 1, $res.num_rows, 'records expected in system_logs table but was'

  end

  def test_create_a_filter register = true
    if register
      browse_to_register  
      register_form_fill_hansolo
      wait_for_page_load
    end
    
    browse_to_browse 

    click $driver[:id => 'contest-category-3']
    click $driver[:id => 'job-category-1']
    sleep(1)
    
    click $driver[:link_text => 'Save Search Filter']
    sendKeys $driver[:name => 'filter_name'], 'Awesome Things'
    click $driver[:class => 'save-filter']
    sleep(2)
    assert_true $driver[:link_text => 'Awesome Things'].displayed? 

    $driver.mouse.move_to $driver[:link_text => 'Awesome Things'] 
    sleep(1)

    click $driver[:xpath => "//div[@id='ui-tooltip-0-content']/div/a"]
    sleep(1)

    $res = $dbh.query("SELECT * FROM subscriptions where user_id = 1 and object_type = 100 and message_type = 50004 and object_key = 1")
    assert_equal 1, $res.num_rows, 'records expected in subscriptions table but was'

    click $driver[:xpath => "//div[@id='ui-tooltip-0-content']/div/a"]
    sleep(1)

    $res = $dbh.query("SELECT * FROM subscriptions where user_id = 1 and object_type = 100 and message_type = 50004 and object_key = 1")
    assert_equal 0, $res.num_rows, 'records expected in subscriptions table but was'
    
  end

  def test_email
    test_create_a_contest
    test_create_a_job false 
    test_create_a_filter false
  end

  def wait_for_error
    return $wait.until { e = $driver[:class => 'error']; e if e.displayed? }
  end

  def assert_no_error
    assert_raise(Selenium::WebDriver::Error::NoSuchElementError) {
      $driver[:class => 'error'].displayed?
    }
  end

end
