module PathToHiredFormHelper
  def p2hform_fill_first_page type = 'good'
    fill_input $b.text_field(:id, 'title'), 'Magic/More Magic Job'

    fill_input $b.text_field(:id, 'description'), 'Lorizzle ipsum dolizzle shizznit amet'

    if type.include? 'private'
      $b.checkbox(:id, 'private').set
    end

    if type.include? 'hourly'
      $b.select_list(:id, 'choose_job_type').select 'Pay by the Hour'
    else
      $b.select_list(:id, 'choose_job_type').select 'Fixed Budget'
    end

    $b.select_list(:name, 'category_id').select 'Graphic Design'

    sleep 0.5 # Wait for Consider a Design Contest animation

    handle = $b.link(:xpath,"//div[@id='slider']/a")
    handle.click
    
    for i in 1..14
      handle.send_keys :arrow_left
    end

    auto_complete 'skills', 'Photoshop'
    auto_complete 'skills', 'Adobe Illustrator'
    auto_complete 'skills', 'ajax'
    auto_complete 'skills', 'skill that doesnt exist'
  end

  def p2hsign_up
    fill_input $b.text_field(:id, 'email_address'), 'han_solo1@mailinator.com'
    fill_input $b.text_field(:id, 'signup-pass'), '1234'
    fill_input $b.text_field(:id, 'confirm_password'), '1234'
    $b.button(:id, 'sign-up-button').click
  end

  def p2hform_fill_third_page type = 'free', logged_in = false

    if type.include? 'different_billing'
      #$driver.mouse.move_to $driver[:id, "different_billing"]
      $b.checkbox(:name, "different_billing").set
    end

    if type.include? 'free' or type.include? 'different_billing'
      $b.wait_until { $b.text_field(:name, 'first_name').exists? }
      fill_input $b.text_field(:name, 'first_name'), 'Han'
      fill_input $b.text_field(:name, 'last_name'), 'Solo'

      fill_input $b.text_field(:name, 'registration_area_code'), '778'
      fill_input $b.text_field(:name, 'registration_local_number'), '1234567'

      countryCode = $b.select_list(:name, 'registration_countryCode')
    end
    if type.include? 'paid'
      $b.wait_until { $b.text_field(:name, 'cardOwner').exists? }
      if type.include? 'different_billing'
        fill_input $b.text_field(:name, 'cardOwner'), 'Not Name'
        fill_input $b.text_field(:name, 'area_code'), '604'
        fill_input $b.text_field(:name, 'local_number'), '7654321'
      else
        fill_input $b.text_field(:name, 'cardOwner'), 'Han Solo'
        fill_input $b.text_field(:name, 'area_code'), '778'
        fill_input $b.text_field(:name, 'local_number'), '1234567'
      end

      fill_input $b.text_field(:name, 'cardNumber'), '4030000010001234'
      fill_input $b.text_field(:name, 'CVDNumber'), '123'

      $b.select_list(:name, 'expMonth').select '07'

      $b.select_list(:name, 'expYear').select '2015'

      fill_input $b.text_field(:name, 'address1'), '123 Fake St.'
      if !type.include? 'autofill'
        fill_input $b.text_field(:name, 'city'), 'Vancouver'
      end

      fill_input $b.text_field(:name, 'postalCode'), 'V1V 2V2'
      $b.checkbox(:name, 'agree').set

      countryCode = $b.select_list(:name, 'countryCode')
    end

    if !type.include? 'autofill'
      if type.include? 'Canada'
        countryCode.select 'Canada'
        if type.include? 'free' or type.include? 'different_billing'
          wait_for_jquery
          $b.wait_until { $b.select_list(:name, 'registration_provinceCode').exists? }
          $b.select_list(:name, 'registration_provinceCode').select 'British Columbia'
        end

        if type.include? 'paid'
          wait_for_jquery
          $b.wait_until { $b.select_list(:name, 'provinceCode').exists? }
          $b.select_list(:name, 'provinceCode').select 'British Columbia'
        end
      elsif type.include? 'US'
        countryCode.select 'United States'
        if type.include? 'free' or type.include? 'different_billing'
          wait_for_jquery
          $b.wait_until { $b.select_list(:name, 'registration_provinceCode').exists? }
          $b.select_list(:name, 'registration_provinceCode').select 'California'
        end

        if type.include? 'paid'
          wait_for_jquery
          $b.wait_until { $b.select_list(:name, 'provinceCode').exists? }
          $b.select_list(:name, 'provinceCode').select 'California'
        end
      else
        countryCode.select 'Iran'
        if type.include? 'free' or type.include? 'different_billing'
          wait_for_jquery
          $b.wait_until { $b.text_field(:name, 'registration_state').exists? }
          fill_input $b.text_field(:name, 'registration_state'), 'Bermudian State'
        end
        if type.include? 'paid'
          wait_for_jquery
          $b.wait_until { $b.text_field(:name, 'state').exists? }
          fill_input $b.text_field(:name, 'state'), 'Bermudian State'
        end
      end
    end

    if type.include? 'different_billing'
      $b.select_list(:name, 'countryCode').select 'Antarctica'
      wait_for_jquery
      $b.wait_until { $b.text_field(:name, 'state').exists? }
      fill_input $b.text_field(:name, 'state'), 'Zooropa'
    end
  end
end
