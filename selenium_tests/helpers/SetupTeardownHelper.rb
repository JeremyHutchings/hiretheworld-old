
module SetupTeardownHelper

  def prime_database
    `ruby #{File.dirname(__FILE__)}/DBCleanLocal.rb`

    db = YAML.load(ERB.new(File.read(File.dirname(__FILE__) + "/../config/database.yml")).result)
    db_host     = db['local']['host']
    db_username = db['local']['username']
    db_password = db['local']['password']
    db_database = db['local']['database']
    $dbh = Mysql.real_connect(db_host, db_username, db_password, db_database) if $dbh.nil?
  end

  def make_browser
    $site = 'http://localhost' if $site.nil?
    $browser = :firefox if $browser.nil?
    $driver = Selenium::WebDriver.for $browser
    #$driver = Selenium::WebDriver.for :chrome
    $driver.manage.timeouts.implicit_wait = 3 # if element isn't ready in 3s, it's too slow and something's gone wrong
    $driver.get $site
  end

end
