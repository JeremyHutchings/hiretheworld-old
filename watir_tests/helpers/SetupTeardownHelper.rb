
module SetupTeardownHelper

  def prime_database

    db = YAML.load(ERB.new(File.read(File.dirname(__FILE__) + "/../config/database.yml")).result)
    db_host     = db['local_test']['host']
    db_username = db['local_test']['username']
    db_password = db['local_test']['password']
    db_database = db['local_test']['database']
    $dbh = Mysql.real_connect(db_host, db_username, db_password, db_database)
    if RUBY_PLATFORM.downcase.include?("mswin")
      directorylist = %x[echo SET FOREIGN_KEY_CHECKS=0; call selenium_truncate; SET FOREIGN_KEY_CHECKS=1; | mysql -uroot htw_test]
    else
      directorylist = %x[echo 'SET FOREIGN_KEY_CHECKS=0; call selenium_truncate; SET FOREIGN_KEY_CHECKS=1;' | mysql -uroot htw_test]
    end
  end

  def make_browser
    if RUBY_PLATFORM.downcase.include?("mswin")
      $browser = 'ie' if $browser.nil?
    else
      $browser = 'chrome' if $browser.nil?
    end
    $site = 'http://test.localhost' if $site.nil?
    
    if $browser == 'headless'
      require 'headless'
      $headless = Headless.new
      $headless.start
      $b = Watir::Browser.new :chrome
    elsif $browser == 'chrome'
      $b = Watir::Browser.new :chrome
    elsif $browser == 'firefox'
      $b = Watir::Browser.new :ff
    elsif $browser == 'ie'
      $b = Watir::Browser.new :ie
    end
    $b.goto $site
    $b.driver.manage.timeouts.implicit_wait = 10
  end

end
