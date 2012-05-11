

module FormFillHelper
  def login_form_fill_lando
    $b.text_field(:xpath, "//form[@id='login-form']//input[@name='user_name']").set('lando')
    $b.text_field(:xpath, "//form[@id='login-form']//input[@name='password']").set('1234')
    $b.link(:xpath, "//form[@id='login-form']/div/div[1]/a").click
  end

  def login_form_fill_hansolo
    $b.text_field(:xpath, "//form[@id='login-form']//input[@name='user_name']").set('hansolo')
    $b.text_field(:xpath, "//form[@id='login-form']//input[@name='password']").set('5678')
    $b.link(:xpath, "//form[@id='login-form']/div/div[1]/a").click
  end

  def register_form_fill_lando
    $b.text_field(:xpath, "//form[@id='register-form']//input[@name='user_name']").set('lando')
    $b.text_field(:xpath, "//form[@id='register-form']//input[@name='email_address']").set('htw+lando@mailinator.com')
    $b.text_field(:xpath, "//form[@id='register-form']//input[@name='password']").set('1234')
    $b.text_field(:xpath, "//form[@id='register-form']//input[@name='confirm_password']").set('1234')
    $b.checkbox(:name, 'user_agreement').set
    $b.checkbox(:name, 'newsletter').set
    # click $driver[:xpath, "//form[@id='register-form']/div/div[3]/div[4]/a"]
    $b.link(:class, 'btn-submit').click
  end

  def register_form_fill_hansolo
    $b.text_field(:xpath, "//form[@id='register-form']//input[@name='user_name']").set('hansolo')
    $b.text_field(:xpath, "//form[@id='register-form']//input[@name='email_address']").set('htw+hansolo@mailinator.com')
    $b.text_field(:xpath, "//form[@id='register-form']//input[@name='password']").set('5678')
    $b.text_field(:xpath, "//form[@id='register-form']//input[@name='confirm_password']").set('5678')
    $b.checkbox(:name, 'user_agreement').set
    $b.checkbox(:name, 'newsletter').set
    # click $driver[:xpath, "//form[@id='register-form']/div/div[3]/div[4]/a"]
    $b.link(:class, 'btn-submit').click
  end

  def form_fill_contact_info
    $b.text_field(:name, 'company_name').set('Halalulu')
    $b.text_field(:name, 'first_name').set('Han')
    $b.text_field(:name, 'last_name').set('Solo')
    $b.select_list(:name, 'country_id').select 'Algeria'
    #$b.text_field(:name, 'state').set('Dont wanna tell you'
    $b.text_field(:name, 'country_code').set('123')
    $b.text_field(:name, 'area_code').set('456')
    $b.text_field(:name, 'number').set('7865')
  end
end

