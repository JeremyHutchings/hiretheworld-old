module PathToHiredFormHelper
  def p2hform_fill_first_page type = 'good'
    $b.text_field(:id, 'title').set('Magic/More Magic Job')

    $b.select_list(:name, 'category_id').select 'Graphic Design'

    $b.select_list(:name, 'subcategory_id').select 'Logo Design'

    $b.text_field(:id, 'description').set('Lorizzle ipsum dolizzle shizznit amet')

    $b.text_field(:id, 'deliverables').set('ass adipiscing mofo. Nullam sapizzle velizzle, rizzle volutpizzle')

    auto_complete 'skills', 'Photoshop'
    auto_complete 'skills', 'Adobe Illustrator'
    auto_complete 'skills', 'ajax'
    auto_complete 'skills', 'skill that doesnt exist'

    if type.include? 'hourly'
      $b.select_list(:id, 'choose_job_type').select 'Hourly'
      $b.select_list(:id, 'duration').select '1 to 3 months'
      $b.select_list(:id, 'workload').select '10 to 30 hours a week'
    elsif type.include? 'per_unit'
      $b.select_list(:id, 'choose_job_type').select 'Per Unit'
      $b.text_field(:id, 'unit_name').set('Dinasour')
    else
      $b.select_list(:id, 'choose_job_type').select 'Fixed Budget'
    end

    $b.text_field(:id, 'budget_general').set('300.00')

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
      $b.text_field(:id, 'email').set('han_solo1@mailinator.com')
    end

    if( !logged_in )
      $b.text_field(:xpath, "//div[contains(@class, 'registration-form')]//input[@name='user_name']").set('han_solo1')
    end

    if( !logged_in )
      $b.text_field(:xpath, "//div[contains(@class, 'registration-form')]//input[@name='password']").set('1234')
    end

    if( !logged_in )
      $b.text_field(:name, 'confirm_password').set('1234')
    end

    if type.include? 'different_billing'
      #$driver.mouse.move_to $driver[:id, "different_billing"]
      $b.checkbox(:name, "different_billing").set
    end

    if type.include? 'free' or type.include? 'different_billing'
      $b.text_field(:name, 'first_name').set('Han')
      $b.text_field(:name, 'last_name').set('Solo')

      $b.text_field(:name, 'registration_area_code').set('778')
      $b.text_field(:name, 'registration_number').set('1234567')

      countryCode = $b.select_list(:name, 'registration_countryCode')
    end
    if type.include? 'paid'
      if type.include? 'different_billing'
        $b.text_field(:name, 'cardOwner').set('Not Name')
        $b.text_field(:name, 'area_code').set('604')
        $b.text_field(:name, 'number').set('7654321')
      else
        $b.text_field(:name, 'cardOwner').set('Han Solo')
        $b.text_field(:name, 'area_code').set('778')
        $b.text_field(:name, 'number').set('1234567')
      end

      $b.text_field(:name, 'cardNumber').set('4030000010001234')
      $b.text_field(:name, 'CVDNumber').set('123')

      $b.select_list(:name, 'expMonth').select '07'

      $b.select_list(:name, 'expYear').select '2015'

      $b.text_field(:name, 'address1').set('123 Fake St.')
      if !type.include? 'autofill'
        $b.text_field(:name, 'city').set('Vancouver')
      end

      $b.text_field(:name, 'postalCode').set('V1V 2V2')
      $b.checkbox(:name, 'agree').set

      countryCode = $b.select_list(:name, 'countryCode')
    end

    if !type.include? 'autofill'
      if type.include? 'Canada'
        countryCode.select 'Canada'
        $b.div(:id, 'ajax-loader').wait_while_present
        if type.include? 'free' or type.include? 'different_billing'
          province = $b.select_list(:name, 'registration_provinceCode')
        end

        if type.include? 'paid'
          province = $b.select_list(:name, 'provinceCode')
        end

        province.select 'British Columbia'
        $b.div(:id, 'ajax-loader').wait_while_present
      elsif type.include? 'US'
        countryCode.select 'United States'
        $b.div(:id, 'ajax-loader').wait_while_present
        if type.include? 'free' or type.include? 'different_billing'
          province = $b.select_list(:name, 'registration_provinceCode')
        end

        if type.include? 'paid'
          province = $b.select_list(:name, 'provinceCode')
        end

        province.select 'California'
        $b.div(:id, 'ajax-loader').wait_while_present
      else
        countryCode.select 'Iran'
        $b.div(:id, 'ajax-loader').wait_while_present
        if type.include? 'free' or type.include? 'different_billing'
          $b.text_field(:name, 'registration_state').set('Bermudian State')
        end
        if type.include? 'paid'
          $b.text_field(:name, 'state').set('Bermudian State')
        end
      end
    end

    if type.include? 'different_billing'
      $b.select_list(:name, 'countryCode').select 'Antarctica'
      $b.div(:id, 'ajax-loader').wait_while_present
      $b.text_field(:name, 'state').set('Zooropa')
    end
  end
end
