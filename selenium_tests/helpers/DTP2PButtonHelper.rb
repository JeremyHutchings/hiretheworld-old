
module DTP2PButtonHelper

  def click_logo_design
    $driver[:class => 'logo-design'].click
    $wait.until { $driver[:name => 'organization_name'].displayed? }
  end

  def click_print_design
    $driver[:xpath => "//div[@id='17']/h2/a"].click
    $wait.until { $driver[:name => 'organization_name'].displayed? }
  end

end
