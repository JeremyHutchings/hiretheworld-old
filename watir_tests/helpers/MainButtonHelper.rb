
module MainButtonHelper
  def scroll_down num
    for i in (1..num)
      $b.document.parentWindow.scrollBy(0,50)
      sleep 0.1
    end
  end

  def scroll_up num
    for i in (1..num)
      $b.document.parentWindow.scrollBy(0,-50)
      sleep 0.1
    end
  end

  def scroll_exact num
    $b.document.parentWindow.scrollBy(0, num)
  end

  def click_login
    $b.link(:id => 'login').click
  end

  def click_register
    $b.link(:id => 'signup').click
  end

  def click_logout
    #$driver.mouse.move_to $driver[:id => "profileMenu"]
    $b.link(:id => "logout").click
  end

  def browse_to_logout
    load_link($timeout_length){ $b.goto $site + "/users/logout" }
  end

  def wait_for_ajax selector=""
    sleep 0.1 # To allow the ajax display to be created
    if selector != "not_ajax-loade" &&  $b.div(:id, 'ajax-loader').exists?
      $b.div(:id, 'ajax-loader').wait_while_present  
    end
    if selector != "not_simplemodal" && $b.div(:id, 'simplemodal-overlay').exists?
      $b.div(:id, 'simplemodal-overlay').wait_while_present
    end
    if selector != "not_ajax-saving" &&  $b.div(:id, 'ajax-saving').exists? # P2P check
      $b.div(:id, 'ajax-saving').wait_while_present
    end
  end

  def auto_complete element, value
    $b.text_field(:xpath => "//div[@id='" + element + "_chzn']/ul/li/input").click
    $b.text_field(:xpath => "//div[@id='" + element + "_chzn']/ul/li/input").set(value)
    sleep 0.5
    $b.wait_until { $b.li(:xpath, "//div[@id='" + element + "_chzn']/div/ul/li[contains(@class,'highlighted')]").exists? }
    $b.li(:xpath, "//div[@id='" + element + "_chzn']/div/ul/li[contains(@class,'highlighted')]").click
  end

  def multiselect_selected element, value
    return $b.select_list(:id, element).selected_options.find { |option| option.value.downcase.include? value.downcase } != nil
  end

  def load_link(waittime)
    begin
      Timeout::timeout(waittime)  do
      yield
    end
    rescue Timeout::Error => e
      puts "Page load timed out: #{e}"
      retry
    end
  end
  
end
