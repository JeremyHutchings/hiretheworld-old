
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
  end

end

