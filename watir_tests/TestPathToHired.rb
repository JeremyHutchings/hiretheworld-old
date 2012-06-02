require "rubygems"
gem "test-unit"
require "test/unit"
require "mysql"
# include yaml and erb to parse the database configuration file.  We have to go into the db to assert things there
require "yaml"
require "erb"

# check arguments for browser or headless specification
ARGV.each { |arg|
    if arg.downcase.include? 'chrome'
        $browser = 'chrome'
    elsif arg.downcase.include? 'firefox'
        $browser = 'firefox'
    elsif arg.downcase.include? 'ff'
        $browser = 'firefox'
    elsif arg.downcase.include? 'ie'
        $browser = 'ie'
    elsif arg.downcase.include? 'headless'
        $headless = true 
    end}

# require all the helper files, but...
Dir[File.dirname(__FILE__) + '/helpers/*Helper.rb'].each {|file| require file }
# ... include only the ones you will use.  Helper helper y'alls
include SetupTeardownHelper
include MainButtonHelper
include FormFillHelper
include PathToHiredFormHelper
include P2HButtonHelper

if windows?
  require "watir"
else
  require "watir-webdriver"
end

class TestPathToHired < Test::Unit::TestCase

  # setup is run before every test
  def setup
    prime_database
    make_browser
    # if elem isn't ready in 10s, it's too slow and something's gone wrong
    #$wait = Selenium::WebDriver::Wait.new(:timeout, 10)
  end

  def browse_to_new_job
    load_link($timeout_length){ $b.goto $site + "/freelance/jobs/create" }
  end

  def browse_to_register
    load_link($timeout_length){ $b.goto $site + "/users/register" }
  end

  def browse_to_login
    load_link($timeout_length){ $b.goto $site + "/users/login" }
  end

  def browse_to_logout
    load_link($timeout_length){ $b.goto $site + "/users/logout" }
  end

  def browse_to_admin_jobs
    load_link($timeout_length){ $b.goto $site + "/admin/jobs" }
  end

  def browse_to_jobs
    load_link($timeout_length){ $b.goto $site + "/browse/OPEN" }
  end

  def browse_home
    load_link($timeout_length){ $b.goto $site + "/home/dashboard" }
  end

  def browse_to_settings
    load_link($timeout_length){ $b.goto $site + "/users/contactInformation" }
  end

  # teardown is run after every test
  def teardown
    time = Time.new
    $b.driver.save_screenshot(File.dirname(__FILE__) + '/screenshots/' + @method_name + '_' + time.strftime('%Y%m%d_%H%M%S') + '.png');

    #$b.close
    if $headless
        $headless.destroy
    end
    $dbh.close if $dbh
    $dbh = nil
  end

  def test_free_job_logged_out
    browse_to_new_job

    p2hform_fill_first_page
    p2hfirst_page_asserts
    $b.link(:id, 'from-job-description').click
    $b.link(:id, '7').wait_until_present
    # Post a free job
    $b.link(:id, '7').click
    wait_for_ajax

    p2hform_fill_third_page 'free'
    p2hthird_page_asserts
    $b.link(:id, 'post-job').click
    wait_for_ajax

    assert $b.text.include? 'Congratulations'

    browse_to_settings
    p2hprofile_asserts

  end

  def test_deposit_job_logged_out
    browse_to_new_job

    p2hform_fill_first_page 'good hourly'
    p2hfirst_page_asserts
    $b.link(:id, 'from-job-description').click
    $b.link(:id, '8').wait_until_present
    # Post a deposit job
    $b.link(:id, '8').click
    wait_for_ajax

    p2hform_fill_third_page 'paid Canada'
    p2hthird_page_asserts 'paid'
    $b.link(:id, 'post-job').click
    wait_for_ajax

    assert $b.text.include? 'Congratulations'

    browse_to_settings
    p2hprofile_asserts 'Canada'
  end

  def test_deposit_job_logged_out_autofill
    browse_to_new_job

    p2hform_fill_first_page 'good hourly'
    p2hfirst_page_asserts
    $b.link(:id, 'from-job-description').click
    $b.link(:id, '8').wait_until_present
    # Post a deposit job
    $b.link(:id, '8').click
    wait_for_ajax

    p2hform_fill_third_page 'paid autofill'
    p2hthird_page_asserts 'paid'
    $b.link(:id, 'post-job').click
    wait_for_ajax

    assert $b.text.include? 'Congratulations'

    browse_to_settings
    p2hprofile_asserts 'Canada'
  end

  def test_deposit_job_logged_out_different_billing
    browse_to_new_job

    p2hform_fill_first_page 'good hourly'
    p2hfirst_page_asserts
    $b.link(:id, 'from-job-description').click
    $b.link(:id, '8').wait_until_present
    # Post a deposit job
    $b.link(:id, '8').click
    wait_for_ajax

    p2hform_fill_third_page 'paid autofill different_billing'
    $b.link(:id, 'post-job').click
    wait_for_ajax

    assert $b.text.include? 'Congratulations'

    browse_to_settings
    p2hprofile_asserts 'Canada'
  end

  def test_highlighted_job_logged_out
    browse_to_new_job

    p2hform_fill_first_page 'good per_unit'
    p2hfirst_page_asserts
    $b.link(:id, 'from-job-description').click
    $b.link(:id, '9').wait_until_present
    # Post a highlighted job
    $b.link(:id, '9').click
    wait_for_ajax

    p2hform_fill_third_page 'paid US'
    p2hthird_page_asserts 'paid'
    $b.link(:id, 'post-job').click
    wait_for_ajax

    assert $b.text.include? 'Congratulations'

    browse_to_settings
    p2hprofile_asserts 'US'

