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
    #assert_equal 'You are creating a: Logo Design Contest', $driver[:id, 'design-type'].text

    $b.text_field(:name, 'organization_name').set('Magic/More Magic')
    $b.driver[:id => 'signup-link'].click
    register_new_user
    sleep 0.5 # Give ajax call time to start
    wait_for_jquery

    form_fill_first_page
    sleep 0.5 # Give ajax call time to start
    wait_for_jquery

    $b.driver[:id => 'edit-name'].click
    $b.text_field(:name, 'name').set('Wicked Logo Design for a Magical Company')
    $b.driver[:id => 'save-name'].click

    $b.driver[:id => 'edit-privacy'].click
    $b.driver[:id => 'standard-package'].click
    sleep 1 #wait for animation

    $b.driver[:id => 'pay-with-cc'].click
    sleep 1 #wait for animation

    assert_equal 'Han Solo', $b.text_field(:name, 'cardOwner').value

    form_fill_credit_card
    sleep 0.5 # Give ajax call time to start
    wait_for_jquery

    assert_contest_started

    browse_to_settings
    profile_asserts
  end
  #   $b.link(:class, 'save').click
  #   wait_for_jquery

  #   assert_true $b.div(:id, 'fallr').visible?

  #   browse_to_new_project

  #   $b.div(:id, 'fallr').wait_until_present
  #   wait_for_jquery
  #   $b.link(:id, 'fallr-button-yes').click
  #   $b.div(:id, 'fallr-overlay').wait_while_present

  #   # These assertions make sure the stuff for the first page is still all there
  #   first_page_asserts

  #   # Lets go to the next page
  #   $b.link(:id, 'from-create-brief').click
  #   wait_for_jquery

  #   $b.link(:id, 'features-standard').click
  #   form_fill_second_page
  #   sleep 0.1 # Give ajax call time to start
  #   wait_for_jquery

  #   browse_to_new_project

  #   $b.div(:id, 'fallr').wait_until_present
  #   $b.wait_until{ $b.execute_script('return $(\'#fallr-wrapper\').is(\':animated\')') == false }
  #   sleep 0.5
  #   $b.link(:id, 'fallr-button-yes').click
  #   $b.div(:id, 'fallr-overlay').wait_while_present

  #   #Are the options still checked?
  #   second_page_asserts
  # end

  # def test_bad_inputs_first_page
  #   browse_to_new_project

  #   click_logo_design

  #   # error displayed?
  #   $b.link(:id, 'from-create-brief').click
  #   assert_true $b.text_field(:id, 'organization_name').class_name.include? "notok"
  #   assert_true $b.text_field(:id, '38').class_name.include? "notok"
  #   assert_true $b.text_field(:id, '39').class_name.include? "notok"

  #   # make sure we can still fill in the form after there's been an error
  #   form_fill_first_page
  #   first_page_asserts

  #   # Try to exceed limits on the fields
  #   form_fill_first_page 'long'
  #   assert_false $b.text_field(:id, 'organization_name').class_name.include? "notok"
  #   assert_false $b.text_field(:id, '38').class_name.include? "notok"
  #   assert_false $b.text_field(:id, '39').class_name.include? "notok"
  # end
  # def test_bad_inputs_second_page
  #   browse_to_new_project

  #   click_logo_design

  #   form_fill_first_page
  #   first_page_asserts
  #   # Go to the next page
  #   $b.link(:id, 'from-create-brief').click
  #   wait_for_jquery

  #   $b.link(:id, 'features-standard').click

  #   # Ok now put some sane data in
  #   form_fill_second_page

  #   form_fill_second_page 'below_minimum'
  # end

  # def test_bad_inputs_third_page
  #   browse_to_new_project

  #   click_logo_design

  #   form_fill_first_page
  #   first_page_asserts

  #   # Go to the next page
  #   $b.link(:id, 'from-create-brief').click
  #   wait_for_jquery
  #   $b.link(:id, 'features-standard').click
  #   wait_for_jquery
  #   form_fill_second_page
  #   second_page_asserts

  #   # and go to the third page
  #   $b.link(:id, 'from-contest-details').click
  #   wait_for_jquery
  #   # Blank info
  #   $b.link(:id, 'form-start-contest').click
  #   assert_true $b.text_field(:name, 'cardOwner').class_name.include? "notok"
  #   assert_true $b.text_field(:name, 'cardNumber').class_name.include? "notok"
  #   assert_true $b.text_field(:name, 'CVDNumber').class_name.include? "notok"
  #   assert_true $b.text_field(:name, 'area_code').class_name.include? "notok"
  #   assert_true $b.text_field(:name, 'number').class_name.include? "notok"
  #   assert_true $b.text_field(:name, 'email_address').class_name.include? "notok"

  #   form_fill_third_page 'bad_name'
  #   $b.link(:id, 'form-start-contest').click

  #   #assert_true $b.text_field(:name, 'name').class_name.include? "notok"
  #   #assert_true $b.text_field(:name, 'public_description').class_name.include? "notok"
  #   assert_true $b.text_field(:name, 'cardNumber').class_name.include? "notok"
  #   assert_true $b.text_field(:name, 'CVDNumber').class_name.include? "notok"
  #   assert_true $b.text_field(:name, 'area_code').class_name.include? "notok"
  #   assert_true $b.text_field(:name, 'number').class_name.include? "notok"
  #   assert_true $b.text_field(:name, 'promo_code').class_name.include? "notok"
  #   assert_true $b.text_field(:name, 'email_address').class_name.include? "notok"
  # end

  # def test_delayed_save
  #   browse_to_new_project

  #   click_logo_design
  #   form_fill_first_page
  #   sleep 5
  #   $res = $dbh.query("SELECT * FROM dt_projects")
  #   assert_equal 1, $res.num_rows, 'records expected in dt_projects table but was'

  #   $res = $dbh.query("SELECT * FROM projects")
  #   assert_equal 1, $res.num_rows, 'records expected in projects table but was'

  #   $b.link(:id, 'from-create-brief').click
  #   wait_for_jquery

  #   click_standard
  #   wait_for_jquery

  #   form_fill_third_page
  #   $b.link(:id, 'form-start-contest').click
  #   wait_for_jquery

  #   assert $b.text.include? 'Congratulations'

  #   browse_to_settings

  #   profile_asserts

  #   # add asserts here to check final output
  # end

  # def test_start_logo_mult_prize
  #   browse_to_new_project

  #   click_logo_design
  #   form_fill_first_page

  #   $b.link(:id, 'from-create-brief').click

  #   wait_for_jquery

  #   click_add_additional

  #   form_fill_mult_prize 'below_minimum'
  #   $b.div(:class, 'reminder').wait_until_present
  #   #did we get a warning?
  #   assert_true $b.div(:class, 'reminder').visible?

  #   form_fill_mult_prize 'good'

  #   # Make sure the warning is gone
  #   assert_false $b.div(:class, 'reminder').exists?

  #   $b.link(:id, 'from-contest-details').click
  #   wait_for_jquery

  #   form_fill_third_page
  #   $b.link(:id, 'form-start-contest').click
  #   wait_for_jquery

  #   assert $b.text.include? 'Congratulations'

  #   browse_to_settings

  #   profile_asserts

  #   #more asserts?
  # end

  # def test_start_logo_default
  #   browse_to_new_project

  #   click_logo_design
  #   form_fill_first_page

  #   $b.link(:id, 'from-create-brief').click
  #   wait_for_jquery

  #   click_standard
  #   wait_for_jquery

  #   form_fill_third_page
  #   $b.link(:id, 'form-start-contest').click
  #   wait_for_jquery

  #   assert $b.text.include? 'Congratulations'

  #   browse_to_settings

  #   profile_asserts

  #   # add asserts here to check final output
  # end

  # def test_start_logo_autofill
  #   browse_to_new_project

  #   click_logo_design
  #   form_fill_first_page

  #   $b.link(:id, 'from-create-brief').click
  #   wait_for_jquery

  #   click_standard
  #   wait_for_jquery

  #   form_fill_third_page 'good autofill'
  #   $b.link(:id, 'form-start-contest').click
  #   wait_for_jquery

  #   assert $b.text.include? 'Congratulations'

  #   browse_to_settings

  #   profile_asserts 'Canada'

  #   # add asserts here to check final output
  # end

  # def test_change_project_types
  #   browse_to_new_project

  #   click_logo_design
  #   form_fill_first_page
  #   $b.link(:class, 'save').click
  #   wait_for_jquery

  #   # Go back to the first page, this time pick packaging design
  #   browse_to_new_project

  #   $b.div(:id, 'fallr').wait_until_present
  #   $b.wait_until{ $b.execute_script('return $(\'#fallr-wrapper\').is(\':animated\')') == false }
  #   sleep 0.5
  #   $b.link(:id, 'fallr-button-no').click
  #   $b.div(:id, 'fallr-overlay').wait_while_present

  #   click_print_design
  #   form_fill_first_page 'print'
  #   $b.link(:class, 'save').click
  #   wait_for_jquery

  #   $b.div(:id, 'fallr').wait_until_present
  #   $b.wait_until{ $b.execute_script('return $(\'#fallr-wrapper\').is(\':animated\')') == false }
  #   sleep 0.5
  #   $b.link(:id, 'fallr-button-button1').click
  #   $b.div(:id, 'fallr-overlay').wait_while_present

  #   $b.link(:id, 'from-create-brief').click
  #   wait_for_jquery
  #   $b.link(:id, 'features-standard').click
  #   assert_equal '450', $b.execute_script("return $('#prize_1').find('input').val()")

  #   # Now make sure that when you go back to the same page
  #   # and click on the same project type, the prize doesn't
  #   # get reset

  #   browse_to_new_project

  #   $b.div(:id, 'fallr').wait_until_present
  #   $b.wait_until{ $b.execute_script('return $(\'#fallr-wrapper\').is(\':animated\')') == false }
  #   sleep 0.5
  #   $b.link(:id, 'fallr-button-yes').click
  #   $b.div(:id, 'fallr-overlay').wait_while_present

  #   # Go to the next page
  #   $b.link(:id, 'features-standard').click
  #   form_fill_second_page
  #   second_page_asserts
  #   wait_for_jquery

  #   browse_to_new_project

  #   $b.div(:id, 'fallr').wait_until_present
  #   $b.wait_until{ $b.execute_script('return $(\'#fallr-wrapper\').is(\':animated\')') == false }
  #   sleep 0.5
  #   $b.link(:id, 'fallr-button-yes').click
  #   $b.div(:id, 'fallr-overlay').wait_while_present

  #   assert_equal '800', $b.execute_script("return $('#prize_1').find('input').val()")

  # end

  # def test_user_reg

  #   browse_to_new_project
  #   click_logo_design
  #   form_fill_first_page
  #   $b.text_field(:name, 'email_address').set('han_solo@mailinator.com')
  #   $b.link(:id, 'from-create-brief').click
  #   wait_for_jquery

  #   click_standard
  #   wait_for_jquery

  #   assert_false $b.text_field(:name, 'email_address').exists?

  # end

  # def test_early_reg_default_logo
  #   browse_to_new_project

  #   click_logo_design
  #   form_fill_first_page

  #   $b.text_field(:name, 'email_address').set('han_solo@mailinator.com')

  #   $b.link(:id, 'from-create-brief').click
  #   wait_for_jquery

  #   click_standard
  #   wait_for_jquery

  #   form_fill_third_page 'good Canada'
  #   wait_for_jquery

  #   $b.link(:id, 'ok-promo').click
  #   wait_for_jquery

  #   $b.link(:id, 'form-start-contest').click
  #   wait_for_jquery

  #   assert $b.text.include? 'Congratulations'

  #   browse_to_settings

  #   profile_asserts 'Canada'
  # end

  # def test_early_reg_bad_input

  #   browse_to_new_project
  #   click_logo_design
  #   form_fill_first_page

  #   $b.text_field(:name, 'email_address').set('wtf@somedomainthatdoesntexist.com')
  #   $b.div(:id, 'copyright').click
  #   $b.wait_until{ $b.text_field(:name, 'email_address').class_name.include? "notok" }
  #   assert_true $b.text_field(:name, 'email_address').class_name.include? "notok"

  #   $b.text_field(:name, 'email_address').set('wtf')
  #   $b.div(:id, 'copyright').click
  #   $b.wait_until{ $b.text_field(:name, 'email_address').class_name.include? "notok" }
  #   assert_true $b.text_field(:name, 'email_address').class_name.include? "notok"

  #   $b.text_field(:name, 'email_address').set('han_solo@mailinator.com')
  #   $b.wait_until{ ($b.text_field(:name, 'email_address').class_name.include? "notok") == false }
  #   assert_false $b.text_field(:name, 'email_address').class_name.include? "notok"

  # end

  # def test_bad_email_address_last_step
  #   browse_to_new_project

  #   click_logo_design
  #   form_fill_first_page

  #   $b.link(:id, 'from-create-brief').click
  #   wait_for_jquery

  #   click_standard
  #   wait_for_jquery

  #   form_fill_third_page 'good US'
  #   $b.text_field(:name, 'email_address').set('wtf@somedomainthatdoesntexist.com')
  #   $b.link(:id, 'form-start-contest').click
  #   wait_for_jquery
  #   assert_true $b.text_field(:name, 'email_address').class_name.include? "notok"

  #   $b.text_field(:name, 'email_address').set('wtf')
  #   $b.link(:id, 'form-start-contest').click
  #   wait_for_jquery
  #   assert_true $b.text_field(:name, 'email_address').class_name.include? "notok"

  #   $b.text_field(:name, 'email_address').set('han_solo@mailinator.com')
  #   $b.link(:id, 'form-start-contest').click
  #   wait_for_jquery

  #   assert $b.text.include? 'Congratulations'
  #   browse_to_settings

  #   profile_asserts 'US'

  # end

  # def test_logo_paypal
  #   browse_to_new_project

  #   click_logo_design
  #   form_fill_first_page

  #   $b.link(:id, 'from-create-brief').click
  #   wait_for_jquery

  #   click_budget
  #   wait_for_jquery

  #   $b.radio(:id, 'pay-with-paypal').set
  #   form_fill_third_page 'paypal'
  #   $b.link(:id, 'form-start-contest').click

  #   wait_for_jquery
  #   $b.wait_until {$b.text.include? "PayPal"} # Hack wait for the Paypal page to load
  #   assert_true $b.text.include? "PayPal"
  # end

  # def test_logo_paypal_autofill
  #   browse_to_new_project

  #   click_logo_design
  #   form_fill_first_page

  #   $b.link(:id, 'from-create-brief').click
  #   wait_for_jquery

  #   click_budget
  #   wait_for_jquery

  #   $b.radio(:id, 'pay-with-paypal').set
  #   form_fill_third_page 'paypal autofill'
  #   $b.link(:id, 'form-start-contest').click

  #   wait_for_jquery
  #   $b.wait_until {$b.text.include? "PayPal"} # Hack wait for the Paypal page to load
  #   assert_true $b.text.include? "PayPal"
  # end

  # def test_register_mid_way
  #   browse_to_new_project
  #   click_logo_design
  #   form_fill_first_page
  #   $b.link(:class, 'save').click
  #   wait_for_jquery

  #   browse_to_register
  #   register_form_fill_hansolo
  #   wait_for_jquery
  #   assert_true $b.link(:xpath, "//div[@id='dashboard']/div[2]/div[2]/div[2]/table/tbody/tr/td[1]/a").text.include? "Logo"

  #   browse_to_new_project
  #   $b.div(:id, 'fallr').wait_until_present
  #   $b.wait_until{ $b.execute_script('return $(\'#fallr-wrapper\').is(\':animated\')') == false }
  #   sleep 0.5
  #   $b.link(:id, 'fallr-button-yes').click
  #   $b.div(:id, 'fallr-overlay').wait_while_present

  #   # These assertions make sure the stuff for the first page is still all there
  #   first_page_asserts
  # end

  # def test_login_mid_way

  #   browse_to_register
  #   register_form_fill_hansolo
  #   assert_equal 'hansolo', $b.div(:id, "header").link(:class, 'user').text
  #   browse_to_logout

  #   browse_to_new_project
  #   click_logo_design
  #   form_fill_first_page
  #   $b.link(:id, 'from-create-brief').click
  #   wait_for_jquery

  #   browse_to_login
  #   login_form_fill_hansolo

  #   assert_true $b.link(:xpath, "//div[@id='dashboard']/div[2]/div[2]/div[2]/table/tbody/tr/td[1]/a").text.include? "Logo"
  #   browse_to_new_project

  #   $b.div(:id, 'fallr').wait_until_present
  #   $b.wait_until{ $b.execute_script('return $(\'#fallr-wrapper\').is(\':animated\')') == false }
  #   sleep 0.5
  #   $b.link(:id, 'fallr-button-yes').click
  #   $b.div(:id, 'fallr-overlay').wait_while_present
  #   $b.link(:id, 'tab2').click
  #   # These assertions make sure the stuff for the first page is still all there
  #   first_page_asserts

  # end

  # def test_all_styles
  #   browse_to_new_project
  #   click_logo_design

  #   form_fill_first_page 'good all-styles'
  #   first_page_asserts 'all-styles'

  #   browse_to_new_project
  #   $b.div(:id, 'fallr').wait_until_present
  #   $b.wait_until{ $b.execute_script('return $(\'#fallr-wrapper\').is(\':animated\')') == false }
  #   sleep 0.5
  #   $b.link(:id, 'fallr-button-yes').click
  #   $b.div(:id, 'fallr-overlay').wait_while_present
  #   $b.link(:id, 'tab2').click

  #   assert_true $b.radio(:id, 'no-pref').set?
  # end

  # def first_page_asserts type = 'regular'
  #   assert_equal 'Magic/More Magic', $b.text_field(:name, 'organization_name').value
  #   assert_equal 'As mentioned above, we make magic and more magic.', $b.text_field(:name, 'question_38').value
  #   assert_equal 'People who like magic and more magic, as opposed to less magic.', $b.text_field(:name,'question_39').value
  #   assert_equal 'Im putting shit into question 41', $b.text_field(:name,'question_41').value

  #   assert_true multiselect_selected 'industries', 'Beer'
  #   assert_true multiselect_selected 'industries', 'Baby Care'
  #   assert_true multiselect_selected 'industries', 'Magic'

  #   if !type.include? 'all-styles'
  #     assert_true $b.checkbox(:id,'style_id_4').checked?
  #   end
  # end

  # def second_page_asserts
  #   assert_equal '800', $b.execute_script("return $('#prize_1').find('input').val()")
  #   assert_equal '375', $b.execute_script("return $('#prize_2').find('input').val()")
  #   assert_true $b.execute_script("return $('input[id=\"nda\"]').prop('checked') == true")
  #   assert_true $b.execute_script("return $('input[id=\"see\"]').prop('checked') == true")
  #   assert_true $b.execute_script("return $('input[id=\"ps\"]').prop('checked') == true")
  #   assert_true $b.execute_script("return $('input[id=\"ptd\"]').prop('checked') == true")
  # end

  def profile_asserts type = 'regular'
    assert_equal 'Han', $b.text_field(:name,'first_name').value
    assert_equal 'Solo', $b.text_field(:name,'last_name').value
    assert_equal '1', $b.text_field(:name,'country_code').value
    assert_equal '123', $b.text_field(:name,'area_code').value
    assert_equal '45678', $b.text_field(:name,'number').value
    if type.include? 'regular'
      assert_equal 'Bermudian State', $b.text_field(:name,'state').value
      assert_equal 'Iran', $b.select_list(:name,'country_id').selected_options[0].text
    elsif type.include? 'Canada'
      assert_equal 'Canada', $b.select_list(:name,'country_id').selected_options[0].text
      assert_equal 'British Columbia', $b.select_list(:name,'state').selected_options[0].text
    elsif type.include? 'US'
      assert_equal 'United States', $b.select_list(:name,'country_id').selected_options[0].text
      assert_equal 'California', $b.select_list(:name,'state').selected_options[0].text
    end
  end

  def assert_contest_started
    $b.driver[:id => 'brief-button'].click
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

  end

end
