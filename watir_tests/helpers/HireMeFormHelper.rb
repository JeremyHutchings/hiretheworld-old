module HireMeFormHelper
  def form_fill_signup type='freelancer'
    wait_for_jquery
    if type.include? 'employer'
      fill_input $b.text_field(:id, 'first_name'), 'Commissioner'
      fill_input $b.text_field(:id, 'last_name'), 'Gordon'
      fill_input $b.text_field(:id, 'user_name'), 'commissioner_gordon'
      fill_input $b.text_field(:id, 'email_address'), 'commissioner_g123@mailinator.com'
      $b.driver[:id => 'user_type_id_2'].click
    else
      fill_input $b.text_field(:id, 'first_name'), 'Batman'
      fill_input $b.text_field(:id, 'last_name'), 'Dark Knight'
      fill_input $b.text_field(:id, 'user_name'), 'Batman'
      fill_input $b.text_field(:id, 'email_address'), 'the_dark_knight362@mailinator.com'
      $b.driver[:id => 'user_type_id_1'].click
    end
    fill_input $b.text_field(:id, 'password'), '1234'
  end

  def form_fill_profile
    wait_for_jquery
    $b.img(:class, 'avatar').click
    $b.div(:id, 'fallr').wait_until_present
    $b.wait_until{ $b.execute_script('return $(\'#fallr-wrapper\').is(\':animated\')') == false }
    sleep 0.5
    $b.file_field(:name, 'image').set File.expand_path 'helpers/avatar.png'
    $b.link(:id, 'fallr-button-avatar-upload').click
    wait_for_jquery
    $b.div(:id, 'fallr-overlay').wait_while_present

    $b.link(:id, 'edit-info').click
    $b.text_field(:id, 'keyword_description').wait_until_present
    fill_input $b.text_field(:id, 'keyword_description'), 'I\'m Batman'
    $b.link(:class, 'btn-submit-keywords').click
    wait_for_jquery

    $b.link(:text, '+Help the world find you when they search for a specific skill set').click
    wait_for_jquery

    $b.div(:id, 'skill_chzn').wait_until_present
    $b.div(:id, 'skill_chzn').link().click
    fill_input $b.div(:class, 'chzn-search').text_field(), 'Crime Fighting'
    $b.li(:text, 'Crime Fighting').wait_until_present
    $b.li(:text, 'Crime Fighting').click
    $b.checkbox(:id, 'featured').set
    $b.link(:class, 'btn-submit-skills').click
  end

  def form_fill_account type="registered"
    wait_for_jquery
    if type.include? 'new'
      fill_input $b.text_field(:name, 'email'), 'commissioner_g123@mailinator.com'
      fill_input $b.form(:id, 'registration-form').text_field(:name, 'user_name'), 'commissioner_gordon'
      fill_input $b.form(:id, 'registration-form').text_field(:name, 'password'), '1234'
      fill_input $b.form(:id, 'registration-form').text_field(:name, 'confirm_password'), '1234'
    end

    fill_input $b.text_field(:name, 'first_name'), 'Commissioner'
    fill_input $b.text_field(:name, 'last_name'), 'Gordon'
    $b.select(:name, 'registration_countryCode').select 'United States'
    sleep 0.5
    $b.select(:name, 'registration_provinceCode').select 'Massachusetts'
    fill_input $b.text_field(:name, 'registration_area_code'), '911'
    fill_input $b.text_field(:name, 'registration_number'), '9119111'
  end

  def form_fill_job_description type="fixed"
    wait_for_jquery
    if type.include? 'alternate'
      fill_input $b.text_field(:id, 'title'), 'Pick up my laundry!'
      fill_input $b.text_field(:id, 'description'), 'I need someone to pick up my laundry!'
      auto_complete 'skills', 'Laundry'
      auto_complete 'skills', 'Folding'
      auto_complete 'skills', 'Logo Design'
      $b.label(:for, 'skills').click
    else
      fill_input $b.text_field(:id, 'title'), 'Save Gotham!'
      fill_input $b.text_field(:id, 'description'), 'Stop the joker and save Gotham City!'
      auto_complete 'skills', 'Crime Fighting'
      auto_complete 'skills', 'Batarangs'
      auto_complete 'skills', 'Web Design'
      $b.label(:for, 'skills').click
    end


    if type.include? 'hourly'
      $b.select(:id, 'choose_job_type').select 'Hourly'
      $b.select(:id, 'duration').select 'Less than 1 week'
      fill_input $b.text_field(:id, 'budget_general'), '10'
    elsif type.include? 'per-unit'
      $b.select(:id, 'choose_job_type').select 'Per Unit'
      fill_input $b.text_field(:id, 'unit_name'), 'Criminals'
      fill_input $b.text_field(:id, 'budget_general'), '10'
    else
      $b.select(:id, 'choose_job_type').select 'Fixed Budget'
      fill_input $b.text_field(:id, 'budget_general'), '10'
    end
  end

  def form_fill_bad
    wait_for_jquery
    fill_input $b.text_field(:name, 'email'), 'bad email'
    fill_input $b.form(:id, 'registration-form').text_field(:name, 'user_name'), '(0/\\/\\/\\/\\!55!0/\\/3R &0R|)0/\\/'
    fill_input $b.form(:id, 'registration-form').text_field(:name, 'password'), 'a'
    fill_input $b.form(:id, 'registration-form').text_field(:name, 'confirm_password'), 'b'

    fill_input $b.text_field(:name, 'first_name'), '1234'
    fill_input $b.text_field(:name, 'last_name'), '5678'

    $b.select(:id, 'choose_job_type').select 'Fixed Budget'
    fill_input $b.text_field(:id, 'budget_general'), 'abc'
  end

  def form_fill_credit_card type="default"
    wait_for_jquery
    fill_input $b.text_field(:name, 'cardOwner'), 'Commissioner Gordon'
    fill_input $b.text_field(:name, 'cardNumber'), '4030000010001234'
    fill_input $b.text_field(:name, 'CVDNumber'), '123'
    $b.select(:name, 'expMonth').select '12'
    $b.select(:name, 'expYear').select '2022'

    if type.include? 'alternate'
      fill_input $b.text_field(:name, 'address1'), '1 Glacier St'
      fill_input $b.text_field(:name, 'city'), 'Iceville'
      $b.select(:name, 'countryCode').select 'Antarctica'
      $b.text_field(:name, 'state').wait_until_present
      fill_input $b.text_field(:name, 'state'), 'Antarctica Land'
      fill_input $b.text_field(:name, 'postalCode'), '54321'
      fill_input $b.text_field(:name, 'area_code'), '123'
      fill_input $b.text_field(:name, 'number'), '1234567'
    else
      fill_input $b.text_field(:name, 'address1'), 'Police Station'
      fill_input $b.text_field(:name, 'city'), 'Gotham'
      $b.select(:name, 'countryCode').select 'United States'
      sleep 0.5
      $b.select(:name, 'provinceCode').select 'Massachusetts'
      fill_input $b.text_field(:name, 'postalCode'), '12345'
      fill_input $b.text_field(:name, 'area_code'), '911'
      fill_input $b.text_field(:name, 'number'), '9119111'
    end

    $b.checkbox(:name, 'agree').set
  end
end