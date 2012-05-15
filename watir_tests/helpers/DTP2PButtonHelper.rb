
module DTP2PButtonHelper

  def click_logo_design
    load_link($timeout_length){ $b.link(:class, 'logo-design').click }
  end

  def click_print_design
    load_link($timeout_length){ $b.link(:id, '17').click }
  end

  def click_standard
    load_link($timeout_length){ $b.link(:id, 'continue-standard').click }
  end

  def click_budget
    load_link($timeout_length){ $b.link(:id, 'continue-budget').click }
  end

  def click_add_additional type = 'standard'
    if type.include? 'standard'
      $b.link(:id, 'features-standard').click
    elsif type.include? 'budget'
      $b.link(:id, 'features-budget').click
    else
      $b.link(:id, 'features-pro').click
    end
  end
end
