
module DTP2PButtonHelper

  def click_logo_design
    $driver[:class => 'logo-design'].click
    $driver[:name => 'organization_name'].displayed?
  end

  def click_print_design
    $driver[:id =>"17"].click
    $driver[:name => 'organization_name'].displayed?
  end

end
