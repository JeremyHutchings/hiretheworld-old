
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
    click $driver[:id => 'continue-standard']
  end

  def click_budget
    click $driver[:id => 'continue-budget']
  end

  def click_add_additional type = 'standard'
    if type.include? 'standard'
      click $driver[:id => 'features-standard']
    elsif type.include? 'budget'
      click $driver[:id => 'features-budget']
    else
      click $driver[:id => 'features-pro']
    end
  end
end
