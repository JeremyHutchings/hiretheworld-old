
module SetupTeardownHelper

  def prime_database

    db = YAML.load(ERB.new(File.read(File.dirname(__FILE__) + "/../config/database.yml")).result)
    db_host     = db['local_test']['host']
    db_username = db['local_test']['username']
    db_password = db['local_test']['password']
    db_database = db['local_test']['database']
    $dbh = Mysql.real_connect(db_host, db_username, db_password, db_database)
    directorylist = %x[echo 'SET FOREIGN_KEY_CHECKS=0; call selenium_truncate; SET FOREIGN_KEY_CHECKS=1;' | mysql -uroot htw_test]
  end

  def make_browser
    $site = 'http://test.localhost' if $site.nil?
    $browser = :firefox if $browser.nil?
    $driver = Selenium::WebDriver.for $browser
    #$driver = Selenium::WebDriver.for :chrome
    $driver.manage.timeouts.implicit_wait = 3 # if element isn't ready in 3s, it's too slow and something's gone wrong
    $driver.get $site
  end

end
