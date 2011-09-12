
module DTP2PButtonHelper

  def click_logo_design
    $driver[:class => 'logo-design'].click
    $wait.until { $driver[:name => 'organization_name'].displayed? }
  end

end
