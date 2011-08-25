require "rubygems"
gem "test-unit"
require "test/unit"
require "selenium-webdriver"
require "mysql"
# include yaml and erb to parse the database configuration file.  We have to go into the db to assert things there
require "yaml"
require "erb"
# require all the helper files, but...
Dir[File.dirname(__FILE__) + '/helpers/*.rb'].each {|file| require file }
# ... include only the ones you will use.  Helper helper y'alls
include SetupTeardownHelper
include MainButtonHelper
include FormFillHelper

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

    $res = $dbh.query("SELECT * FROM users")
    assert_equal 0, $res.num_rows, 'records expected in users table but was'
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

  def test_dt_p2p_save_for_later
    browse_to_new_project

    $driver[:class => 'logo-design'].click
    $wait.until { $driver[:name => 'organization_name'].displayed? }
    new_project_form_fill_magic_more_magic
    $driver[:class => 'save'].click

    dialog = $driver.switch_to.alert
    assert_equal 'Congratulations! Your contest has been saved.  Remember that without a username you can only retrieve your contest by using the same computer with the same cookies!', dialog.text
    dialog.accept

    browse_to_new_project

    assert_true $driver[:class => 'notification-message-content'].displayed?

    $driver[:link_text => 'Yes'].click

    assert_equal 'Magic/More Magic', $driver[:name => 'organization_name'].attribute('value')
    assert_equal 'Obviously, we make magic and more magic.', $driver[:name => 'organization_description'].attribute('value')
    assert_equal 'As mentioned above, we make magic and more magic.', $driver[:name => 'question_38'].attribute('value')
    assert_equal 'People who like magic and more magic, as opposed to less magic.', $driver[:name => 'question_39'].attribute('value')
  end

  def wait_for_error
    return $wait.until { e = $driver[:class => 'error']; e if e.displayed? }
  end
end
