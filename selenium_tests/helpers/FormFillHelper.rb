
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
    $driver[:name => 'question_38'].send_keys 'As mentioned above, we make magic and more magic.'
    $driver[:name => 'question_39'].send_keys 'People who like magic and more magic, as opposed to less magic.'
    $driver[:id=> 'show-more'].click
    $driver[:name => 'question_41'].send_keys 'Im putting shit into question 41'
    $driver[:name => 'question_45'].send_keys 'Im putting shit into question 45'
    $driver[:id => 'pref'].click
    $driver[:id => 'style_id_4'].click
  end

  def new_project_exceed_limits
    $driver[:name => 'organization_name'].send_keys 'Magic/More Magic'
    $driver[:name => 'question_38'].send_keys 'Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of "de Finibus Bonorum et Malorum" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, "Lorem ipsum dolor sit amet..", comes from a line in section 1.10.32.'
    $driver[:name => 'question_39'].send_keys 'People who like magic and more magic, as opposed to less magic.'
  end

  def change_budget_type id
    $driver[:id => id].click
  end

  def new_credit_card_form_fill_han_solo
    $driver[:name => 'cardOwner'].send_keys 'Han Solo'
    $driver[:name => 'cardNumber'].send_keys '5100000010001004'
    
    expMonth = $driver[:name => 'expMonth']
    expMonth.click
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

