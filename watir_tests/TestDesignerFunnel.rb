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

  def browse_to_register
    load_link($timeout_length){ $b.goto $site + "/users/signup" }
  end

  def browse_to_profile
    load_link($timeout_length){ $b.goto $site + "/profile" }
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

  def test_designer_funnel
    browse_to_register
    register_form_fill_hansolo 'freelancer'

    fill_input $b.form(:id, 'create-profile-form').text_field(:name, 'about'), 'I am writing about myself in this box because no one else cares but this box. This box is now my best friend'

    auto_complete 'skills', 'Logo Design'
    auto_complete 'skills', 'Web Design'
    auto_complete 'skills', 'Print Design'

    $b.driver[:id => 'submit-button'].click
    assert $b.text.include? 'Your profile is saved. Now, pick a project you would like to participate in'

    browse_to_profile
    assert $b.text.include? 'I am writing about myself in this box because no one else cares but this box. This box is now my bes'
    assert $b.text.include? 'Logo Design'
    assert $b.text.include? 'Web Design'
    assert $b.text.include? 'Print Design'
  end

end
