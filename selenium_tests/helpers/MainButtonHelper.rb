
module MainButtonHelper

  def click_login
    click $driver[:id => 'login']
    wait_for_page_load
  end

  def click_register
    click $driver[:id => 'register']
    wait_for_page_load
  end

  # the logout button isn't visible unless you hover over over the profile menu. use browse_to_logout instead
  def click_logout
    click $driver[:xpath => "//li[@class='logout']/a"]
    wait_for_page_load
  end

  def browse_to_logout
    $driver.navigate.to $site + "/users/logout"
    wait_for_page_load
  end

  def wait_for_page_load
    $driver[:id => 'copyright'].displayed? # element near the bottom of the page, means the page is done loading-ish
  end

  def sendKeys element, value
    click element
    sleep 0.2
    element.send_keys value
    sleep 0.2
  end

  def click element
    if $browser == :chrome
      sleep 0.5
      $driver[:id => 'copyright'].click
    end
    sleep 0.5
    element.click
  end

end
