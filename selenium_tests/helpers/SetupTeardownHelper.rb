
module SetupTeardownHelper

  def make_browser
    $site = 'http://localhost' if $site.nil?
    $browser = :firefox if $driver.nil?
    $driver = Selenium::WebDriver.for $browser
    $driver.get $site
  end

end
