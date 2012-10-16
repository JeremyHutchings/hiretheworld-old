
module DTP2PButtonHelper

  def click_logo_design
    $b.driver[:id => 'select-logo-design-link'].click
    $b.driver[:name => 'organization_name'].displayed?
  end

  def click_website_design
    $b.driver[:id =>"select-website-design-link"].click
    $b.driver[:name => 'organization_name'].displayed?
  end

  def click_bookcover_design
    $b.driver[:id =>"select-book-cover-design-link"].click
    $b.driver[:name => 'organization_name'].displayed?
  end

  def click_bizcard_design
    $b.driver[:id =>"select-business-card-design-link"].click
    $b.driver[:name => 'organization_name'].displayed?
  end

  def click_print_design
    $b.driver[:id =>"select-print-design-link"].click
    $b.driver[:name => 'organization_name'].displayed?
  end

  def click_standard
    click $b.driver[:id => 'standard-package']
  end

  def click_budget
    click $b.driver[:id => 'basic-package']
  end

  def click_pro
    click $b.driver[:id => 'pro-package']
  end
end
