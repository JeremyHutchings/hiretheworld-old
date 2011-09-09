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
    $wait = Selenium::WebDriver::Wait.new(:timeout => 5)
  end

  def browse_to_new_project
    $driver.navigate.to $site + "/designtourney/projects/new"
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
    $driver[:class => 'save'].click

    dialog = $driver.switch_to.alert
    assert_equal 'Congratulations! Your contest has been saved.  Remember that without a username you can only retrieve your contest by using the same computer with the same cookies!', dialog.text
    dialog.accept

    browse_to_new_project

    assert_true $driver[:class => 'notification-message-content'].displayed?

    $driver[:link_text => 'Yes'].click

    # These assertions make sure the stuff for the first page is still all there
    first_page_asserts

    # Lets go to the next page
    $driver[:id => 'from-create-brief'].click
    $wait.until { $driver[:id => 'standard'].displayed? }
    
    #play aroun with the budget type
    change_budget_type 'budget'

    browse_to_new_project
    click_logo_design
    $driver[:id => 'from-create-brief'].click

    $wait.until { $driver[:id => 'standard'].displayed? }
    
    #Is budget still checked?
    assert_equal 'true', $driver[:id => 'budget'][:checked]

    #change the prize, maybe even add another one. Oh also, change the budget type to standard
    change_budget_type 'standard'

    form_fill_second_page
        
    second_page_asserts

    #Sweet, now let's go back and start over and make sure the prizes are still there.
    browse_to_new_project
    $driver[:link_text => 'Yes'].click
    
    #OK cool the prizes are there, let's go back a step and make sure the 
    #previous fields are still there

    $driver[:id => 'tab2'].click

    first_page_asserts

    # Now click on the tab that takes you to the third page, 
    # and check again that the asserts exist
    $driver[:id => 'tab3'].click

    second_page_asserts

  end

  def test_bad_inputs 
    browse_to_new_project

    click_logo_design

    # error displayed?
    $driver[:id=> 'from-create-brief'].click
    assert_true $driver[:class => 'error'].displayed?

    # make sure we can still fill in the form after there's been an error
    form_fill_first_page 
    first_page_asserts

    # Try to exceed limits on the fields
    form_fill_exceed_limits
    assert_false $driver[:class => 'error'].displayed?

    # do stuff here to break the create brief form, either by exceeding text limit or by writing nothing and clicking 'continue'
  end

  def test_dtp2p_logo_default_success
    browse_to_new_project

    click_logo_design
    new_project_form_fill_magic_more_magic

    $driver[:id => 'from-create-brief'].click
    assert_no_error
    $wait.until { $driver[:id => 'standard'].displayed? }

    $driver[:id => 'from-contest-details'].click
    $wait.until { $driver[:name => 'cardOwner'].displayed? }

    new_credit_card_form_fill_han_solo

    # add asserts here to check final output
  end

  def test_dtp2p_logo_bad_contest_details
    browse_to_new_project

    click_logo_design
    new_project_form_fill_magic_more_magic

    $driver[:id => 'from-create-brief'].click
    $wait.until { $driver[:id => 'standard'].displayed? }

    # do stuff here to break contest_details forms. ideas:
    # - non-numeric prizes
    # - 2nd prize > 1st prize
    # - empty in-between prizes
    # - ridiculous number of prizes

    $driver[:id => 'from-contest-details'].click
    $wait.until { $driver[:name => 'cardOwner'].displayed? }

    new_credit_card_form_fill_han_solo
    $driver[:id => 'from-start-contest'].click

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
  end

end
