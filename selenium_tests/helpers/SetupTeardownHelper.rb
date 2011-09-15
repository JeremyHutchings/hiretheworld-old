
module SetupTeardownHelper

  def make_browser
    $site = 'http://localhost' if $site.nil?
    $browser = :firefox if $driver.nil?
    $driver = Selenium::WebDriver.for $browser
    $driver.manage.timeouts.implicit_wait = 3 # if element isn't ready in 3s, it's too slow and something's gone wrong
    $driver.get $site
  end

end
