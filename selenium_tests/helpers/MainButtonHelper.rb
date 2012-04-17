
module MainButtonHelper
  def scroll_down num
    for i in (1..num)
      $driver.execute_script("window.scrollBy(0,50)")
      sleep 0.1
    end
  end

  def scroll_up num
    for i in (1..num)
      $driver.execute_script("window.scrollBy(0,-50)")
      sleep 0.1
    end
  end

  def scroll_exact num
    $driver.execute_script("window.scrollBy(0," + num.to_s() + ")")
  end

  def click_login
    click $driver[:id => 'login']
    wait_for_page_load
  end

  def click_register
    click $driver[:id => 'signup']
    wait_for_page_load
  end

  def click_logout
    $driver.mouse.move_to $driver[:id => "profileMenu"]
    click $driver[:id => "logout"]
    wait_for_page_load
  end

  def browse_to_logout
    $driver.navigate.to $site + "/users/logout"
    wait_for_page_load
  end

  def wait_for_page_load
    sleep 0.5
    $driver[:id => 'copyright'].displayed?  # element near the bottom of the page, means the page is done loading-ish
  end

  def sendKeys element, value
    click element
    element.send_keys value
    sleep 0.2
  end

  def auto_complete element, value
    driver = $driver[:xpath => "//div[@id='" + element + "_chzn']/ul/li/input"]
    sendKeys driver, value
    sleep 0.5
    driver_hightlighted = $driver[:xpath => "//div[@id='" + element + "_chzn']/div/ul/li[contains(@class,'highlighted')]"]
    click driver_hightlighted
  end

  def multiselect_selected element, value
    driver = $driver[:xpath => "//div[@id='" + element + "_chzn']/ul"]
    return driver.find_elements(:class => 'search-choice').find { |option| option.text.downcase.include? value.downcase } != nil
  end

  def click element
    # make sure we scroll to the element
    # if error "cannot get to element" shows up change 5 to a higher number
    element.location_once_scrolled_into_view
    scroll_exact(-5)

    # click the element
    if $browser == :chrome
      sleep 0.5
      $driver[:id => 'copyright'].click
    end
    sleep 0.5
    element.click
  end
  
end
