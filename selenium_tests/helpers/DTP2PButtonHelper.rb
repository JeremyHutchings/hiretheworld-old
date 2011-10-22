
module DTP2PButtonHelper

  def click_logo_design
    $driver[:class => 'logo-design'].click
    $driver[:name => 'organization_name'].displayed?
  end

  def click_print_design
    $driver[:id =>"17"].click
    $driver[:name => 'organization_name'].displayed?
  end

  def click_standard
    click $driver[:xpath => "//div[@id='contest-details']/div/div[2]/div[3]/table/tbody/tr[1]/td[3]/a"]
  end

  def click_budget
    click $driver[:xpath => "//div[@id='contest-details']/div/div[2]/div[3]/table/tbody/tr[1]/td[2]/a"]
  end

end
