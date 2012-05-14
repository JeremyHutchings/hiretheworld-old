

module FormFillHelper
  def login_form_fill_lando
    fill_input $b.text_field(:xpath, "//form[@id='login-form']//input[@name='user_name']"), 'lando'
    fill_input $b.text_field(:xpath, "//form[@id='login-form']//input[@name='password']"), '1234'
    $b.link(:xpath, "//form[@id='login-form']/div/div[1]/a").click
  end

  def login_form_fill_hansolo
    fill_input $b.text_field(:xpath, "//form[@id='login-form']//input[@name='user_name']"), 'hansolo'
    fill_input $b.text_field(:xpath, "//form[@id='login-form']//input[@name='password']"), '5678'
    $b.link(:xpath, "//form[@id='login-form']/div/div[1]/a").click
  end

  def register_form_fill_lando
    fill_input $b.text_field(:xpath, "//form[@id='register-form']//input[@name='user_name']"), 'lando'
    fill_input $b.text_field(:xpath, "//form[@id='register-form']//input[@name='email_address']"), 'htw+lando@mailinator.com'
    fill_input $b.text_field(:xpath, "//form[@id='register-form']//input[@name='password']"), '1234'
    fill_input $b.text_field(:xpath, "//form[@id='register-form']//input[@name='confirm_password']"), '1234'
    $b.checkbox(:name, 'user_agreement').set
    $b.checkbox(:name, 'newsletter').set
    # click $driver[:xpath, "//form[@id='register-form']/div/div[3]/div[4]/a"]
    $b.link(:class, 'btn-submit').click
  end

  def register_form_fill_hansolo
    fill_input $b.text_field(:xpath, "//form[@id='register-form']//input[@name='user_name']"), 'hansolo'
    fill_input $b.text_field(:xpath, "//form[@id='register-form']//input[@name='email_address']"), 'htw+hansolo@mailinator.com'
    fill_input $b.text_field(:xpath, "//form[@id='register-form']//input[@name='password']"), '5678'
    fill_input $b.text_field(:xpath, "//form[@id='register-form']//input[@name='confirm_password']"), '5678'
    $b.checkbox(:name, 'user_agreement').set
    $b.checkbox(:name, 'newsletter').set
    # click $driver[:xpath, "//form[@id='register-form']/div/div[3]/div[4]/a"]
    $b.link(:class, 'btn-submit').click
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
    element.click
    element.set(value)
  end
end

