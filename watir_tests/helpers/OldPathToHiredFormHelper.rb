module OldPathToHiredFormHelper
  def p2hform_fill_first_page type = 'good'
    fill_input $b.text_field(:id, 'title'), 'Magic/More Magic Job'

    $b.select_list(:name, 'category_id').select 'Graphic Design'

    fill_input $b.text_field(:id, 'description'), 'Lorizzle ipsum dolizzle shizznit amet'

    auto_complete 'skills', 'Photoshop'
    auto_complete 'skills', 'Adobe Illustrator'
    auto_complete 'skills', 'ajax'
    auto_complete 'skills', 'skill that doesnt exist'

    if type.include? 'hourly'
      $b.select_list(:id, 'choose_job_type').select 'Hourly'
      $b.select_list(:id, 'duration').select '1 to 3 months'
    elsif type.include? 'per_unit'
      $b.select_list(:id, 'choose_job_type').select 'Per Unit'
      fill_input $b.text_field(:id, 'unit_name'), 'Dinasour'
    else
      $b.select_list(:id, 'choose_job_type').select 'Fixed Budget'
    end

    fill_input $b.text_field(:id, 'budget_general'), '300.00'

    if type.include? 'private'
      if !$b.radio(:id, 'private').visible?
        $b.link(:id, 'advanced_options_toggle').click
      end
      $b.radio(:id, 'private').set
    end
    if type.include? 'no_search_engine'
      if !$b.radio(:id, 'feature[sej]').exists?
        $b.link(:id, 'advanced_options_toggle').click
      end
      $b.checkbox(:id, 'feature[sej]').set
    end
    $b.div(:id, 'copyright').click
  end

  def p2hform_fill_third_page type = 'free', logged_in = false

    if( !logged_in )
      fill_input $b.text_field(:id, 'email'), 'han_solo1@mailinator.com'
    end

    if( !logged_in )
      fill_input $b.text_field(:xpath, "//div[contains(@class, 'registration-form')]//input[@name='user_name']"), 'han_solo1'
    end

    if( !logged_in )
      fill_input $b.text_field(:xpath, "//div[contains(@class, 'registration-form')]//input[@name='password']"), '1234'
    end

    if( !logged_in )
      fill_input $b.text_field(:name, 'confirm_password'), '1234'
    end

    if type.include? 'different_billing'
      #$driver.mouse.move_to $driver[:id, "different_billing"]
      $b.checkbox(:name, "different_billing").set
    end

    if type.include? 'free' or type.include? 'different_billing'
      fill_input $b.text_field(:name, 'first_name'), 'Han'
      fill_input $b.text_field(:name, 'last_name'), 'Solo'

      fill_input $b.text_field(:name, 'registration_area_code'), '778'
      fill_input $b.text_field(:name, 'registration_number'), '1234567'

      countryCode = $b.select_list(:name, 'registration_countryCode')
    end
    if type.include? 'paid'
      if type.include? 'different_billing'
        fill_input $b.text_field(:name, 'cardOwner'), 'Not Name'
        fill_input $b.text_field(:name, 'area_code'), '604'
        fill_input $b.text_field(:name, 'number'), '7654321'
      else
        fill_input $b.text_field(:name, 'cardOwner'), 'Han Solo'
        fill_input $b.text_field(:name, 'area_code'), '778'
        fill_input $b.text_field(:name, 'number'), '1234567'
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
        $b.div(:id, 'ajax-loader').wait_while_present

        if type.include? 'free' or type.include? 'different_billing'
          $b.wait_until { $b.select_list(:name, 'registration_provinceCode').exists? }
          province = $b.select_list(:name, 'registration_provinceCode')
        end

        if type.include? 'paid'
          $b.wait_until { $b.select_list(:name, 'provinceCode').exists? }
          province = $b.select_list(:name, 'provinceCode')
        end

        province.select 'British Columbia'
        $b.div(:id, 'ajax-loader').wait_while_present
      elsif type.include? 'US'
        countryCode.select 'United States'
        $b.div(:id, 'ajax-loader').wait_while_present
        
        if type.include? 'free' or type.include? 'different_billing'
          $b.wait_until { $b.select_list(:name, 'registration_provinceCode').exists? }
          province = $b.select_list(:name, 'registration_provinceCode')
        end

        if type.include? 'paid'
          $b.wait_until { $b.select_list(:name, 'provinceCode').exists? }
          province = $b.select_list(:name, 'provinceCode')
        end
        
        province.select 'California'
        $b.div(:id, 'ajax-loader').wait_while_present
      else
        countryCode.select 'Iran'
        $b.div(:id, 'ajax-loader').wait_while_present
        if type.include? 'free' or type.include? 'different_billing'
          $b.wait_until { $b.text_field(:name, 'registration_state').exists? }
          fill_input $b.text_field(:name, 'registration_state'), 'Bermudian State'
        end
        if type.include? 'paid'
          $b.wait_until { $b.text_field(:name, 'state').exists? }
          fill_input $b.text_field(:name, 'state'), 'Bermudian State'
        end
      end
    end

    if type.include? 'different_billing'
      $b.select_list(:name, 'countryCode').select 'Antarctica'
      $b.div(:id, 'ajax-loader').wait_while_present
      $b.wait_until { $b.text_field(:name, 'state').exists? }
      fill_input $b.text_field(:name, 'state'), 'Zooropa'
    end
  end
end
