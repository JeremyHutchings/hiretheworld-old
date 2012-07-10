
module DTP2PButtonHelper

  def click_logo_design
    $b.wait_until{ $b.link(:class, 'logo-design').exists? }
    load_link($timeout_length){ $b.link(:class, 'logo-design').click }
  end

  def click_print_design
    $b.wait_until{ $b.link(:id, '17').exists? }
    load_link($timeout_length){ $b.link(:id, '17').click }
  end

  def click_standard
    $b.wait_until{ $b.link(:id, 'continue-standard').exists? }
    load_link($timeout_length){ $b.link(:id, 'continue-standard').click }
  end

  def click_budget
    $b.wait_until{ $b.link(:id, 'continue-budget').exists? }
    load_link($timeout_length){ $b.link(:id, 'continue-budget').click }
  end

  def click_add_additional type = 'standard'
    if type.include? 'standard'
      $b.wait_until{ $b.link(:id, 'features-standard').exists? }
      $b.link(:id, 'features-standard').click
    elsif type.include? 'budget'
      $b.wait_until{ $b.link(:id, 'features-budget').exists? }
      $b.link(:id, 'features-budget').click
    else
      $b.wait_until{ $b.link(:id, 'features-pro').exists? }
      $b.link(:id, 'features-pro').click
    end
  end
end
