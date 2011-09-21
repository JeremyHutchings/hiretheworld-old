
module FormFillHelper
  
  def login_form_fill_lando
    sendKeys $driver[:name => 'user_name'], 'lando'
    sendKeys $driver[:name => 'password'], '1234'
    click $driver[:xpath => "//form[@id='login-form']/div/div[6]/a"]
    wait_for_page_load
  end

  def login_form_fill_hansolo
    sendKeys $driver[:name => 'user_name'], 'hansolo'
    sendKeys $driver[:name => 'password'], '5678'
    click $driver[:xpath => "//form[@id='login-form']/div/div[6]/a"]
    wait_for_page_load
  end

  def register_form_fill_lando
    click $driver[:id => 'user_type_id_2']
    sendKeys $driver[:name => 'email_address'], 'htw+lando@mailinator.com'
    sendKeys $driver[:name => 'user_name'], 'lando'
    sendKeys $driver[:name => 'password'], '1234'
    sendKeys $driver[:name => 'confirm_password'], '1234'
    click $driver[:name => 'user_agreement']
    click $driver[:xpath => "//form[@id='register-form']/div/div[2]/div[11]/a"]
    wait_for_page_load
  end

  def register_form_fill_hansolo
    click $driver[:id => 'user_type_id_1']
    sendKeys $driver[:name => 'email_address'], 'htw+hansolo@mailinator.com'
    sendKeys $driver[:name => 'user_name'], 'hansolo'
    sendKeys $driver[:name => 'password'], '5678'
    sendKeys $driver[:name => 'confirm_password'], '5678'
    click $driver[:name => 'user_agreement']
    click $driver[:xpath => "//form[@id='register-form']/div/div[2]/div[11]/a"]
  end
end