#    browse_to_logout
#    browse_to_register
#    register_form_fill_hansolo

    # Make this guy the admin
#    $dbh.query("UPDATE users SET user_type_id = 3 WHERE user_name = 'hansolo'")

#    browse_to_admin_jobs
 #   click $driver[:link_text, '[Approve]']
#    wait_for_ajax

    browse_to_jobs
    assert_true $b.div(:xpath, "//div[@id='results']/div[3]").class_name.include? 'featured highlight'
  end

  def test_highlighted_job_logged_out_autofill
    browse_to_new_job

    p2hform_fill_first_page 'good per_unit'
    p2hfirst_page_asserts
    $b.link(:id, 'from-job-description').click
    $b.link(:id, '9').wait_until_present
    # Post a highlighted job
    $b.link(:id, '9').click
    wait_for_ajax

    p2hform_fill_third_page 'paid autofill'
    p2hthird_page_asserts 'paid'
    $b.link(:id, 'post-job').click
    wait_for_ajax

    assert $b.text.include? 'Congratulations'

    browse_to_settings
    p2hprofile_asserts 'Canada'

#    browse_to_logout
#    browse_to_register
#    register_form_fill_hansolo

    # Make this guy the admin
#    $dbh.query("UPDATE users SET user_type_id = 3 WHERE user_name = 'hansolo'")

#    browse_to_admin_jobs
#    click $driver[:link_text, '[Approve]']
#    wait_for_ajax

    browse_to_jobs
    assert_true $b.div(:xpath, "//div[@id='results']/div[3]").class_name.include? 'featured highlight'
  end

  def test_highlighted_job_logged_out_different_billing
    browse_to_new_job

    p2hform_fill_first_page 'good per_unit'
    p2hfirst_page_asserts
    $b.link(:id, 'from-job-description').click
    $b.link(:id, '9').wait_until_present
    # Post a highlighted job
    $b.link(:id, '9').click
    wait_for_ajax

    p2hform_fill_third_page 'paid autofill different_billing'
    $b.link(:id, 'post-job').click
    wait_for_ajax

    assert $b.text.include? 'Congratulations'

    browse_to_settings
    p2hprofile_asserts 'Canada'

#    browse_to_logout
#    browse_to_register
#    register_form_fill_hansolo

    # Make this guy the admin
#    $dbh.query("UPDATE users SET user_type_id = 3 WHERE user_name = 'hansolo'")

