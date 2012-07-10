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
    elsif arg.downcase.include? 'internetexplorer'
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
include HireMeFormHelper

if windows?
  require "watir"
else
  require "watir-webdriver"
end

class TestHireMe < Test::Unit::TestCase

  # setup is run before every test
  def setup
    prime_database
    make_browser
    # if elem isn't ready in 10s, it's too slow and something's gone wrong
    #$wait = Selenium::WebDriver::Wait.new(:timeout, 10)
  end

  # teardown is run after every test
  def teardown
    time = Time.new
    $b.driver.save_screenshot(File.dirname(__FILE__) + '/screenshots/' + @method_name + '_' + time.strftime('%Y%m%d_%H%M%S') + '.png');

    $b.close
    if $headless
        $headless.destroy
    end
    $dbh.close if $dbh
    $dbh = nil
  end

  def browse_to_register
    load_link($timeout_length){ $b.goto $site + "/users/register" }
  end

  def browse_to_profile
    load_link($timeout_length){ $b.goto $site + "/profile" }
  end

  def browse_to_people
    load_link($timeout_length){ $b.goto $site + "/browse/people" }
  end

  def browse_to_admin_jobs
    load_link($timeout_length){ $b.goto $site + "/admin/jobs" }
  end

  def browse_to_settings
    load_link($timeout_length){ $b.goto $site + "/users/contactInformation" }
  end

  def browse_to_payment
    load_link($timeout_length){ $b.goto $site + "/financials/payments" }
  end

  def browse_to_new_job
    load_link($timeout_length){ $b.goto $site + "/freelance/jobs/create" }
  end

  def browse_home
    load_link($timeout_length){ $b.goto $site + "/home/dashboard" }
  end

  def browse_to_login
    load_link($timeout_length){ $b.goto $site + "/users/login" }
  end

  def test_free_job_logged_out
    create_freelancer_profile

    browse_to_people

    $b.div(:class, 'hire-me').click
    wait_for_jquery

    form_fill_account 'new'

    form_fill_job_description

    $b.link(:id, 'hire-me-submit').click
    wait_for_jquery

    browse_to_settings

    profile_asserts

    # Make this guy the admin
    $dbh.query("UPDATE users SET user_type_id = 3 WHERE user_name = 'commissioner_gordon'")

    browse_to_admin_jobs
    $b.link(:text, '[Approve]').click
    wait_for_jquery

    browse_to_logout

    log_in

    $b.div(:id, 'notifications').link().wait_until_present
    $b.div(:id, 'notifications').link().hover
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').wait_until_present
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').click

    job_asserts 'invite'
  end

  def test_verified_job_logged_out
    create_freelancer_profile

    browse_to_people

    $b.div(:class, 'hire-me').click
    wait_for_jquery

    form_fill_account 'new'

    form_fill_job_description 'hourly'

    $b.radio(:value, '8').set
    $b.text_field(:name, 'number').wait_until_present

    form_fill_credit_card

    $b.link(:id, 'hire-me-submit').click
    wait_for_jquery

    browse_to_settings

    profile_asserts

    browse_to_logout

    log_in

    $b.div(:id, 'notifications').link().wait_until_present
    $b.div(:id, 'notifications').link().hover
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').wait_until_present
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').click

    job_asserts 'invite hourly'
  end

  def test_free_job_logged_in
    create_freelancer_profile

    browse_to_register

    form_fill_signup 'employer'

    $b.link(:id, 'sign-up-button').click

    browse_to_people

    $b.div(:class, 'hire-me').click
    wait_for_jquery

    form_fill_account

    form_fill_job_description 'per-unit'

    $b.link(:id, 'hire-me-submit').click
    wait_for_jquery

    browse_to_settings

    profile_asserts

    # Make this guy the admin
    $dbh.query("UPDATE users SET user_type_id = 3 WHERE user_name = 'commissioner_gordon'")

    browse_to_admin_jobs
    $b.link(:text, '[Approve]').click
    wait_for_jquery

    browse_to_logout

    log_in

    $b.div(:id, 'notifications').link().wait_until_present
    $b.div(:id, 'notifications').link().hover
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').wait_until_present
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').click

    job_asserts 'invite per-unit'
  end

  def test_verified_job_logged_in
    create_freelancer_profile

    browse_to_register

    form_fill_signup 'employer'

    $b.link(:id, 'sign-up-button').click

    browse_to_people

    $b.div(:class, 'hire-me').click
    wait_for_jquery

    form_fill_account

    form_fill_job_description 'hourly'

    $b.radio(:value, '8').set
    $b.text_field(:name, 'number').wait_until_present

    form_fill_credit_card

    $b.link(:id, 'hire-me-submit').click
    wait_for_jquery

    browse_to_settings

    profile_asserts

    browse_to_logout

    log_in

    $b.div(:id, 'notifications').link().wait_until_present
    $b.div(:id, 'notifications').link().hover
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').wait_until_present
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').click

    job_asserts 'invite hourly'
  end

  def test_verified_job_inprogress_payment_method
    create_freelancer_profile

    browse_to_register

    form_fill_signup 'employer'

    $b.link(:id, 'sign-up-button').click

    browse_to_payment

    $b.link(:class, 'btn-add').click

    form_fill_credit_card

    $b.link(:id, 'saveButton').click

    browse_to_people

    $b.div(:class, 'hire-me').click
    wait_for_jquery

    form_fill_job_description

    $b.link(:id, 'hire-me-submit').click
    wait_for_jquery

    browse_to_settings

    profile_asserts

    browse_to_logout

    log_in

    $b.div(:id, 'notifications').link().wait_until_present
    $b.div(:id, 'notifications').link().hover
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').wait_until_present
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').click

    job_asserts 'invite'
  end

  def test_verified_job_verified_payment_method
    create_freelancer_profile

    browse_to_register

    form_fill_signup 'employer'

    $b.link(:id, 'sign-up-button').click

    browse_to_payment

    $b.link(:class, 'btn-add').click

    form_fill_credit_card

    $b.link(:id, 'saveButton').click

    numbers = /([0-9\.]+)\,\s([0-9\.]+)/.match($b.form(:id, 'payment-form').div(:index, 2).div().text)
    fill_input $b.text_field(:name, 'amt1'), numbers[1]
    fill_input $b.text_field(:name, 'amt2'), numbers[2]

    $b.link(:id, 'saveButton').click

    assert $b.table(:class, 'records-list').text.include? 'Primary & Verified'

    browse_to_people

    $b.div(:class, 'hire-me').click
    wait_for_jquery

    form_fill_job_description 'hourly'

    $b.link(:id, 'hire-me-submit').click
    wait_for_jquery

    browse_to_settings

    profile_asserts

    browse_to_logout

    log_in

    $b.div(:id, 'notifications').link().wait_until_present
    $b.div(:id, 'notifications').link().hover
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').wait_until_present
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').click

    job_asserts 'invite hourly'
  end

  def test_free_job_existing_jobs
    create_freelancer_profile

    browse_to_register

    form_fill_signup 'employer'

    $b.link(:id, 'sign-up-button').click

    create_job

    browse_to_people

    $b.div(:class, 'hire-me').click
    wait_for_jquery

    form_fill_job_description 'per-unit'

    $b.link(:id, 'hire-me-submit').click
    wait_for_jquery

    browse_to_settings

    profile_asserts

    # Make this guy the admin
    $dbh.query("UPDATE users SET user_type_id = 3 WHERE user_name = 'commissioner_gordon'")

    browse_to_admin_jobs
    $b.link(:text, '[Approve]').click
    wait_for_jquery

    browse_to_logout

    log_in

    $b.div(:id, 'notifications').link().wait_until_present
    $b.div(:id, 'notifications').link().hover
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').wait_until_present
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').click

    job_asserts 'invite per-unit'
  end

  def test_verified_job_existing_jobs
    create_freelancer_profile

    browse_to_register

    form_fill_signup 'employer'

    $b.link(:id, 'sign-up-button').click

    create_job

    browse_to_people

    $b.div(:class, 'hire-me').click
    wait_for_jquery

    form_fill_job_description

    $b.radio(:value, '8').set
    $b.text_field(:name, 'number').wait_until_present

    form_fill_credit_card

    $b.link(:id, 'hire-me-submit').click
    wait_for_jquery

    browse_to_settings

    profile_asserts

    # Make this guy the admin
    $dbh.query("UPDATE users SET user_type_id = 3 WHERE user_name = 'commissioner_gordon'")

    browse_to_admin_jobs
    $b.link(:text, '[Approve]').click
    wait_for_jquery

    browse_to_logout

    log_in

    $b.div(:id, 'notifications').link().wait_until_present
    $b.div(:id, 'notifications').link().hover
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').wait_until_present
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').click

    job_asserts 'invite'
  end

  def test_verified_job_existing_jobs_payment_method
    create_freelancer_profile

    browse_to_register

    form_fill_signup 'employer'

    $b.link(:id, 'sign-up-button').click

    create_job

    browse_to_payment

    $b.link(:class, 'btn-add').click

    form_fill_credit_card

    $b.link(:id, 'saveButton').click

    numbers = /([0-9\.]+)\,\s([0-9\.]+)/.match($b.form(:id, 'payment-form').div(:index, 2).div().text)
    fill_input $b.text_field(:name, 'amt1'), numbers[1]
    fill_input $b.text_field(:name, 'amt2'), numbers[2]

    $b.link(:id, 'saveButton').click

    assert $b.table(:class, 'records-list').text.include? 'Primary & Verified'

    browse_to_people

    $b.div(:class, 'hire-me').click
    wait_for_jquery

    form_fill_job_description 'per-unit'

    $b.link(:id, 'hire-me-submit').click
    wait_for_jquery

    browse_to_settings

    profile_asserts

    # Make this guy the admin
    $dbh.query("UPDATE users SET user_type_id = 3 WHERE user_name = 'commissioner_gordon'")

    browse_to_admin_jobs
    $b.link(:text, '[Approve]').click
    wait_for_jquery

    browse_to_logout

    log_in

    $b.div(:id, 'notifications').link().wait_until_present
    $b.div(:id, 'notifications').link().hover
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').wait_until_present
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').click

    job_asserts 'invite per-unit'
  end

  def test_invite
    create_freelancer_profile

    browse_to_register

    form_fill_signup 'employer'

    $b.link(:id, 'sign-up-button').click

    create_job 'hourly'

    browse_home

    $b.link(:text, 'Save Gotham!').click

    $b.link(:class, 'invite').click

    $b.link(:class, 'invite-button').click

    $b.select(:name, 'job_id').select 'Save Gotham!'

    $b.text_field(:name, 'invite_msg').wait_until_present

    fill_input $b.text_field(:name, 'invite_msg'), 'Come save Gotham, Batman!'

    $b.link(:class, 'send-invitation').click
    wait_for_jquery

    browse_to_logout

    log_in

    $b.div(:id, 'notifications').link().wait_until_present
    $b.div(:id, 'notifications').link().hover
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').wait_until_present
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').click

    job_asserts 'invite message hourly'
  end

  def test_login_midway
    create_freelancer_profile

    browse_to_register

    form_fill_signup 'employer'

    $b.link(:id, 'sign-up-button').click

    browse_to_payment

    $b.link(:class, 'btn-add').click

    form_fill_credit_card

    $b.link(:id, 'saveButton').click

    numbers = /([0-9\.]+)\,\s([0-9\.]+)/.match($b.form(:id, 'payment-form').div(:index, 2).div().text)
    fill_input $b.text_field(:name, 'amt1'), numbers[1]
    fill_input $b.text_field(:name, 'amt2'), numbers[2]

    $b.link(:id, 'saveButton').click

    assert $b.table(:class, 'records-list').text.include? 'Primary & Verified'

    browse_to_logout

    browse_to_people

    $b.div(:class, 'hire-me').click
    wait_for_jquery

    $b.radio(:value, 'login').set

    $b.form(:id, 'login-form').text_field(:name, 'user_name').wait_until_present
    fill_input $b.form(:id, 'login-form').text_field(:name, 'user_name'), 'commissioner_gordon'
    fill_input $b.form(:id, 'login-form').text_field(:name, 'password'), '1234'
    $b.button(:name, 'login').click
    wait_for_jquery

    $b.text_field(:name, 'title').wait_until_present

    form_fill_job_description

    $b.link(:id, 'hire-me-submit').click
    wait_for_jquery

    browse_to_settings

    profile_asserts

    browse_to_logout

    log_in

    $b.div(:id, 'notifications').link().wait_until_present
    $b.div(:id, 'notifications').link().hover
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').wait_until_present
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').click

    job_asserts 'invite'

  end

  def test_login_midway_no_payment
    create_freelancer_profile

    browse_to_register

    form_fill_signup 'employer'

    $b.link(:id, 'sign-up-button').click

    browse_to_logout

    browse_to_people

    $b.div(:class, 'hire-me').click
    wait_for_jquery

    $b.radio(:value, 'login').set

    $b.form(:id, 'login-form').text_field(:name, 'user_name').wait_until_present
    fill_input $b.form(:id, 'login-form').text_field(:name, 'user_name'), 'commissioner_gordon'
    fill_input $b.form(:id, 'login-form').text_field(:name, 'password'), '1234'
    $b.button(:name, 'login').click
    
    $b.text_field(:name, 'first_name').wait_until_present

    form_fill_account

    form_fill_job_description 'per-unit'

    $b.radio(:value, '8').set
    $b.text_field(:name, 'number').wait_until_present

    form_fill_credit_card

    $b.link(:id, 'hire-me-submit').click
    wait_for_jquery

    browse_to_settings

    profile_asserts

    browse_to_logout

    log_in

    $b.div(:id, 'notifications').link().wait_until_present
    $b.div(:id, 'notifications').link().hover
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').wait_until_present
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').click

    job_asserts 'invite per-unit'
  end

  def test_different_address
    create_freelancer_profile

    browse_to_people

    $b.div(:class, 'hire-me').click
    wait_for_jquery

    form_fill_account 'new'

    form_fill_job_description 'hourly'

    $b.radio(:value, '8').set
    $b.text_field(:name, 'number').wait_until_present

    form_fill_credit_card 'alternate'

    $b.checkbox(:name, 'different_billing').set
    sleep 0.5

    $b.link(:id, 'hire-me-submit').click
    wait_for_jquery

    browse_to_settings

    profile_asserts

    browse_to_logout

    log_in

    $b.div(:id, 'notifications').link().wait_until_present
    $b.div(:id, 'notifications').link().hover
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').wait_until_present
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').click

    job_asserts 'invite hourly'
  end

  def test_save_for_later
    create_freelancer_profile

    browse_to_people

    $b.div(:class, 'hire-me').click
    wait_for_jquery

    form_fill_job_description

    $b.link(:id, 'save-for-later').click
    wait_for_jquery

    browse_to_people

    $b.div(:class, 'hire-me').click
    wait_for_jquery

    $b.div(:id, 'fallr').wait_until_present
    wait_for_jquery
    $b.link(:id, 'fallr-button-clear-draft').click
    $b.div(:id, 'fallr-overlay').wait_while_present

    hire_me_asserts

    form_fill_account 'new'

    $b.link(:id, 'hire-me-submit').click
    wait_for_jquery

    browse_to_settings

    profile_asserts

    # Make this guy the admin
    $dbh.query("UPDATE users SET user_type_id = 3 WHERE user_name = 'commissioner_gordon'")

    browse_to_admin_jobs
    $b.link(:text, '[Approve]').click
    wait_for_jquery

    browse_to_logout

    log_in

    $b.div(:id, 'notifications').link().wait_until_present
    $b.div(:id, 'notifications').link().hover
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').wait_until_present
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').click

    job_asserts 'invite'
  end

  def test_save_logged_in
    create_freelancer_profile

    browse_to_register

    form_fill_signup 'employer'

    $b.link(:id, 'sign-up-button').click

    browse_to_people

    $b.div(:class, 'hire-me').click
    wait_for_jquery

    form_fill_job_description 'hourly'

    $b.link(:id, 'save-for-later').click
    wait_for_jquery

    browse_home

    assert $b.link(:text, 'Save Gotham!').exist?

    $b.link(:text, 'Save Gotham!').click

    hire_me_asserts 'hourly'

    $b.radio(:value, '8').set
    $b.text_field(:name, 'number').wait_until_present

    form_fill_credit_card

    $b.link(:id, 'hire-me-submit').click
    wait_for_jquery

    browse_to_settings

    profile_asserts

    browse_to_logout

    log_in

    $b.div(:id, 'notifications').link().wait_until_present
    $b.div(:id, 'notifications').link().hover
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').wait_until_present
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').click

    job_asserts 'invite hourly'
  end

  def test_bad_inputs
    create_freelancer_profile

    browse_to_people

    $b.div(:class, 'hire-me').click
    wait_for_jquery

    form_fill_bad

    $b.link(:id, 'hire-me-submit').click

    assert_true $b.text_field(:name, 'first_name').class_name.include? "notok"
    assert_true $b.text_field(:name, 'last_name').class_name.include? "notok"
    assert_true $b.text_field(:name, 'email').class_name.include? "notok"
    assert_true $b.text_field(:name, 'confirm_password').class_name.include? "notok"
    assert_true $b.text_field(:name, 'registration_area_code').class_name.include? "notok"
    assert_true $b.text_field(:name, 'registration_number').class_name.include? "notok"
    assert_true $b.text_field(:name, 'title').class_name.include? "notok"
    assert_true $b.select(:name, 'category_id').class_name.include? "notok"
    assert_true $b.text_field(:name, 'description').class_name.include? "notok"
    assert_true $b.text_field(:name, 'budget_general').class_name.include? "notok"

    form_fill_account 'new'

    form_fill_job_description

    $b.link(:id, 'hire-me-submit').click
    wait_for_jquery

    browse_to_settings

    profile_asserts

    # Make this guy the admin
    $dbh.query("UPDATE users SET user_type_id = 3 WHERE user_name = 'commissioner_gordon'")

    browse_to_admin_jobs
    $b.link(:text, '[Approve]').click
    wait_for_jquery

    browse_to_logout

    log_in

    $b.div(:id, 'notifications').link().wait_until_present
    $b.div(:id, 'notifications').link().hover
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').wait_until_present
    $b.div(:id, 'notifications').div(:text, 'You have been invited to apply for Save Gotham!').click

    job_asserts 'invite'
  end

  #****************
  #helper functions
  #****************

  def create_job type='alternate'
    browse_to_new_job

    form_fill_job_description type

    $b.link(:id, 'from-job-description').click

    $b.link(:id, '7').wait_until_present
    $b.link(:id, '7').click
    wait_for_jquery

    form_fill_account

    $b.link(:id, 'post-job').click
    wait_for_jquery

    # Make this guy the admin
    $dbh.query("UPDATE users SET user_type_id = 3 WHERE user_name = 'commissioner_gordon'")

    browse_to_admin_jobs
    $b.link(:text, '[Approve]').click
    wait_for_jquery

    $dbh.query("UPDATE users SET user_type_id = 1 WHERE user_name = 'commissioner_gordon'")
  end

  def create_freelancer_profile
    browse_to_register

    form_fill_signup

    $b.link(:id, 'sign-up-button').click

    browse_to_profile

    form_fill_profile

    browse_to_logout
  end

  def log_in user_name='batman'
    browse_to_login
    fill_input $b.form(:id, 'login-form').text_field(:name, 'user_name'), user_name
    fill_input $b.form(:id, 'login-form').text_field(:name, 'password'), '1234'
    $b.form(:id, 'login-form').link(:class, 'btn-login').click
  end

  def job_asserts type='regular'
    assert_equal 'Save Gotham!', $b.div(:id, 'page-title').h1().text
    assert $b.div(:id, 'brief').text.include? 'Stop the joker and save Gotham City!'
    assert $b.div(:id, 'brief').link(:text, 'Crime Fighting').exist?
    assert $b.div(:id, 'brief').link(:text, 'Batarangs').exist?
    assert $b.div(:id, 'brief').link(:text, 'Criminal').exist?

    if type.include? 'hourly'
      assert $b.div(:id, 'status-bar').text.include? '/ hr' and $b.div(:id, 'status-bar').text.include? '$10.00'
    elsif type.include? 'per-unit'
      assert $b.div(:id, 'status-bar').text.include? '/ Criminal' and $b.div(:id, 'status-bar').text.include? '$10.00'
    else
      assert $b.div(:id, 'status-bar').text.include? 'Fixed' and $b.div(:id, 'status-bar').text.include? '$10.00'
    end

    if type.include? 'invite'
      assert $b.div(:class, 'notification-message-container').text.include? 'invited'
    end

    if type.include? 'message'
      assert $b.div(:class, 'notification-message-container').text.include? 'Come save Gotham, Batman!'
    end
  end

  def hire_me_asserts type='regular'
    assert_equal 'Save Gotham!', $b.text_field(:id, 'title').value
    assert_equal 'Business, Accounting & Legal', $b.select(:id, 'category_id').selected_options[0].text
    assert_equal 'Stop the joker and save Gotham City!', $b.text_field(:id, 'description').value
    assert_true multiselect_selected 'skills', 'Crime Fighting'
    assert_true multiselect_selected 'skills', 'Batarangs'
    assert_true multiselect_selected 'skills', 'Criminal'

    if type.include? 'hourly'
      assert_equal 'Hourly', $b.select(:id, 'choose_job_type').selected_options[0].text
      assert_equal 'Less than 1 week', $b.select(:id, 'duration').selected_options[0].text
      assert_equal '10.00', $b.text_field(:id, 'budget_general').value
    elsif type.include? 'per-unit'
      assert_equal 'Per Unit', $b.select(:id, 'choose_job_type').selected_options[0].text
      assert_equal 'Criminals', $b.text_field(:id, 'unit_name').value
      assert_equal '10.00', $b.text_field(:id, 'budget_general').value
    else
      assert_equal 'Fixed Budget', $b.select(:id, 'choose_job_type').selected_options[0].text 
      assert_equal '10.00', $b.text_field(:id, 'budget_general').value
    end
  end

  def profile_asserts
    assert_equal 'Commissioner', $b.text_field(:name, 'first_name').value
    assert_equal 'Gordon', $b.text_field(:name, 'last_name').value
    assert_equal '911', $b.text_field(:name, 'area_code').value
    assert_equal '9119111', $b.text_field(:name, 'number').value
    assert_equal '1', $b.text_field(:name,'country_code').value
    assert_equal 'United States', $b.select_list(:name,'country_id').selected_options[0].text
    assert_equal 'Massachusetts', $b.select_list(:name,'state').selected_options[0].text
  end

end