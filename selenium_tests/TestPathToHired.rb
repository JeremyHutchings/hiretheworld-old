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
    # if elem isn't ready in 10s, it's too slow and something's gone wrong
    $wait = Selenium::WebDriver::Wait.new(:timeout => 10)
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

  def browse_to_admin_jobs
    $driver.navigate.to $site + "/admin/jobs"
    wait_for_page_load
  end

  def browse_to_jobs
    $driver.navigate.to $site + "/browse/OPEN"
    wait_for_page_load
  end

  def browse_home
    $driver.navigate.to $site + "/home/dashboard"
    wait_for_page_load
  end

  def browse_to_settings
    $driver.navigate.to $site + "/users/contactInformation"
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

  def test_free_job_logged_out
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
    assert_true $driver[:xpath => "//div[@id='notification-messages']/div/div"].text.include? "Congratulations"

    browse_to_settings
    profile_asserts

  end

  def test_deposit_job_logged_out
    browse_to_new_job

    form_fill_first_page 'good hourly'
    first_page_asserts
    click $driver[:id => 'from-job-description']

    # Post a deposit job
    click $driver[:id => '8']

    form_fill_third_page 'paid Canada'
    third_page_asserts 'paid'
    click $driver[:id => 'post-job']
    $wait.until { $driver[:id => "notification-messages"].displayed? }

    assert_true $driver[:id => 'notification-messages'].displayed?
    assert_true $driver[:xpath => "//div[@id='notification-messages']/div/div"].text.include? "Congratulations"

    browse_to_settings
    profile_asserts 'Canada'
  end

  def test_deposit_job_logged_out_autofill
    browse_to_new_job

    form_fill_first_page 'good hourly'
    first_page_asserts
    click $driver[:id => 'from-job-description']

    # Post a deposit job
    click $driver[:id => '8']

    form_fill_third_page 'paid autofill'
    third_page_asserts 'paid'
    click $driver[:id => 'post-job']
    $wait.until { $driver[:id => "notification-messages"].displayed? }

    assert_true $driver[:id => 'notification-messages'].displayed?
    assert_true $driver[:xpath => "//div[@id='notification-messages']/div/div"].text.include? "Congratulations"

    browse_to_settings
    profile_asserts 'Canada'
  end

  def test_deposit_job_logged_out_different_billing
    browse_to_new_job

    form_fill_first_page 'good hourly'
    first_page_asserts
    click $driver[:id => 'from-job-description']

    # Post a deposit job
    click $driver[:id => '8']

    form_fill_third_page 'paid autofill different_billing'
    click $driver[:id => 'post-job']
    $wait.until { $driver[:id => "notification-messages"].displayed? }

    assert_true $driver[:id => 'notification-messages'].displayed?
    assert_true $driver[:xpath => "//div[@id='notification-messages']/div/div"].text.include? "Congratulations"

    browse_to_settings
    profile_asserts 'Canada'
  end

  def test_highlighted_job_logged_out
    browse_to_new_job

    form_fill_first_page 'good per_unit'
    first_page_asserts
    click $driver[:id => 'from-job-description']

    # Post a highlighted job
    click $driver[:id => '9']

    form_fill_third_page 'paid US'
    third_page_asserts 'paid'
    click $driver[:id => 'post-job']
    $wait.until { $driver[:id => "notification-messages"].displayed? }

    assert_true $driver[:id => 'notification-messages'].displayed?
    assert_true $driver[:xpath => "//div[@id='notification-messages']/div/div"].text.include? "Congratulations"

    browse_to_settings
    profile_asserts 'US'

#    browse_to_logout
#    browse_to_register
#    register_form_fill_hansolo

    # Make this guy the admin
#    $dbh.query("UPDATE users SET user_type_id = 3 WHERE user_name = 'hansolo'")

#    browse_to_admin_jobs
 #   click $driver[:link_text => '[Approve]']
