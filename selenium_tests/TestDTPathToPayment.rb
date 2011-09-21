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

  # This function goes through the two pages of brief ( steps 2 and 3 )
  # and checks to make sure the values that are being put in are saved
  # When the user comes back to this page

  def test_save_for_later 
    browse_to_new_project

    click_logo_design
    #assert_equal 'You are creating a: Logo Design Contest', $driver[:id => 'design-type'].text

    form_fill_first_page 
    click $driver[:class => 'save']

    dialog = $driver.switch_to.alert
    assert_equal 'Congratulations! Your contest has been saved.  Remember that without a username you can only retrieve your contest by using the same computer with the same cookies!', dialog.text
    dialog.accept

    browse_to_new_project

    assert_true $driver[:class => 'notification-message-content'].displayed?

    click $driver[:link_text => 'Yes']

    # These assertions make sure the stuff for the first page is still all there
    first_page_asserts

    # Lets go to the next page
    click $driver[:id => 'from-create-brief']
    $wait.until { $driver[:id => 'standard'].displayed? }
    
    #play aroun with the budget type
    change_budget_type 'budget'

    browse_to_new_project
    click_logo_design
    click $driver[:id => 'from-create-brief']

    $wait.until { $driver[:id => 'standard'].displayed? }
    
    #Is budget still checked?
    assert_equal 'true', $driver[:id => 'budget'][:checked]

    #change the prize, maybe even add another one. Oh also, change the budget type to standard
    change_budget_type 'standard'

    form_fill_second_page
        
    second_page_asserts

    #Sweet, now let's go back and start over and make sure the prizes are still there.
    browse_to_new_project
    click $driver[:link_text => 'Yes']
    
    #OK cool the prizes are there, let's go back a step and make sure the 
    #previous fields are still there

    click $driver[:id => 'tab2']

    first_page_asserts

    # Now click on the tab that takes you to the third page, 
    # and check again that the asserts exist
    click $driver[:id => 'tab3']

    second_page_asserts

  end

  def test_bad_inputs_first_page 
    browse_to_new_project

    click_logo_design

    # error displayed?
    click $driver[:id=> 'from-create-brief']
    assert_true $driver[:class => 'error'].displayed?

    # make sure we can still fill in the form after there's been an error
    form_fill_first_page 
    first_page_asserts

    # Try to exceed limits on the fields
    form_fill_first_page 'long'
    assert_false $driver[:class => 'error'].displayed?
  end
  def test_bad_inputs_second_page
    browse_to_new_project

    click_logo_design

    form_fill_first_page 
    first_page_asserts
    # Go to the next page
    click $driver[:id => 'from-create-brief']
    sleep 1
    $wait.until { $driver[:id => 'standard'].displayed? }

    form_fill_second_page 'non_numeric'
    assert_true $driver[:id => 'prize_1'].attribute('class').include? "error"
    
    # Ok now put some sane data in 
    form_fill_second_page

    form_fill_second_page 'below_minimum'
    assert_true $driver[:id => 'prize_1'].attribute('class').include? "error"
  end

  def test_bad_inputs_third_page
    browse_to_new_project

    click_logo_design

    form_fill_first_page 
    first_page_asserts

    # Go to the next page
    click $driver[:id => 'from-create-brief']
    $wait.until { $driver[:id => 'standard'].displayed? }
    form_fill_second_page
    second_page_asserts

    # and go to the third page
    click $driver[:id => 'from-contest-details']
    $wait.until { $driver[:name => 'cardOwner'].displayed? }
    
    # Blank info
    click $driver[:id => 'from-start-contest']
    assert_true $driver[:class => 'error'].displayed?

    #back home and start over ...
    browse_to_new_project
    click $driver[:link_text => 'Yes']

    form_fill_third_page 'bad_name'
    click $driver[:id => 'from-start-contest']

    assert_true $driver[:name => 'name'].attribute('class').include? "error"
    assert_true $driver[:name => 'public_description'].attribute('class').include? "error"
    assert_true $driver[:name => 'cardNumber'].attribute('class').include? "error"
    assert_true $driver[:name => 'CVDNumber'].attribute('class').include? "error"
    assert_true $driver[:name => 'phone'].attribute('class').include? "error"
    assert_true $driver[:name => 'promo_code'].attribute('class').include? "error"
    assert_true $driver[:name => 'email'].attribute('class').include? "error"
  end

  def test_start_logo_default
    browse_to_new_project

    click_logo_design
    form_fill_first_page 

    click $driver[:id => 'from-create-brief']
    $wait.until { $driver[:id => 'standard'].displayed? }

    click $driver[:id => 'from-contest-details']
    $wait.until { $driver[:name => 'cardOwner'].displayed? }

    form_fill_third_page
    click $driver[:id => 'from-start-contest']

    $wait.until { $driver[:id => "notification-message-container"].displayed? }
    assert_true $driver[:xpath => "//div[@id='notification-message-container']/div/div"].text.include? "Congratulations"

    # add asserts here to check final output
  end

  def test_change_project_types
    browse_to_new_project

    click_logo_design
    form_fill_first_page 
    
    # Go back to the first page, this time pick packaging design 
    browse_to_new_project
    click_print_design
    form_fill_first_page 'print'

    click $driver[:id => 'from-create-brief']
    $wait.until { $driver[:id => 'standard'].displayed? }
    assert_equal '525', $driver[:id => 'prize_1'].attribute('value')

    # Now make sure that when you go back to the same page
    # and click on the same project type, the prize doesn't 
    # get reset

    browse_to_new_project

    click_logo_design

    # Go to the next page
    click $driver[:id => 'from-create-brief']
    $wait.until { $driver[:id => 'standard'].displayed? }
    form_fill_second_page
    second_page_asserts

    browse_to_new_project

    click_logo_design
    # Go to the next page
    click $driver[:id => 'from-create-brief']
    $wait.until { $driver[:id => 'standard'].displayed? }
    assert_equal '500', $driver[:id => 'prize_1'].attribute('value') 

  end

  def test_user_reg

    browse_to_new_project
    click_logo_design
    form_fill_first_page
    sendKeys $driver[:name => 'email_address'], 'han_solo@mailinator.com'
    click $driver[:id => 'from-create-brief']

    $wait.until { $driver[:id => 'standard'].displayed? }
    click $driver[:id => 'from-contest-details']
    $wait.until { $driver[:name => 'cardOwner'].displayed? }

    assert_false $driver[:name => 'email'].displayed?
    
  end

  def test_early_reg_default_logo
    browse_to_new_project

    click_logo_design
    form_fill_first_page 

    sendKeys $driver[:name => 'email_address'], 'han_solo@mailinator.com'

    click $driver[:id => 'from-create-brief']
    $wait.until { $driver[:id => 'from-contest-details'].displayed? }

    click $driver[:id => 'from-contest-details']
    $wait.until { $driver[:name => 'cardOwner'].displayed? }

    form_fill_third_page
    click $driver[:id => 'from-start-contest']

    $wait.until { $driver[:id => "notification-message-container"].displayed? }
    assert_true $driver[:xpath => "//div[@id='notification-message-container']/div/div"].text.include? "Congratulations"
  end

  def test_early_reg_bad_input

    browse_to_new_project
    click_logo_design
    form_fill_first_page

    sendKeys $driver[:name => 'email_address'], 'wtf@somedomainthatdoesntexist.com'
    click $driver[:id => 'copyright']
    sleep 1
    assert_true $driver[:name => 'email_address'].attribute('class').include? "error"

    $driver[:name => 'email_address'].clear
    sendKeys $driver[:name => 'email_address'], 'wtf'
    assert_true $driver[:name => 'email_address'].attribute('class').include? "error"
    
    $driver[:name => 'email_address'].clear
    sendKeys $driver[:name => 'email_address'], 'han_solo@mailinator.com'
    assert_false $driver[:name => 'email_address'].attribute('class').include? "error"

  end

  def test_bad_email_last_step
    browse_to_new_project

    click_logo_design
    form_fill_first_page 

    click $driver[:id => 'from-create-brief']
    $wait.until { $driver[:id => 'standard'].displayed? }

    click $driver[:id => 'from-contest-details']
    $wait.until { $driver[:name => 'cardOwner'].displayed? }

    form_fill_third_page
    $driver[:name => 'email'].clear
    sendKeys $driver[:name => 'email'], 'wtf@somedomainthatdoesntexist.com'
    click $driver[:id => 'from-start-contest']
    sleep 2 
    assert_true $driver[:name => 'email'].attribute('class').include? "error"

    $driver[:name => 'email'].clear
    sendKeys $driver[:name => 'email'], 'wtf'
    click $driver[:id => 'from-start-contest']
    sleep 1
    assert_true $driver[:name => 'email'].attribute('class').include? "error"
    
    $driver[:name => 'email'].clear
    sendKeys $driver[:name => 'email'], 'han_solo@mailinator.com'
    click $driver[:id => 'from-start-contest']

    $wait.until { $driver[:id => "notification-message-container"].displayed? }
    assert_true $driver[:xpath => "//div[@id='notification-message-container']/div/div"].text.include? "Congratulations"

  end

  def test_logo_paypal
    browse_to_new_project

    click_logo_design
    form_fill_first_page 

    click $driver[:id => 'from-create-brief']
    $wait.until { $driver[:id => 'standard'].displayed? }

    click $driver[:id => 'from-contest-details']
    $wait.until { $driver[:name => 'cardOwner'].displayed? }
    
    click $driver[:id => 'pay-with-paypal']
    form_fill_third_page 'paypal'
    click $driver[:id => 'from-start-contest']

    $wait.until { $driver[:id => "main"].displayed? }
    assert_true $driver[:xpath => "//div[@id='main']/div/p[2]/strong/a"].text.include? "PayPal"  
  end

  def test_register_mid_way
    browse_to_new_project
    click_logo_design
    form_fill_first_page

    browse_to_register
    register_form_fill_hansolo
    wait_for_page_load
    assert_true $driver[:xpath => "//div[@id='dashboard']/div[1]/div[3]/div[2]/p[1]/a[1]"].text.include? "Logo Design"

    browse_to_new_project
    click $driver[:link_text => 'Yes']

    # These assertions make sure the stuff for the first page is still all there
    first_page_asserts
  end

  def test_login_mid_way

    browse_to_register
    register_form_fill_hansolo
    assert_equal 'hansolo', $driver[:xpath => "//ul[@id='navRight']/li[4]/a"].text
    browse_to_logout
     
    browse_to_new_project
    click_logo_design
    form_fill_first_page

    browse_to_login 
    login_form_fill_hansolo

    assert_true $driver[:xpath => "//div[@id='dashboard']/div[1]/div[3]/div[2]/p[1]/a[1]"].text.include? "Logo Design"
    browse_to_new_project
    click $driver[:link_text => 'Yes']

    # These assertions make sure the stuff for the first page is still all there
    first_page_asserts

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
