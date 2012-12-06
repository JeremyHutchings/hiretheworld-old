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
include PathToPaymentFormHelper
include DTP2PButtonHelper

if windows?
  require "watir"
else
  require "watir-webdriver"
end

class TestDTPathToPayment < Test::Unit::TestCase

  # setup is run before every test
  def setup
    prime_database
    make_browser
    #$wait = Selenium::WebDriver::Wait.new(:timeout, 10) # if elem isn't ready in 10s, it's too slow and something's gone wrong
  end

  def browse_to_new_project
    load_link($timeout_length){ $b.goto $site + "/start-a-design-contest" }
  end

  def browse_to_dashboard
    load_link($timeout_length){ $b.goto $site }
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

  def browse_to_settings
    load_link($timeout_length){ $b.goto $site + "/users/contactInformation" }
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

  # This function goes through the two pages of brief ( steps 2 and 3 )
  # and checks to make sure the values that are being put in are saved
  # When the user comes back to this page

  def test_start_logo
    browse_to_new_project

    click_logo_design

    $b.text_field(:name, 'organization_name').set('Magic/More Magic')
    $b.driver[:id => 'signup-link'].click
    register_new_user
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    form_fill_first_page
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    $b.driver[:id => 'edit-name'].click
    $b.text_field(:name, 'name').set('Wicked Logo Design for a Magical Company')
    $b.driver[:id => 'save-name'].click

    $b.driver[:class => 'edit-privacy-link'].click
    $b.driver[:id => 'standard-package'].click
    sleep 1 #wait for animation

    $b.driver[:id => 'pay-with-cc'].click
    sleep 1 #wait for animation

    assert_equal 'Han Solo', $b.text_field(:name, 'cardOwner').value

    form_fill_credit_card
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    assert_contest_started

    browse_to_settings
    profile_asserts
  end

  def test_start_website
    browse_to_new_project

    click_website_design
    #assert_equal 'You are creating a: Logo Design Contest', $driver[:id, 'design-type'].text

    $b.text_field(:name, 'organization_name').set('Magic/More Magic')
    $b.driver[:id => 'signup-link'].click
    register_new_user
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    form_fill_first_page 'website'
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    $b.driver[:id => 'edit-name'].click
    $b.text_field(:name, 'name').set('Wicked Web Page Design for a Magical Company')
    $b.driver[:id => 'save-name'].click

    $b.driver[:class => 'edit-privacy-link'].click
    $b.driver[:id => 'standard-package'].click
    sleep 1 #wait for animation

    $b.driver[:id => 'pay-with-cc'].click
    sleep 1 #wait for animation

    assert_equal 'Han Solo', $b.text_field(:name, 'cardOwner').value

    form_fill_credit_card 'good autofill'
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    assert_contest_started 'website'

    browse_to_settings
    profile_asserts 'Canada'
  end

  def test_start_bookcover
    browse_to_new_project

    click_bookcover_design
    #assert_equal 'You are creating a: Logo Design Contest', $driver[:id, 'design-type'].text

    $b.text_field(:name, 'organization_name').set('Magic/More Magic')
    $b.driver[:id => 'signup-link'].click
    register_new_user
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    form_fill_first_page 'bookcover'
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    $b.driver[:id => 'edit-name'].click
    $b.text_field(:name, 'name').set('Wicked Book Cover Design for a Magical Company')
    $b.driver[:id => 'save-name'].click

    $b.driver[:class => 'edit-privacy-link'].click
    $b.driver[:id => 'standard-package'].click
    sleep 1 #wait for animation

    $b.driver[:id => 'pay-with-cc'].click
    sleep 1 #wait for animation

    assert_equal 'Han Solo', $b.text_field(:name, 'cardOwner').value

    form_fill_credit_card 'good US'
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    assert_contest_started 'bookcover'

    browse_to_settings
    profile_asserts 'US'
  end

  def test_start_bizcard_paypal
    browse_to_new_project

    click_bizcard_design
    #assert_equal 'You are creating a: Logo Design Contest', $driver[:id, 'design-type'].text

    $b.text_field(:name, 'organization_name').set('Magic/More Magic')
    $b.driver[:id => 'signup-link'].click
    register_new_user
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    form_fill_first_page 'bizcard'
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    $b.driver[:id => 'edit-name'].click
    $b.text_field(:name, 'name').set('Wicked Business Card Design for a Magical Company')
    $b.driver[:id => 'save-name'].click

    $b.driver[:class => 'edit-privacy-link'].click
    $b.driver[:id => 'standard-package'].click
    sleep 1 #wait for animation

    $b.driver[:id => 'pay-with-paypal'].click
    sleep 1 #wait for animation

    form_fill_credit_card 'paypal'
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    assert_contest_started 'paypal'

    browse_to_settings
    profile_asserts 'Canada'
  end

  def test_edit_logo
    browse_to_new_project

    click_logo_design

    $b.text_field(:name, 'organization_name').set('Magic/More Magic')
    $b.driver[:id => 'signup-link'].click
    register_new_user
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    form_fill_first_page
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    $b.driver[:id => 'edit-name'].click
    $b.text_field(:name, 'name').set('Wicked Logo Design for a Magical Company')
    $b.driver[:id => 'save-name'].click

    $b.driver[:class => 'edit-privacy-link'].click
    $b.driver[:id => 'standard-package'].click
    sleep 1 #wait for animation

    $b.driver[:id => 'pay-with-cc'].click
    sleep 1 #wait for animation

    assert_equal 'Han Solo', $b.text_field(:name, 'cardOwner').value

    form_fill_credit_card
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    assert_contest_started

    browse_to_settings
    profile_asserts

    browse_to_dashboard
    $b.driver[:class => 'contest-link'].click
    $b.driver[:id => 'read-brief'].click
    $b.driver[:id => 'edit-brief'].click
    form_fill_first_page 'modified'
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner
    assert_contest_started 'modified'

  end

  def test_register_first
    browse_to_register
    register_form_fill_hansolo 'employer'

    browse_to_new_project

    click_logo_design

    $b.text_field(:name, 'organization_name').set('Magic/More Magic')
    $b.driver[:class => 'save-and-continue'].click
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    form_fill_first_page
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    $b.driver[:id => 'edit-name'].click
    $b.text_field(:name, 'name').set('Wicked Logo Design for a Magical Company')
    $b.driver[:id => 'save-name'].click

    $b.driver[:class => 'edit-privacy-link'].click
    $b.driver[:id => 'standard-package'].click
    sleep 1 #wait for animation

    $b.driver[:id => 'pay-with-cc'].click
    sleep 1 #wait for animation

    assert_equal 'Han Solo', $b.text_field(:name, 'cardOwner').value

    form_fill_credit_card
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    assert_contest_started

    browse_to_settings
    profile_asserts
  end

  def test_login_logo
    browse_to_register
    register_form_fill_hansolo 'employer'
    browse_to_logout

    browse_to_new_project

    click_logo_design

    $b.text_field(:name, 'organization_name').set('Magic/More Magic')

    $b.driver[:id => 'login-link'].click
    fill_input $b.text_field(:id, 'user_name'), 'han.solo@mailinator.com'
    fill_input $b.text_field(:id, 'password'), '1234'
    $b.driver[:id => 'login-button'].click
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    form_fill_first_page
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    $b.driver[:id => 'edit-name'].click
    $b.text_field(:name, 'name').set('Wicked Logo Design for a Magical Company')
    $b.driver[:id => 'save-name'].click

    $b.driver[:class => 'edit-privacy-link'].click
    $b.driver[:id => 'standard-package'].click
    sleep 1 #wait for animation

    $b.driver[:id => 'pay-with-cc'].click
    sleep 1 #wait for animation

    assert_equal 'Han Solo', $b.text_field(:name, 'cardOwner').value

    form_fill_credit_card
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    assert_contest_started

    browse_to_settings
    profile_asserts
  end

  def test_change_web_to_logo
    browse_to_new_project

    click_website_design

    $b.text_field(:name, 'organization_name').set('Magic/More Magic')
    $b.driver[:id => 'signup-link'].click
    register_new_user
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    form_fill_first_page 'website'
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    $b.driver[:id => 'edit-name'].click
    $b.text_field(:name, 'name').set('Wicked Web Page Design for a Magical Company')
    $b.driver[:id => 'save-name'].click

    $b.driver[:id => 'return-link'].click
    $b.driver[:id => 'return-link'].click
    $b.driver[:id => 'return-link'].click

    click_logo_design

    $b.driver[:class => 'save-and-continue'].click
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    form_fill_first_page
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    $b.driver[:id => 'edit-name'].click
    $b.text_field(:name, 'name').set('Wicked Logo Design for a Magical Company')
    $b.driver[:id => 'save-name'].click

    $b.driver[:class => 'edit-privacy-link'].click
    $b.driver[:id => 'standard-package'].click
    sleep 1 #wait for animation

    $b.driver[:id => 'pay-with-cc'].click
    sleep 1 #wait for animation

    assert_equal 'Han Solo', $b.text_field(:name, 'cardOwner').value

    sleep 3 #wait for animation
    form_fill_credit_card
    sleep 0.5 # Give ajax call time to start
    wait_for_spinner

    assert_contest_started

    browse_to_settings
    profile_asserts
  end
  def profile_asserts type = 'regular'
    assert_equal 'Han', $b.text_field(:name,'first_name').value
    assert_equal 'Solo', $b.text_field(:name,'last_name').value
    assert_equal '1', $b.text_field(:name,'country_code').value
    assert_equal '123', $b.text_field(:name,'area_code').value
    assert_equal '45678', $b.text_field(:name,'number').value
    if type.include? 'regular'
      assert_equal 'Bermudian State', $b.text_field(:name,'state').value
      assert_equal 'Iceland', $b.select_list(:name,'country_id').selected_options[0].text
    elsif type.include? 'Canada'
      assert_equal 'Canada', $b.select_list(:name,'country_id').selected_options[0].text
      assert_equal 'British Columbia', $b.select_list(:name,'state').selected_options[0].text
    elsif type.include? 'US'
      assert_equal 'United States', $b.select_list(:name,'country_id').selected_options[0].text
      assert_equal 'California', $b.select_list(:name,'state').selected_options[0].text
    end
  end

  def assert_contest_started type = 'logo'
    if type.include? 'logo'
        $b.driver[:id => 'read-brief'].click
        assert $b.text.include? 'Congratulations on starting a new contest! Be sure to check out some of our best practices!'
        assert $b.text.include? 'Wicked Logo Design for a Magical Company'
        assert $b.text.include? 'As mentioned above, we make magic and more magic.'
        assert $b.text.include? 'People who like magic and more magic, as opposed to less magic.'
        assert $b.text.include? 'Baby Care'
        assert $b.text.include? 'Beer'
        assert $b.text.include? 'Magic'
        assert $b.text.include? 'Customers need to be happy no?'
        assert $b.text.include? 'http://google.com and http://youtube.com'
        assert $b.text.include? 'We must have something nice!'
        assert $b.text.include? 'Some more guidelines for our designers'
        assert $b.text.include? 'Magic is real!'
    elsif type.include? 'website'
        $b.driver[:id => 'read-brief'].click
        assert $b.text.include? 'Congratulations on starting a new contest! Be sure to check out some of our best practices!'
        assert $b.text.include? 'Wicked Web Page Design for a Magical Company'
        assert $b.text.include? 'As mentioned above, we make magic and more magic.'
        assert $b.text.include? 'People who like magic and more magic, as opposed to less magic.'
        assert $b.text.include? 'Baby Care'
        assert $b.text.include? 'Beer'
        assert $b.text.include? 'Magic'
        assert $b.text.include? '2 uncoded web pages'
        assert $b.text.include? 'Customers need to be happy no?'
        assert $b.text.include? 'http://google.com and http://youtube.com'
        assert $b.text.include? 'We must have something nice!'
        assert $b.text.include? 'Some more guidelines for our designers'
    elsif type.include? 'bookcover'
        $b.driver[:id => 'read-brief'].click
        assert $b.text.include? 'Congratulations on starting a new contest! Be sure to check out some of our best practices!'
        assert $b.text.include? 'Wicked Book Cover Design for a Magical Company'
        assert $b.text.include? 'As mentioned above, we make magic and more magic.'
        assert $b.text.include? 'People who like magic and more magic, as opposed to less magic.'
        assert $b.text.include? 'Baby Care'
        assert $b.text.include? 'Beer'
        assert $b.text.include? 'Magic'
        assert $b.text.include? 'Customers need to be happy no?'
        assert $b.text.include? '50" X 45" X 3"'
        assert $b.text.include? 'http://google.com and http://youtube.com'
        assert $b.text.include? 'We must have something nice!'
        assert $b.text.include? 'Some more guidelines for our designers'
    elsif type.include? 'bizcard'
        $b.driver[:id => 'read-brief'].click
        assert $b.text.include? 'Congratulations on starting a new contest! Be sure to check out some of our best practices!'
        assert $b.text.include? 'Wicked Business Card Design for a Magical Company'
        assert $b.text.include? 'As mentioned above, we make magic and more magic.'
        assert $b.text.include? 'People who like magic and more magic, as opposed to less magic.'
        assert $b.text.include? 'Baby Care'
        assert $b.text.include? 'Beer'
        assert $b.text.include? 'Magic'
        assert $b.text.include? 'Customers need to be happy no?'
        assert $b.text.include? '50" X 45" X 3"'
        assert $b.text.include? 'My first and last name'
        assert $b.text.include? 'http://google.com and http://youtube.com'
        assert $b.text.include? 'We must have something nice!'
        assert $b.text.include? 'Some more guidelines for our designers'
    elsif type.include? 'paypal'
        assert $b.text.include? 'Please login to use the PayPal Sandbox features.'
    elsif type.include? 'modified'
        $b.driver[:id => 'read-brief'].click
        assert $b.text.include? 'Your project was successfully updated!'
        assert $b.text.include? 'As mentioned above, we make magic and more magic. -- Modified --'
        assert $b.text.include? 'People who like magic and more magic, as opposed to less magic. -- Modified --'
        assert $b.text.include? 'Beer'
        assert $b.text.include? 'Magic'
        assert_false $b.text.include? 'Baby Care'
        assert $b.text.include? 'Customers need to be happy no? -- Modified --'
        assert $b.text.include? 'http://google.com and http://youtube.com -- Modified --'
        assert $b.text.include? 'We must have something nice! -- Modified --'
        assert $b.text.include? 'Some more guidelines for our designers -- Modified --'
        assert $b.text.include? 'Magic is real! -- Modified --'
    end
  end

end