#    wait_for_page_load

    browse_to_jobs
    assert_true $driver[:xpath => "//div[@id='results']/div[3]"].attribute('class').include? 'featured highlight'
  end

  def test_highlighted_job_logged_out_autofill
    browse_to_new_job

    form_fill_first_page 'good per_unit'
    first_page_asserts
    click $driver[:id => 'from-job-description']

    # Post a highlighted job
    click $driver[:id => '9']

    form_fill_third_page 'paid autofill'
    third_page_asserts 'paid'
    click $driver[:id => 'post-job']
    $wait.until { $driver[:id => "notification-messages"].displayed? }

    assert_true $driver[:id => 'notification-messages'].displayed?
    assert_true $driver[:xpath => "//div[@id='notification-messages']/div/div"].text.include? "Congratulations"

    browse_to_settings
    profile_asserts 'Canada'

#    browse_to_logout
#    browse_to_register
#    register_form_fill_hansolo

    # Make this guy the admin
#    $dbh.query("UPDATE users SET user_type_id = 3 WHERE user_name = 'hansolo'")

#    browse_to_admin_jobs
#    click $driver[:link_text => '[Approve]']
#    wait_for_page_load

    browse_to_jobs
    assert_true $driver[:xpath => "//div[@id='results']/div[3]"].attribute('class').include? 'featured highlight'
  end

  def test_highlighted_job_logged_out_different_billing
    browse_to_new_job

    form_fill_first_page 'good per_unit'
    first_page_asserts
    click $driver[:id => 'from-job-description']

    # Post a highlighted job
    click $driver[:id => '9']

    form_fill_third_page 'paid autofill different_billing'
    click $driver[:id => 'post-job']
    $wait.until { $driver[:id => "notification-messages"].displayed? }

    assert_true $driver[:id => 'notification-messages'].displayed?
    assert_true $driver[:xpath => "//div[@id='notification-messages']/div/div"].text.include? "Congratulations"

    browse_to_settings
    profile_asserts 'Canada'

#    browse_to_logout
#    browse_to_register
#    register_form_fill_hansolo

    # Make this guy the admin
#    $dbh.query("UPDATE users SET user_type_id = 3 WHERE user_name = 'hansolo'")

#    browse_to_admin_jobs
#    click $driver[:link_text => '[Approve]']
#    wait_for_page_load

    browse_to_jobs
    assert_true $driver[:xpath => "//div[@id='results']/div[3]"].attribute('class').include? 'featured highlight'
  end

  def test_free_logged_in
    browse_to_register
    register_form_fill_lando

    browse_to_new_job

    form_fill_first_page 'hourly'
    first_page_asserts
    click $driver[:id => 'from-job-description']

    # Post a free job
    click $driver[:id => '7']
    wait_for_page_load
    form_fill_third_page 'free', true
    click $driver[:id => 'post-job']
    #wait_for_page_load
    assert_true $driver[:id => 'notification-messages'].displayed?
    assert_true $driver[:xpath => "//div[@id='notification-messages']/div/div"].text.include? "Congratulations"

    browse_to_settings
    profile_asserts
  end

  def test_deposit_logged_in
    browse_to_register
    register_form_fill_lando

    browse_to_new_job

    form_fill_first_page
    first_page_asserts
    click $driver[:id => 'from-job-description']

    # Post a deposit
    click $driver[:id => '8']

    form_fill_third_page 'paid', true
    third_page_asserts 'paid', true
    click $driver[:id => 'post-job']
    $wait.until { $driver[:id => "notification-messages"].displayed? }

    assert_true $driver[:id => 'notification-messages'].displayed?
    assert_true $driver[:xpath => "//div[@id='notification-messages']/div/div"].text.include? "Congratulations"

    browse_to_settings
    profile_asserts
  end

  def test_deposit_logged_in_autofill
    browse_to_register
    register_form_fill_lando

    browse_to_new_job

    form_fill_first_page
    first_page_asserts
    click $driver[:id => 'from-job-description']

    # Post a deposit
    click $driver[:id => '8']

    form_fill_third_page 'paid autofill', true
    third_page_asserts 'paid', true
    click $driver[:id => 'post-job']
    $wait.until { $driver[:id => "notification-messages"].displayed? }

    assert_true $driver[:id => 'notification-messages'].displayed?
    assert_true $driver[:xpath => "//div[@id='notification-messages']/div/div"].text.include? "Congratulations"

    browse_to_settings
    profile_asserts 'Canada'
  end

  def test_deposit_logged_in_different_billing
    browse_to_register
    register_form_fill_lando

    browse_to_new_job

    form_fill_first_page
    first_page_asserts
    click $driver[:id => 'from-job-description']

    # Post a deposit
    click $driver[:id => '8']

    form_fill_third_page 'paid autofill different_billing', true
    click $driver[:id => 'post-job']
    $wait.until { $driver[:id => "notification-messages"].displayed? }

    assert_true $driver[:id => 'notification-messages'].displayed?
    assert_true $driver[:xpath => "//div[@id='notification-messages']/div/div"].text.include? "Congratulations"

    browse_to_settings
    profile_asserts 'Canada'
  end

  def test_highlighted_logged_in
    browse_to_register
    register_form_fill_lando

    browse_to_new_job

    form_fill_first_page 'good per_unit'
    first_page_asserts
    click $driver[:id => 'from-job-description']

    # Post a highlighted job
    click $driver[:id => '9']

    form_fill_third_page 'paid', true
    third_page_asserts 'paid', true
    click $driver[:id => 'post-job']
    $wait.until { $driver[:id => "notification-messages"].displayed? }

    assert_true $driver[:id => 'notification-messages'].displayed?
    assert_true $driver[:xpath => "//div[@id='notification-messages']/div/div"].text.include? "Congratulations"

    browse_to_settings
    profile_asserts

