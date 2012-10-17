module FormFillHelper
  def login_form_fill_lando
    fill_input $b.form(:id, 'login-form').text_field(:name, 'user_name'), 'lando'
    fill_input $b.form(:id, 'login-form').text_field(:name, 'password'), '1234'
    $b.driver[:id => 'login-link'].click
  end

  def login_form_fill_hansolo
    fill_input $b.form(:id, 'login-form').text_field(:name, 'user_name'), 'hansolo'
    fill_input $b.form(:id, 'login-form').text_field(:name, 'password'), '1234'
    $b.driver[:id => 'login-link'].click
  end

  def register_form_fill_lando type = 'employer'
    fill_input $b.text_field(:id, 'first_name'), 'Han'
      fill_input $b.text_field(:id, 'last_name'), 'Solo'
      fill_input $b.text_field(:id, 'email_address'), 'lando@mailinator.com'
      fill_input $b.text_field(:id, 'user_name'), 'lando'
      fill_input $b.text_field(:id, 'password'), '1234'
    if type.include? 'employer'
      $b.driver[:id => 'user_type_id_1'].click
    else
      $b.driver[:id => 'user_type_id_2'].click
    end
    $b.driver[:id => 'signup-form-button'].click
  end

  def register_form_fill_hansolo type = 'employer'
      fill_input $b.text_field(:id, 'first_name'), 'Han'
      fill_input $b.text_field(:id, 'last_name'), 'Solo'
      fill_input $b.text_field(:id, 'email_address'), 'han.solo@mailinator.com'
      fill_input $b.text_field(:id, 'user_name'), 'hansolo'
      fill_input $b.text_field(:id, 'password'), '1234'
    if type.include? 'employer'
      $b.driver[:id => 'user_type_id_1'].click
    else
      $b.driver[:id => 'user_type_id_2'].click
    end
    $b.driver[:id => 'signup-form-button'].click
  end

  def form_fill_contact_info
    fill_input $b.text_field(:name, 'company_name'), 'Halalulu'
    fill_input $b.text_field(:name, 'first_name'), 'Han'
    fill_input $b.text_field(:name, 'last_name'), 'Solo'
    $b.select_list(:name, 'country_id').select 'Algeria'
    #$b.text_field(:name, 'state').set('Dont wanna tell you'
    fill_input $b.text_field(:name, 'country_code'), '123'
    fill_input $b.text_field(:name, 'area_code'), '456'
    fill_input $b.text_field(:name, 'number'), '7865'
  end

  def fill_input element, value
    element.set(value)
  end
end

