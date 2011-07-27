
module MainButtonHelper

  def click_login
    $driver[:xpath => "//li[@class='login']/a"].click
    wait_for_page_load
  end

  def click_register
    $driver[:xpath => "//li[@class='register']/a"].click
    wait_for_page_load
  end

  def click_logout
# the logout button isn't visible unless you hover over over the profile menu. use browse_to_logout instead
    $driver[:xpath => "//li[@class='logout']/a"].click
    wait_for_page_load
  end

  def browse_to_logout
    $driver.navigate.to $site + "/users/logout"
    wait_for_page_load
  end

  def wait_for_page_load
    $wait.until { $driver[:id => 'copyright'].displayed? } # element near the bottom of the page, means the page is done loading-ish
  end

end
