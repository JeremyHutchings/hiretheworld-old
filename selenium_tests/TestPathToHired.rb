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
include PathToHiredFormHelper 
include FormFillHelper 
include P2HButtonHelper

class TestPathToHired < Test::Unit::TestCase

  # setup is run before every test
  def setup
    prime_database
    make_browser
    $wait = Selenium::WebDriver::Wait.new(:timeout => 10) # if elem isn't ready in 10s, it's too slow and something's gone wrong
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

  def test_free_job
    browse_to_new_job

    form_fill_first_page
    first_page_asserts
    click $driver[:id => 'from-job-description']

    # Post a free job
    click $driver[:id => '7']

    form_fill_third_page 'free'
    third_page_asserts
    click $driver[:id => 'post-job']
    $wait.until { $driver[:id => "notification-messages"].displayed? }
    
    assert_true $driver[:id => 'notification-messages'].displayed?

  end
  
  def test_deposit_job
    browse_to_new_job

    form_fill_first_page
    first_page_asserts
    click $driver[:id => 'from-job-description']

    # Post a free job
    click $driver[:id => '8']

    form_fill_third_page 'paid'
    third_page_asserts 'paid'
    click $driver[:id => 'post-job']
    $wait.until { $driver[:id => "notification-messages"].displayed? }
    
    assert_true $driver[:id => 'notification-messages'].displayed?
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
    assert_equal 'Magic/More Magic Job', $driver[:id => 'title'].attribute('value') 
    assert_true $driver[:id => 'consider-contest'].displayed?
    assert_equal 'Lorizzle ipsum dolizzle shizznit amet', $driver[:id => 'description'].attribute('value')
    assert_equal 'ass adipiscing mofo. Nullam sapizzle velizzle, rizzle volutpizzle', $driver[:id => 'deliverables'].attribute('value')
    assert_equal 'Photoshop, Adobe Illustrator', $driver[:id => 'skills'].attribute('value')
  end

  def second_page_asserts
    assert_equal '500', $driver[:id => 'prize_1'].attribute('value') 
    assert_equal '350', $driver[:id => 'prize_2'].attribute('value') 
    assert_equal 'true', $driver[:id => 'nda'][:checked]
    assert_equal 'true', $driver[:id => 'see'][:checked]
    assert_equal 'true', $driver[:id => 'ps'][:checked]
    assert_equal 'true', $driver[:id => 'ptd'][:checked]
  end

  def third_page_asserts type = 'free'
    assert_equal 'han_solo@mailinator.com', $driver[:id => 'email'].attribute('value') 
    assert_equal 'han_solo', $driver[:id => 'user_name'].attribute('value') 
    assert_equal '1234', $driver[:id => 'password'].attribute('value') 
    assert_equal '1234', $driver[:id => 'confirm_password'].attribute('value')
    assert_equal '1', $driver[:id => 'country_code'].attribute('value')
    assert_equal '778', $driver[:id => 'area_code'].attribute('value')
    assert_equal '1234567', $driver[:id => 'number'].attribute('value')

    if type == 'paid'
      assert_equal '4030000010001234', $driver[:id => 'cardNumber'].attribute('value') 
      assert_equal '123', $driver[:id => 'CVDNumber'].attribute('value') 
      assert_equal '123 Fake St.', $driver[:id => 'address1'].attribute('value') 
      assert_equal 'Vancouver', $driver[:id => 'city'].attribute('value') 
      assert_equal 'V1V 2V2', $driver[:id => 'postalCode'].attribute('value') 
    end 
  end

end
