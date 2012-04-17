

module FormFillHelper
  def login_form_fill_lando
    sendKeys $driver[:xpath => "//form[@id='login-form']//input[@name='user_name']"], 'lando'
    sendKeys $driver[:xpath => "//form[@id='login-form']//input[@name='password']"], '1234'
    click $driver[:xpath => "//form[@id='login-form']/div/div[1]/a"]
    wait_for_page_load
  end

  def login_form_fill_hansolo
    sendKeys $driver[:xpath => "//form[@id='login-form']//input[@name='user_name']"], 'hansolo'
    sendKeys $driver[:xpath => "//form[@id='login-form']//input[@name='password']"], '5678'
    click $driver[:xpath => "//form[@id='login-form']/div/div[1]/a"]
    wait_for_page_load
  end

  def register_form_fill_lando
    sendKeys $driver[:xpath => "//form[@id='register-form']//input[@name='user_name']"], 'lando'
    sendKeys $driver[:xpath => "//form[@id='register-form']//input[@name='email_address']"], 'htw+lando@mailinator.com'
    sendKeys $driver[:xpath => "//form[@id='register-form']//input[@name='password']"], '1234'
    sendKeys $driver[:xpath => "//form[@id='register-form']//input[@name='confirm_password']"], '1234'
    click $driver[:name => 'user_agreement']
    click $driver[:name => 'newsletter']
    # click $driver[:xpath => "//form[@id='register-form']/div/div[3]/div[4]/a"]
    click $driver[:class => 'btn-submit']
    wait_for_page_load
  end

  def register_form_fill_hansolo
    sendKeys $driver[:xpath => "//form[@id='register-form']//input[@name='user_name']"], 'hansolo'
    sendKeys $driver[:xpath => "//form[@id='register-form']//input[@name='email_address']"], 'htw+hansolo@mailinator.com'
    sendKeys $driver[:xpath => "//form[@id='register-form']//input[@name='password']"], '5678'
    sendKeys $driver[:xpath => "//form[@id='register-form']//input[@name='confirm_password']"], '5678'
    click $driver[:name => 'user_agreement']
    click $driver[:name => 'newsletter']
    # click $driver[:xpath => "//form[@id='register-form']/div/div[3]/div[4]/a"]
    click $driver[:class => 'btn-submit']
  end

  def form_fill_contact_info
    sendKeys $driver[:name => 'company_name'], 'Halalulu'
    sendKeys $driver[:name => 'first_name'], 'Han'
    sendKeys $driver[:name => 'last_name'], 'Solo'
    country = $driver[:name => 'country_id']
    click country
    country.find_elements( :tag_name => 'option' ).find do |option|
      option.text == 'Algeria'
    end.click
    #sendKeys $driver[:name => 'state'], 'Dont wanna tell you'
    sendKeys $driver[:name => 'country_code'], '123'
    sendKeys $driver[:name => 'area_code'], '456'
    sendKeys $driver[:name => 'number'], '7865'
  end
end