#    browse_to_admin_jobs
#    click $driver[:link_text, '[Approve]']
#    wait_for_ajax

    browse_to_jobs
    assert_true $b.div(:xpath, "//div[@id='results']/div[3]").class_name.include? 'featured highlight'
  end

  def test_free_logged_in
    browse_to_register
    register_form_fill_lando

    browse_to_new_job

    p2hform_fill_first_page 'hourly'
    p2hfirst_page_asserts
    $b.link(:id, 'from-job-description').click
    $b.link(:id, '7').wait_until_present
    # Post a free job
    $b.link(:id, '7').click
    wait_for_ajax
    p2hform_fill_third_page 'free', true
    $b.link(:id, 'post-job').click
    wait_for_ajax

    assert $b.text.include? 'Congratulations'

    browse_to_settings
    p2hprofile_asserts
  end

  def test_deposit_logged_in
    browse_to_register
    register_form_fill_lando

    browse_to_new_job

    p2hform_fill_first_page
    p2hfirst_page_asserts
    $b.link(:id, 'from-job-description').click
    $b.link(:id, '8').wait_until_present
    # Post a deposit job
    $b.link(:id, '8').click
    wait_for_ajax

    p2hform_fill_third_page 'paid', true
    p2hthird_page_asserts 'paid', true
    $b.link(:id, 'post-job').click
    wait_for_ajax

    assert $b.text.include? 'Congratulations'

    browse_to_settings
    p2hprofile_asserts
  end

  def test_deposit_logged_in_autofill
    browse_to_register
    register_form_fill_lando

    browse_to_new_job

    p2hform_fill_first_page
    p2hfirst_page_asserts
    $b.link(:id, 'from-job-description').click

    $b.link(:id, '8').wait_until_present
    # Post a deposit job
    $b.link(:id, '8').click
    wait_for_ajax

    p2hform_fill_third_page 'paid autofill', true
    p2hthird_page_asserts 'paid', true
    $b.link(:id, 'post-job').click
    wait_for_ajax

    assert $b.text.include? 'Congratulations'

    browse_to_settings
    p2hprofile_asserts 'Canada'
  end

  def test_deposit_logged_in_different_billing
    browse_to_register
    register_form_fill_lando

    browse_to_new_job

    p2hform_fill_first_page
    p2hfirst_page_asserts
    $b.link(:id, 'from-job-description').click

    $b.link(:id, '8').wait_until_present
    # Post a deposit job
    $b.link(:id, '8').click
    wait_for_ajax

    p2hform_fill_third_page 'paid autofill different_billing', true
    $b.link(:id, 'post-job').click
    wait_for_ajax

    assert $b.text.include? 'Congratulations'

    browse_to_settings
    p2hprofile_asserts 'Canada'
  end

  def test_highlighted_logged_in
    browse_to_register
    register_form_fill_lando

    browse_to_new_job

    p2hform_fill_first_page 'good per_unit'
    p2hfirst_page_asserts
    $b.link(:id, 'from-job-description').click

    $b.link(:id, '9').wait_until_present
    # Post a highlighted job
    $b.link(:id, '9').click
    wait_for_ajax

    p2hform_fill_third_page 'paid', true
    p2hthird_page_asserts 'paid', true
    $b.link(:id, 'post-job').click
    wait_for_ajax

    assert $b.text.include? 'Congratulations'

    browse_to_settings
    p2hprofile_asserts

#    browse_to_logout
#    browse_to_register
#    register_form_fill_hansolo

    # Make this guy the admin
#    $dbh.query("UPDATE users SET user_type_id = 3 WHERE user_name = 'hansolo'")

#    browse_to_admin_jobs
#    click $driver[:link_text, '[Approve]']
#    wait_for_ajax

    browse_to_jobs
    assert_true $b.div(:xpath, "//div[@id='results']/div[3]").class_name.include? 'featured highlight'
  end

  def test_verified_logged_in_verified_payment_method
    browse_to_register
    register_form_fill_lando

    browse_to_new_job

    p2hform_fill_first_page
    p2hfirst_page_asserts
    $b.link(:id, 'from-job-description').click

    $b.link(:id, '8').wait_until_present
    # Post a deposit job
    $b.link(:id, '8').click
    wait_for_ajax

    p2hform_fill_third_page 'paid', true
    p2hthird_page_asserts 'paid', true
    $b.link(:id, 'post-job').click
    wait_for_ajax

    assert $b.text.include? 'Congratulations'

    browse_to_settings
    p2hprofile_asserts

#    browse_to_logout
#    browse_to_register
#    register_form_fill_hansolo

    # Make this guy the admin
#    $dbh.query("UPDATE users SET user_type_id = 3 WHERE user_name = 'hansolo'")

