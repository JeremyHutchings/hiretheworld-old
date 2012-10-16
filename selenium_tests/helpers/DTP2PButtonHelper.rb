
module DTP2PButtonHelper

  def click_logo_design
    $driver[:id => 'select-logo-design-link'].click
    $driver[:name => 'organization_name'].displayed?
  end

  def click_print_design
    $driver[:id =>"select-print-design-link"].click
    $driver[:name => 'organization_name'].displayed?
  end

  def click_standard
    click $driver[:id => 'standard-package']
  end

  def click_budget
    click $driver[:id => 'basic-package']
  end

  def click_pro
    click $driver[:id => 'pro-package']
  end
end
