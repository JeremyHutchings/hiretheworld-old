
module MainButtonHelper

  def click_login
    $driver[:id => 'login'].click
    wait_for_page_load
  end

  def click_register
    $driver[:id => 'register'].click
    wait_for_page_load
  end

  # the logout button isn't visible unless you hover over over the profile menu. use browse_to_logout instead
  def click_logout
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