#    browse_to_admin_jobs
#    click $driver[:link_text, '[Approve]']
#    wait_for_ajax

    browse_to_logout
    browse_to_login

    login_form_fill_lando

    browse_to_new_job

    p2hform_fill_first_page
    p2hfirst_page_asserts
    $b.link(:id, 'from-job-description').click

    $b.link(:id, '8').wait_until_present
    # Post a deposit job
    $b.link(:id, '8').click
    wait_for_ajax

    assert $b.text.include? 'Congratulations'

  end

  def test_register_mid_way
    browse_to_new_job

    p2hform_fill_first_page
    p2hfirst_page_asserts
    $b.link(:id, 'from-job-description').click
    wait_for_ajax

    browse_to_register
    register_form_fill_lando
    assert_true $b.link(:xpath, "//div[@id='dashboard']/div[2]/div[3]/div[2]/table/tbody/tr/td[1]/a").visible?
  end

  def test_save_for_later
    browse_to_new_job

    p2hform_fill_first_page
    p2hfirst_page_asserts
    $b.link(:id, 'save-for-later').click
    wait_for_ajax

    $b.div(:id, 'fallr').wait_until_present
    assert_true $b.div(:id, 'fallr').visible?

    browse_to_new_job

    $b.div(:id, 'fallr').wait_until_present
    assert_true $b.div(:id, 'fallr').visible?
    $b.wait_until{ $b.execute_script('return $(\'#fallr-wrapper\').is(\':animated\')') == false }
    sleep 0.5
    $b.link(:id, 'fallr-button-yes').click
    $b.div(:id, 'fallr-overlay').wait_while_present

    p2hfirst_page_asserts

    $b.link(:id, 'from-job-description').click
    $b.link(:id, '7').wait_until_present

    # Post a free job
    $b.link(:id, '7').click
    wait_for_ajax

    $b.link(:id, 'save-for-later').click
    wait_for_ajax

    $b.div(:id, 'fallr').wait_until_present
    assert_true $b.div(:id, 'fallr').visible?

    browse_to_new_job

    $b.div(:id, 'fallr').wait_until_present
    assert_true $b.div(:id, 'fallr').visible?
    $b.wait_until{ $b.execute_script('return $(\'#fallr-wrapper\').is(\':animated\')') == false }
    sleep 0.5
    $b.link(:id, 'fallr-button-yes').click
    $b.div(:id, 'fallr-overlay').wait_while_present

    p2hfirst_page_asserts

    $b.link(:id, 'from-job-description').click
    $b.link(:id, '7').wait_until_present

    # Post a free job
    $b.link(:id, '7').click
    wait_for_ajax

    p2hform_fill_third_page
    $b.link(:id, 'post-job').click
    wait_for_ajax

    assert $b.text.include? 'Congratulations'

    browse_to_settings
    p2hprofile_asserts
  end

  def test_cookie
    browse_to_new_job

    p2hform_fill_first_page
    p2hfirst_page_asserts

    browse_to_new_job
    
    $b.div(:id, 'fallr').wait_until_present
    assert_true $b.div(:id, 'fallr').visible?
    $b.wait_until{ $b.execute_script('return $(\'#fallr-wrapper\').is(\':animated\')') == false }
    sleep 0.5
    $b.link(:id, 'fallr-button-yes').click
    $b.div(:id, 'fallr-overlay').wait_while_present

    p2hfirst_page_asserts
  end

  def test_cookie_logged_in
    browse_to_register
    register_form_fill_lando

    browse_to_new_job
    p2hform_fill_first_page
    p2hfirst_page_asserts

    browse_to_new_job

    $b.div(:id, 'fallr').wait_until_present
    assert_true $b.div(:id, 'fallr').visible?

    browse_home
    assert_true $b.link(:xpath, "//div[@id='dashboard']/div[2]/div[3]/div[2]/table/tbody/tr/td[1]/a").visible?
    $b.link(:xpath, "//div[@id='dashboard']/div[2]/div[3]/div[2]/table/tbody/tr/td[1]/a").click
    p2hfirst_page_asserts
  end

  def test_private
    browse_to_new_job

    p2hform_fill_first_page 'private'
    p2hfirst_page_asserts 'private'
    $b.link(:id, 'from-job-description').click
    $b.link(:id, '7').wait_until_present

    # Post a free job
    $b.link(:id, '7').click
    wait_for_ajax

    p2hform_fill_third_page 'free'
    p2hthird_page_asserts
    $b.link(:id, 'post-job').click
    wait_for_ajax

    assert $b.text.include? 'Congratulations'

    browse_to_settings
    p2hprofile_asserts
  end

  def test_no_search_engine
    browse_to_new_job

    p2hform_fill_first_page 'no_search_engine'
    p2hfirst_page_asserts 'no_search_engine'
    $b.link(:id, 'from-job-description').click
    $b.link(:id, '7').wait_until_present

    # Post a free job
    $b.link(:id, '7').click
    wait_for_ajax

    p2hform_fill_third_page 'free'
    p2hthird_page_asserts
    $b.link(:id, 'post-job').click
    wait_for_ajax

    assert $b.text.include? 'Congratulations'

    browse_to_settings
    p2hprofile_asserts

    browse_to_logout
    browse_to_register
    register_form_fill_hansolo

    # Make this guy the admin
    $dbh.query("UPDATE users SET user_type_id = 3 WHERE user_name = 'hansolo'")

    browse_to_admin_jobs
    $b.link(:text, '[Approve]').click
    wait_for_ajax

    browse_to_logout

    browse_to_jobs
    $b.link(:xpath, "//div[@id='results']/div[3]/div[1]/a").click
    $b.div(:id, "notification-messages").wait_until_present
    assert $b.text.include? "login"
  end

  def p2hfirst_page_asserts type = 'regular'
    assert_equal 'Magic/More Magic Job', $b.text_field(:id, 'title').value
    assert_true $b.div(:id, 'consider-contest').visible?
    assert_equal 'Lorizzle ipsum dolizzle shizznit amet', $b.text_field(:id, 'description').value
    assert_equal 'ass adipiscing mofo. Nullam sapizzle velizzle, rizzle volutpizzle', $b.text_field(:id, 'deliverables').value
    
    assert_true multiselect_selected 'skills', 'Photoshop'
    assert_true multiselect_selected 'skills', 'Illustrator'
    assert_true multiselect_selected 'skills', 'skill that doesnt exist'
    assert_false multiselect_selected 'skills', 'I made this up'

    assert_equal '300.00', $b.text_field(:id, 'budget_general').value
    if type.include? 'private'
      assert_true $b.radio(:id, 'private').set?
    end
    if type.include? 'no_search_engine'
      assert_true $b.checkbox(:id, 'feature[sej]').checked?
    end
  end

  def p2hthird_page_asserts type = 'free', logged_in = false
    if( !logged_in )
      assert_equal 'han_solo1@mailinator.com', $b.text_field(:id, 'email').value
    end
    if( !logged_in )
      assert_equal 'han_solo1', $b.text_field(:xpath, "//div[contains(@class, 'registration-form')]//input[@name='user_name']").value
    end
    if( !logged_in )
      assert_equal '1234', $b.text_field(:xpath, "//div[contains(@class, 'registration-form')]//input[@name='password']").value
    end
    if( !logged_in )
      assert_equal '1234', $b.text_field(:name, 'confirm_password').value
    end
    assert_equal '778', $b.text_field(:id, 'area_code').value
    assert_equal '1234567', $b.text_field(:id, 'number').value

    if type == 'paid'
      assert_equal '123', $b.text_field(:name, 'CVDNumber').value
      assert_equal '123 Fake St.', $b.text_field(:name, 'address1').value
      assert_equal 'vancouver', $b.text_field(:name, 'city').value.downcase
      assert_equal 'V1V 2V2', $b.text_field(:name, 'postalCode').value
    end
  end

  def p2hprofile_asserts type = 'regular'
    assert_equal 'Han', $b.text_field(:name, 'first_name').value
    assert_equal 'Solo', $b.text_field(:name, 'last_name').value
    assert_equal '778', $b.text_field(:name, 'area_code').value
    assert_equal '1234567', $b.text_field(:name, 'number').value
    if type.include? 'regular'
      assert_equal '98', $b.text_field(:name,'country_code').value
      assert_equal 'Bermudian State', $b.text_field(:name,'state').value
      assert_equal 'Iran', $b.select_list(:name,'country_id').selected_options[0].text
    elsif type.include? 'Canada'
      assert_equal '1', $b.text_field(:name,'country_code').value
      assert_equal 'Canada', $b.select_list(:name,'country_id').selected_options[0].text
      assert_equal 'British Columbia', $b.select_list(:name,'state').selected_options[0].text
    elsif type.include? 'US'
      assert_equal '1', $b.text_field(:name,'country_code').value
      assert_equal 'United States', $b.select_list(:name,'country_id').selected_options[0].text
      assert_equal 'California', $b.select_list(:name,'state').selected_options[0].text
    end
  end

end
