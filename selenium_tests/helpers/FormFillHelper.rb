
module FormFillHelper
  
  def login_form_fill_lando
    $driver[:name => 'user_name'].send_keys 'lando'
    $driver[:name => 'password'].send_keys '1234'
    $driver[:xpath => "//form[@id='login-form']/div/div[6]/a"].click
    wait_for_page_load
  end

  def login_form_fill_hansolo
    $driver[:name => 'user_name'].send_keys 'hansolo'
    $driver[:name => 'password'].send_keys '1234'
    $driver[:xpath => "//form[@id='login-form']/div/div[6]/a"].click
    wait_for_page_load
  end

  def register_form_fill_lando
    $driver[:id => 'user_type_id_2'].click
    $driver[:name => 'email_address'].send_keys 'htw+lando@mailinator.com'
    $driver[:name => 'user_name'].send_keys 'lando'
    $driver[:name => 'password'].send_keys '1234'
    $driver[:name => 'confirm_password'].send_keys '1234'
    $driver[:name => 'user_agreement'].click
    $driver[:xpath => "//form[@id='register-form']/div/div[2]/div[11]/a"].click
    wait_for_page_load
  end

  def register_form_fill_hansolo
    $driver[:id => 'user_type_id_1'].click
    $driver[:name => 'email_address'].send_keys 'htw+hansolo@mailinator.com'
    $driver[:name => 'user_name'].send_keys 'hansolo'
    $driver[:name => 'password'].send_keys '5678'
    $driver[:name => 'confirm_password'].send_keys '5678'
    $driver[:name => 'user_agreement'].click
    $driver[:xpath => "//form[@id='register-form']/div/div[2]/div[11]/a"].click
  end

  def new_project_form_fill_magic_more_magic
    $driver[:name => 'organization_name'].send_keys 'Magic/More Magic'
    $driver[:name => 'organization_description'].send_keys 'Obviously, we make magic and more magic.'
    $driver[:name => 'question_38'].send_keys 'As mentioned above, we make magic and more magic.'
    $driver[:name => 'question_39'].send_keys 'People who like magic and more magic, as opposed to less magic.'
    $driver[:name => 'question_40'].send_keys 'aoeu'
  end

  def new_credit_card_form_fill_han_solo
    $driver[:name => 'cardOwner'].send_keys 'Han Solo'
    $driver[:name => 'cardNumber'].send_keys '5100000010001004'
    
    expMonth = $driver[:name => 'expMonth']
    puts 'found expMonth'
    expMonth.click
    puts 'clicked on expMonth'
    expMonth.find_elements( :tag_name => 'option' ).find do |option|
      option.text == '07'
    end.click
    
    expYear = $driver[:name => 'expYear']
    expYear.click
    expYear.find_elements( :tag_name => 'option' ).find do |option|
      option.text == '2015'
    end.click

    $driver[:name => 'CVDNumber'].send_keys '123'

    countryCode = $driver[:name => 'countryCode']
    countryCode.click
    countryCode.find_elements( :tag_name => 'option' ).find do |option|
      option.text == 'Bermuda'
    end.click

    $driver[:name => 'address1'].send_keys '123 Somewhere'
    $driver[:name => 'city'].send_keys 'Some City'
    $driver[:name => 'postalCode'].send_keys 'abc'
    $driver[:name => 'phone'].send_keys '123 456 789'
    # $driver[:name => 'email'].send_keys 'htw+hansolo@mailinator.com' # don't think this is required yet
  end

end

