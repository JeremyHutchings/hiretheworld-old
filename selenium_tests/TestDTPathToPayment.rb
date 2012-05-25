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
include PathToPaymentFormHelper
include FormFillHelper
include DTP2PButtonHelper

class TestDTPathToPayment < Test::Unit::TestCase

  # setup is run before every test
  def setup
    prime_database
    make_browser
    $wait = Selenium::WebDriver::Wait.new(:timeout => 10) # if elem isn't ready in 10s, it's too slow and something's gone wrong
  end

  def browse_to_new_project
    $driver.navigate.to $site + "/designtourney/projects/new"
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

  # This function goes through the two pages of brief ( steps 2 and 3 )
  # and checks to make sure the values that are being put in are saved
  # When the user comes back to this page

  def test_save_for_later
    browse_to_new_project

    click_logo_design
    #assert_equal 'You are creating a: Logo Design Contest', $driver[:id => 'design-type'].text

    form_fill_first_page
    click $driver[:class => 'save']
    sleep 1.5

    assert_true $driver[:id => 'fallr'].displayed?

    browse_to_new_project

    assert_true $driver[:id => 'fallr'].displayed?

    click $driver[:link_text => 'YES, that\'s awesome!']

    # These assertions make sure the stuff for the first page is still all there
    first_page_asserts

    # Lets go to the next page
    click $driver[:id => 'from-create-brief']
    wait_for_page_load

    click $driver[:id => 'features-standard']
    form_fill_second_page

    browse_to_new_project
    click_logo_design
    click $driver[:id => 'from-create-brief']
    wait_for_page_load

    #Are the options still checked?
    second_page_asserts
  end

  def test_bad_inputs_first_page
    browse_to_new_project

    click_logo_design

    # error displayed?
    click $driver[:id=> 'from-create-brief']
    assert_true $driver[:id => 'organization_name'].attribute('class').include? "notok"
    assert_true $driver[:id => '38'].attribute('class').include? "notok"
    assert_true $driver[:id => '39'].attribute('class').include? "notok"

    # make sure we can still fill in the form after there's been an error
    form_fill_first_page
    first_page_asserts

    # Try to exceed limits on the fields
    form_fill_first_page 'long'
    assert_false $driver[:id => 'organization_name'].attribute('class').include? "notok"
    assert_false $driver[:id => '38'].attribute('class').include? "notok"
    assert_false $driver[:id => '39'].attribute('class').include? "notok"
  end
  def test_bad_inputs_second_page
    browse_to_new_project

    click_logo_design

    form_fill_first_page
    first_page_asserts
    # Go to the next page
    click $driver[:id => 'from-create-brief']
    wait_for_page_load

    click $driver[:id => 'features-standard']
    form_fill_second_page 'non_numeric'
    assert_true $driver[:id => 'prize_1'].attribute('class').include? "notok"

    # Ok now put some sane data in
    form_fill_second_page

    form_fill_second_page 'below_minimum'
    assert_true $driver[:id => 'prize_1'].attribute('class').include? "notok"
    assert_true $driver[:id => 'prize_2'].attribute('class').include? "notok"
  end

  def test_bad_inputs_third_page
    browse_to_new_project

    click_logo_design

    form_fill_first_page
    first_page_asserts

    # Go to the next page
    click $driver[:id => 'from-create-brief']
    wait_for_page_load
    click $driver[:id => 'features-standard']
    form_fill_second_page
    second_page_asserts

    # and go to the third page
    click $driver[:id => 'from-contest-details']
    wait_for_page_load
    # Blank info
    click $driver[:id => 'from-start-contest']
    assert_true $driver[:name => 'cardOwner'].attribute('class').include? 'notok'
    assert_true $driver[:name => 'cardNumber'].attribute('class').include? "notok"
    assert_true $driver[:name => 'CVDNumber'].attribute('class').include? "notok"
    assert_true $driver[:name => 'area_code'].attribute('class').include? "notok"
    assert_true $driver[:name => 'number'].attribute('class').include? "notok"
    assert_true $driver[:name => 'email_address'].attribute('class').include? "notok"

    form_fill_third_page 'bad_name'
    click $driver[:id => 'from-start-contest']

    #assert_true $driver[:name => 'name'].attribute('class').include? "notok"
    #assert_true $driver[:name => 'public_description'].attribute('class').include? "notok"
    assert_true $driver[:name => 'cardNumber'].attribute('class').include? "notok"
    assert_true $driver[:name => 'CVDNumber'].attribute('class').include? "notok"
    assert_true $driver[:name => 'area_code'].attribute('class').include? "notok"
    assert_true $driver[:name => 'number'].attribute('class').include? "notok"
    assert_true $driver[:name => 'promo_code'].attribute('class').include? "notok"
    assert_true $driver[:name => 'email_address'].attribute('class').include? "notok"
  end

  def test_delayed_save
    browse_to_new_project

    click_logo_design
    sleep 15
    form_fill_first_page
    sleep 15
    $res = $dbh.query("SELECT * FROM dt_projects")
    assert_equal 1, $res.num_rows, 'records expected in dt_projects table but was'

    $res = $dbh.query("SELECT * FROM projects")
    assert_equal 1, $res.num_rows, 'records expected in projects table but was'

    click $driver[:id => 'from-create-brief']
    wait_for_page_load

    click_standard
    wait_for_page_load

    form_fill_third_page
    sleep 5
    click $driver[:id => 'from-start-contest']

    $wait.until { $driver[:id => "notification-messages"].displayed? }
    assert_true $driver[:xpath => "//div[@id='notification-messages']/div/div"].text.include? "Congratulations"

    browse_to_settings

    profile_asserts

    # add asserts here to check final output
  end

  def test_start_logo_mult_prize
    browse_to_new_project

    click_logo_design
    form_fill_first_page

    click $driver[:id => 'from-create-brief']

    wait_for_page_load

    click_add_additional

    form_fill_mult_prize 'below_minimum'

    #did we get a warning?
    assert_true $driver[:xpath => "//div[contains(@class,'reminder')]/div/span/p"].displayed?

    form_fill_mult_prize 'good'

    # Make sure the warning is gone
    begin
        $driver[:xpath => "//div[contains(@class,'reminder')]/div/span/p"]
        #No exceptions raised => warning still exists
        assert_false true
    rescue Selenium::WebDriver::Error::NoSuchElementError
        # Could not find the element
        # Reminder is gone
        assert_true true
    end

    click $driver[:id => 'from-contest-details']
    wait_for_page_load

    form_fill_third_page
    click $driver[:id => 'from-start-contest']

    $wait.until { $driver[:id => "notification-messages"].displayed? }
    assert_true $driver[:xpath => "//div[@id='notification-messages']/div/div"].text.include? 'Congratulations'

    browse_to_settings

    profile_asserts

    #more asserts?
  end

  def test_start_logo_default
    browse_to_new_project

    click_logo_design
    form_fill_first_page

    click $driver[:id => 'from-create-brief']
    wait_for_page_load

    click_standard
    wait_for_page_load

    form_fill_third_page
    click $driver[:id => 'from-start-contest']

    $wait.until { $driver[:id => "notification-messages"].displayed? }
    assert_true $driver[:xpath => "//div[@id='notification-messages']/div/div"].text.include? "Congratulations"

    browse_to_settings

    profile_asserts

    # add asserts here to check final output
  end

  def test_start_logo_autofill
    browse_to_new_project

    click_logo_design
    form_fill_first_page

    click $driver[:id => 'from-create-brief']
    wait_for_page_load

    click_standard
    wait_for_page_load

    form_fill_third_page 'good autofill'
    click $driver[:id => 'from-start-contest']

    $wait.until { $driver[:id => "notification-messages"].displayed? }
    assert_true $driver[:xpath => "//div[@id='notification-messages']/div/div"].text.include? "Congratulations"

    browse_to_settings

    profile_asserts 'Canada'

    # add asserts here to check final output
  end

  def test_change_project_types
    browse_to_new_project

    click_logo_design
    form_fill_first_page
    click $driver[:class => 'save']
    sleep 1.5

    # Go back to the first page, this time pick packaging design
    browse_to_new_project
    click_print_design
    form_fill_first_page 'print'
    click $driver[:class => 'save']
    sleep 1.5

    click $driver[:id => 'from-create-brief']
    wait_for_page_load
    click $driver[:id => 'features-standard']
    assert_equal '450', $driver[:id => 'prize_1'].attribute('value')

    # Now make sure that when you go back to the same page
    # and click on the same project type, the prize doesn't
    # get reset

    browse_to_new_project

    click_logo_design

    # Go to the next page
    click $driver[:id => 'from-create-brief']
    wait_for_page_load
    click $driver[:id => 'features-standard']
    form_fill_second_page
    second_page_asserts

    browse_to_new_project

    click_logo_design
    # Go to the next page
    click $driver[:id => 'from-create-brief']
    wait_for_page_load
    assert_equal '500', $driver[:id => 'prize_1'].attribute('value')

  end

  def test_user_reg

    browse_to_new_project
    click_logo_design
    form_fill_first_page
    sendKeys $driver[:name => 'email_address'], 'han_solo@mailinator.com'
    click $driver[:id => 'from-create-brief']

    wait_for_page_load

    click_standard
    $wait.until { $driver[:name => 'cardOwner'].displayed? }

    assert_false $driver[:name => 'email_address'].displayed?

  end

  def test_early_reg_default_logo
    browse_to_new_project

    click_logo_design
    form_fill_first_page

    sendKeys $driver[:name => 'email_address'], 'han_solo@mailinator.com'

    click $driver[:id => 'from-create-brief']
    wait_for_page_load

    click_standard
    $wait.until { $driver[:name => 'cardOwner'].displayed? }

    form_fill_third_page 'good Canada'
    click $driver[:id => 'from-start-contest']

    $wait.until { $driver[:id => "notification-messages"].displayed? }
    assert_true $driver[:xpath => "//div[@id='notification-messages']/div/div"].text.include? "Congratulations"

    browse_to_settings

    profile_asserts 'Canada'
  end

  def test_early_reg_bad_input

    browse_to_new_project
    click_logo_design
    form_fill_first_page

    sendKeys $driver[:name => 'email_address'], 'wtf@somedomainthatdoesntexist.com'
    click $driver[:id => 'copyright']
    sleep 1
    assert_true $driver[:name => 'email_address'].attribute('class').include? "notok"

    $driver[:name => 'email_address'].clear
    sendKeys $driver[:name => 'email_address'], 'wtf'
    assert_true $driver[:name => 'email_address'].attribute('class').include? "notok"

    $driver[:name => 'email_address'].clear
    sendKeys $driver[:name => 'email_address'], 'han_solo@mailinator.com'
    click $driver[:id => 'copyright']
    sleep 1
    assert_false $driver[:name => 'email_address'].attribute('class').include? "notok"

  end

  def test_bad_email_address_last_step
    browse_to_new_project

    click_logo_design
    form_fill_first_page

    click $driver[:id => 'from-create-brief']
    wait_for_page_load

    click_standard
    wait_for_page_load

    form_fill_third_page 'good US'
    $driver[:name => 'email_address'].clear
    sendKeys $driver[:name => 'email_address'], 'wtf@somedomainthatdoesntexist.com'
    click $driver[:id => 'from-start-contest']
    sleep 2
    assert_true $driver[:name => 'email_address'].attribute('class').include? "notok"

    $driver[:name => 'email_address'].clear
    sendKeys $driver[:name => 'email_address'], 'wtf'
    click $driver[:id => 'from-start-contest']
    sleep 1
    assert_true $driver[:name => 'email_address'].attribute('class').include? "notok"

    $driver[:name => 'email_address'].clear
    sendKeys $driver[:name => 'email_address'], 'han_solo@mailinator.com'
    click $driver[:id => 'from-start-contest']

    $wait.until { $driver[:id => "notification-messages"].displayed? }
    assert_true $driver[:xpath => "//div[@id='notification-messages']/div/div"].text.include? "Congratulations"

    browse_to_settings

    profile_asserts 'US'

  end

  def test_logo_paypal
    browse_to_new_project

    click_logo_design
    form_fill_first_page

    click $driver[:id => 'from-create-brief']
    wait_for_page_load

    click_budget
    $wait.until { $driver[:name => 'cardOwner'].displayed? }

    click $driver[:id => 'pay-with-paypal']
    form_fill_third_page 'paypal'
    click $driver[:id => 'from-start-contest']

    $wait.until { $driver[:id => "main"].displayed? }
    assert_true $driver[:xpath => "//div[@id='main']/div/p[2]/strong/a"].text.include? "PayPal"
  end

  def test_logo_paypal_autofill
    browse_to_new_project

    click_logo_design
    form_fill_first_page

    click $driver[:id => 'from-create-brief']
    wait_for_page_load

    click_budget
    $wait.until { $driver[:name => 'cardOwner'].displayed? }

    click $driver[:id => 'pay-with-paypal']
    form_fill_third_page 'paypal autofill'
    click $driver[:id => 'from-start-contest']

    $wait.until { $driver[:id => "main"].displayed? }
    assert_true $driver[:xpath => "//div[@id='main']/div/p[2]/strong/a"].text.include? "PayPal"
  end

  def test_register_mid_way
    browse_to_new_project
    click_logo_design
    form_fill_first_page
    click $driver[:class => 'save']
    sleep 1

    browse_to_register
    register_form_fill_hansolo
    wait_for_page_load
    assert_true $driver[:xpath => "//div[@id='dashboard']/div[2]/div[2]/div[2]/table/tbody/tr/td[1]/a"].text.include? "Logo"

    browse_to_new_project
    click $driver[:link_text => 'YES, that\'s awesome!']

    # These assertions make sure the stuff for the first page is still all there
    first_page_asserts
  end

  def test_login_mid_way

    browse_to_register
    register_form_fill_hansolo
    assert_equal 'hansolo', $driver[:xpath => "//div[@id='header']/div[1]/div/div[2]/div[1]/a"].text
    browse_to_logout

    browse_to_new_project
    click_logo_design
    form_fill_first_page
    click $driver[:id => 'from-create-brief']

    browse_to_login
    login_form_fill_hansolo

    assert_true $driver[:xpath => "//div[@id='dashboard']/div[2]/div[2]/div[2]/table/tbody/tr/td[1]/a"].text.include? "Logo"
    browse_to_new_project
    click $driver[:link_text => 'YES, that\'s awesome!']

    # These assertions make sure the stuff for the first page is still all there
    first_page_asserts

  end

  def test_all_styles
    browse_to_new_project
    click_logo_design

    form_fill_first_page 'good all-styles'
    first_page_asserts 'all-styles'

    browse_to_new_project
    click $driver[:link_text => 'YES, that\'s awesome!']

    assert_equal 'true', $driver[:id => 'no-pref'][:checked]
  end
  def wait_for_error
    return $wait.until { e = $driver[:class => 'error']; e if e.displayed? }
  end

  def assert_no_error
    assert_raise(Selenium::WebDriver::Error::NoSuchElementError) {
      $driver[:class => 'error'].displayed?
    }
  end

  def first_page_asserts type = 'regular'
    assert_equal 'Magic/More Magic', $driver[:name => 'organization_name'].attribute('value')
    assert_equal 'As mentioned above, we make magic and more magic.', $driver[:name => 'question_38'].attribute('value')
    assert_equal 'People who like magic and more magic, as opposed to less magic.', $driver[:name => 'question_39'].attribute('value')
    assert_equal 'Im putting shit into question 41', $driver[:name => 'question_41'].attribute('value')
    if !type.include? 'all-styles'
      assert_true $driver[:id => 'style_id_4'].displayed?
    end
  end

  def second_page_asserts
    assert_equal '500', $driver[:id => 'prize_1'].attribute('value')
    assert_equal '350', $driver[:id => 'prize_2'].attribute('value')
    assert_equal 'true', $driver[:id => 'nda'][:checked]
    assert_equal 'true', $driver[:id => 'see'][:checked]
    assert_equal 'true', $driver[:id => 'ps'][:checked]
    assert_equal 'true', $driver[:id => 'ptd'][:checked]
  end

  def profile_asserts type = 'regular'
    assert_equal 'Magic/More Magic', $driver[:name => 'company_name'].attribute('value')
    assert_equal 'Han', $driver[:name => 'first_name'].attribute('value')
    assert_equal 'Solo', $driver[:name => 'last_name'].attribute('value')
    assert_equal '778', $driver[:name => 'area_code'].attribute('value')
    assert_equal '1234567', $driver[:name => 'number'].attribute('value')
    if type.include? 'regular'
      assert_equal '98', $driver[:name => 'country_code'].attribute('value')
      assert_equal 'Bermudian State', $driver[:name => 'state'].attribute('value')
      $driver[:name => 'country_id'].find_elements( :tag_name => 'option' ).find do |option|
        if option.attribute('checked') == 'true'
          assert_equal 'Iran', option.text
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