#    browse_to_logout
#    browse_to_register
#    register_form_fill_hansolo

    # Make this guy the admin
#    $dbh.query("UPDATE users SET user_type_id = 3 WHERE user_name = 'hansolo'")

#    browse_to_admin_jobs
#    click $driver[:link_text => '[Approve]']
#    wait_for_page_load

    browse_to_jobs
    assert_true $driver[:xpath => "//div[@id='results']/div[3]"].attribute('class').include? 'featured highlight'
  end

  def test_verified_logged_in_verified_payment_method
    browse_to_register
    register_form_fill_lando

    browse_to_new_job

    form_fill_first_page
    first_page_asserts
    click $driver[:id => 'from-job-description']

    # Post a deposit
    click $driver[:id => '8']

    form_fill_third_page 'paid', true
    third_page_asserts 'paid', true
    click $driver[:id => 'post-job']
    $wait.until { $driver[:id => "notification-messages"].displayed? }

    assert_true $driver[:id => 'notification-messages'].displayed?
    assert_true $driver[:xpath => "//div[@id='notification-messages']/div/div"].text.include? "Congratulations"

    browse_to_settings
    profile_asserts

#    browse_to_logout
#    browse_to_register
#    register_form_fill_hansolo

    # Make this guy the admin
#    $dbh.query("UPDATE users SET user_type_id = 3 WHERE user_name = 'hansolo'")

#    browse_to_admin_jobs
#    click $driver[:link_text => '[Approve]']
#    wait_for_page_load

    browse_to_logout
    browse_to_login

    login_form_fill_lando

    browse_to_new_job

    form_fill_first_page
    first_page_asserts
    click $driver[:id => 'from-job-description']

    # Post a deposit
    click $driver[:id => '8']
    $wait.until { $driver[:id => "notification-messages"].displayed? }

    assert_true $driver[:id => 'notification-messages'].displayed?
    assert_true $driver[:xpath => "//div[@id='notification-messages']/div/div"].text.include? "Congratulations"

  end

  def test_register_mid_way
    browse_to_new_job

    form_fill_first_page
    first_page_asserts
    click $driver[:id => 'from-job-description']

    browse_to_register
    register_form_fill_lando
    assert_true $driver[:xpath => "//div[@id='dashboard']/div[2]/div[3]/div[2]/table/tbody/tr/td[1]/a"].displayed?
  end

  def test_save_for_later
    browse_to_new_job

    form_fill_first_page
    first_page_asserts
    click $driver[:id => 'save-for-later']

    assert_true $driver[:id => 'fallr-wrapper'].displayed?

    browse_to_new_job
    click $driver[:link_text => 'YES, that\'s awesome!']
    first_page_asserts

    click $driver[:id => 'from-job-description']

    # Post a free job
    click $driver[:id => '7']

    click $driver[:id => 'save-for-later']
    assert_true $driver[:id => 'fallr-wrapper'].displayed?

    browse_to_new_job
    click $driver[:link_text => 'YES, that\'s awesome!']
    first_page_asserts

    click $driver[:id => 'from-job-description']

    # Post a free job
    click $driver[:id => '7']

    form_fill_third_page
    click $driver[:id => 'post-job']
    $wait.until { $driver[:id => "notification-messages"].displayed? }

    assert_true $driver[:id => 'notification-messages'].displayed?
    assert_true $driver[:xpath => "//div[@id='notification-messages']/div/div"].text.include? "Congratulations"

    browse_to_settings
    profile_asserts
  end

  def test_cookie
    browse_to_new_job

    form_fill_first_page
    first_page_asserts

    browse_to_new_job
    assert_true $driver[:link_text => 'YES, that\'s awesome!'].displayed?

    click $driver[:link_text => 'YES, that\'s awesome!']
    wait_for_page_load

    first_page_asserts
  end

  def test_cookie_logged_in
    browse_to_register
    register_form_fill_lando

    browse_to_new_job
    form_fill_first_page
    first_page_asserts

    browse_to_new_job
    wait_for_page_load

    assert_true $driver[:link_text => 'YES, that\'s awesome!'].displayed?

    browse_home
    assert_true $driver[:xpath => "//div[@id='dashboard']/div[2]/div[3]/div[2]/table/tbody/tr/td[1]/a"].displayed?
    click $driver[:xpath => "//div[@id='dashboard']/div[2]/div[3]/div[2]/table/tbody/tr/td[1]/a"]
    first_page_asserts
  end

  def test_extended_expiry

  end

  def test_private
    browse_to_new_job

    form_fill_first_page 'private'
    first_page_asserts 'private'
    click $driver[:id => 'from-job-description']

    # Post a free job
    click $driver[:id => '7']

    form_fill_third_page 'free'
    third_page_asserts
    click $driver[:id => 'post-job']
    $wait.until { $driver[:id => "notification-messages"].displayed? }

    assert_true $driver[:id => 'notification-messages'].displayed?
    assert_true $driver[:xpath => "//div[@id='notification-messages']/div/div"].text.include? "Congratulations"

    browse_to_settings
    profile_asserts
  end

  def test_no_search_engine
    browse_to_new_job

    form_fill_first_page 'no_search_engine'
    first_page_asserts 'no_search_engine'
    click $driver[:id => 'from-job-description']

    # Post a free job
    click $driver[:id => '7']

    form_fill_third_page 'free'
    third_page_asserts
    click $driver[:id => 'post-job']
    $wait.until { $driver[:id => "notification-messages"].displayed? }

    assert_true $driver[:id => 'notification-messages'].displayed?
    assert_true $driver[:xpath => "//div[@id='notification-messages']/div/div"].text.include? "Congratulations"

    browse_to_settings
    profile_asserts

    browse_to_logout
    browse_to_register
    register_form_fill_hansolo

    # Make this guy the admin
    $dbh.query("UPDATE users SET user_type_id = 3 WHERE user_name = 'hansolo'")

    browse_to_admin_jobs
    click $driver[:link_text => '[Approve]']
    wait_for_page_load

    browse_to_logout

    browse_to_jobs
    click $driver[:xpath => "//div[@id='results']/div[3]/div[1]/a"]
    wait_for_page_load
    assert_true $driver[:xpath => "//div[@id='notification-messages']/div/div"].text.include? "Please login"
  end

  def test_diff_start_date

  end

  def wait_for_error
    return $wait.until { e = $driver[:class => 'error-message']; e if e.displayed? }
  end

  def first_page_asserts type = 'regular'
    assert_equal 'Magic/More Magic Job', $driver[:id => 'title'].attribute('value')
    assert_true $driver[:id => 'consider-contest'].displayed?
    assert_equal 'Lorizzle ipsum dolizzle shizznit amet', $driver[:id => 'description'].attribute('value')
    assert_equal 'ass adipiscing mofo. Nullam sapizzle velizzle, rizzle volutpizzle', $driver[:id => 'deliverables'].attribute('value')
    
    assert_true multiselect_selected 'skills', 'Photoshop'
    assert_true multiselect_selected 'skills', 'Illustrator'
    assert_true multiselect_selected 'skills', 'skill that doesnt exist'
    assert_false multiselect_selected 'skills', 'I made this up'

    assert_equal '300.00', $driver[:id => 'budget_general'].attribute('value')
    if type.include? 'private'
      assert_equal 'true', $driver[:id => 'private'][:checked]
    end
    if type.include? 'no_search_engine'
      assert_equal 'true', $driver[:id => 'feature[sej]'][:checked]
    end
  end

  def third_page_asserts type = 'free', logged_in = false
    if( !logged_in )
      assert_equal 'han_solo1@mailinator.com', $driver[:id => 'email'].attribute('value')
    end
    if( !logged_in )
      assert_equal 'han_solo1', $driver[:xpath => "//div[contains(@class, 'registration-form')]//input[@name='user_name']"].attribute('value')
    end
    if( !logged_in )
      assert_equal '1234', $driver[:xpath => "//div[contains(@class, 'registration-form')]//input[@name='password']"].attribute('value')
    end
    if( !logged_in )
      assert_equal '1234', $driver[:name => 'confirm_password'].attribute('value')
    end
    assert_equal '778', $driver[:id => 'area_code'].attribute('value')
    assert_equal '1234567', $driver[:id => 'number'].attribute('value')

    if type == 'paid'
      assert_equal '4030000010001234', $driver[:name => 'cardNumber'].attribute('value')
      assert_equal '123', $driver[:name => 'CVDNumber'].attribute('value')
      assert_equal '123 Fake St.', $driver[:name => 'address1'].attribute('value')
      assert_equal 'vancouver', $driver[:name => 'city'].attribute('value').downcase
      assert_equal 'V1V 2V2', $driver[:name => 'postalCode'].attribute('value')
    end
  end

  def profile_asserts type = 'regular'
    assert_equal 'Han', $driver[:name => 'first_name'].attribute('value')
    assert_equal 'Solo', $driver[:name => 'last_name'].attribute('value')
    assert_equal '778', $driver[:name => 'area_code'].attribute('value')
    assert_equal '1234567', $driver[:name => 'number'].attribute('value')
    if type.include? 'regular'
      assert_equal '1441', $driver[:name => 'country_code'].attribute('value')
      assert_equal 'Bermudian State', $driver[:name => 'state'].attribute('value')
      $driver[:name => 'country_id'].find_elements( :tag_name => 'option' ).find do |option|
        if option.attribute('checked') == 'true'
          assert_equal 'Bermuda', option.text
        end
      end
    elsif type.include? 'Canada'
      assert_equal '1', $driver[:name => 'country_code'].attribute('value')
      $driver[:name => 'country_id'].find_elements( :tag_name => 'option' ).find do |option|
        if option.attribute('checked') == 'true'
          assert_equal 'Canada', option.text
        end
      end
      $driver[:name => 'state'].find_elements( :tag_name => 'option' ).find do |option|
        if option.attribute('checked') == 'true'
          assert_equal 'British Columbia', option.text
        end
      end
    elsif type.include? 'US'
      assert_equal '1', $driver[:name => 'country_code'].attribute('value')
      $driver[:name => 'country_id'].find_elements( :tag_name => 'option' ).find do |option|
        if option.attribute('checked') == 'true'
          assert_equal 'United States', option.text
        end
      end
      $driver[:name => 'state'].find_elements( :tag_name => 'option' ).find do |option|
        if option.attribute('checked') == 'true'
          assert_equal 'California', option.text
        end
      end
    end
  end

end
