module PathToHiredFormHelper
  def form_fill_first_page type = 'good'
    sendKeys $driver[:id => 'title'], 'Magic/More Magic Job'

    category = $driver[:name => 'category_id']
    # click category
    category.find_elements( :tag_name => 'option' ).find do |option|
      option.text == 'Graphic Design'
    end.click
    sleep 2

    subcategory = $driver[:name => 'subcategory_id']
    # click subcategory
    subcategory.find_elements( :tag_name => 'option' ).find do |option|
      option.text == 'Logo Design'
    end.click

    sendKeys $driver[:id => 'description'], 'Lorizzle ipsum dolizzle shizznit amet'

    sendKeys $driver[:id => 'deliverables'], 'ass adipiscing mofo. Nullam sapizzle velizzle, rizzle volutpizzle'

    auto_complete 'skills', 'Photoshop'
    auto_complete 'skills', 'Adobe Illustrator'
    auto_complete 'skills', 'ajax'
    auto_complete 'skills', 'skill that doesnt exist'

    job_type = $driver[:id => 'choose_job_type']
    # click job_type
    if type.include? 'hourly'
      job_type.find_elements( :tag_name => 'option' ).find do |option|
        option.text == 'Hourly'
      end.click

      duration = $driver[:id => 'duration']
      # click duration
      duration.find_elements(:tag_name => 'option').find do |option|
        option.text == '1 to 3 months'
      end.click

      workload = $driver[:id => 'workload']
     #  click workload
      workload.find_elements(:tag_name => 'option').find do |option|
        option.text == '10 to 30 hours a week'
      end.click

    elsif type.include? 'per_unit'
      job_type.find_elements( :tag_name => 'option' ).find do |option|
        option.text == 'Per Unit'
      end.click
      sendKeys $driver[:id => 'unit_name'], 'Dinasour'
    else
      job_type.find_elements( :tag_name => 'option' ).find do |option|
        option.text == 'Fixed Budget'
      end.click
    end

    sendKeys $driver[:id => 'budget_general'], '300.00'
    click $driver[:id => 'copyright']

    if type.include? 'private'
      if !$driver[:id => 'private'].displayed?
        click $driver[:id => 'advanced_options_toggle']
      end
      click $driver[:id => 'private']
    end
    if type.include? 'no_search_engine'
      if !$driver[:id => 'feature[sej]'].displayed?
        click $driver[:id => 'advanced_options_toggle']
      end
      click $driver[:id => 'feature[sej]']
    end
  end

  def form_fill_third_page type = 'free', logged_in = false

	sleep 1;

    if type.include? 'different_billing'
      #$driver.mouse.move_to $driver[:id => "different_billing"]
      click $driver[:id => "different_billing"]
    end

    if( !logged_in )
      sendKeys $driver[:id => 'email'], 'han_solo1@mailinator.com'
    end

    if( !logged_in )
      sendKeys $driver[:xpath => "//div[contains(@class, 'registration-form')]//input[@name='user_name']"], 'han_solo1'
    end

    if( !logged_in )
      sendKeys $driver[:xpath => "//div[contains(@class, 'registration-form')]//input[@name='password']"], '1234'
    end

    if( !logged_in )
      sendKeys $driver[:name => 'confirm_password'], '1234'
    end

    if type.include? 'free' or type.include? 'different_billing'
      sendKeys $driver[:name => 'first_name'], 'Han'
      sendKeys $driver[:name => 'last_name'], 'Solo'

      sendKeys $driver[:name => 'registration_area_code'], '778'
      sendKeys $driver[:name => 'registration_number'], '1234567'

      countryCode = $driver[:name => 'registration_countryCode']
    end
    if type.include? 'paid'
      if type.include? 'different_billing'
        sendKeys $driver[:name => 'cardOwner'], 'Not Name'
        sendKeys $driver[:name => 'area_code'], '604'
        sendKeys $driver[:name => 'number'], '7654321'
      else
        sendKeys $driver[:name => 'cardOwner'], 'Han Solo'
        sendKeys $driver[:name => 'area_code'], '778'
        sendKeys $driver[:name => 'number'], '1234567'
      end

      sendKeys $driver[:name => 'cardNumber'], '4030000010001234'
      sendKeys $driver[:name => 'CVDNumber'], '123'

      expMonth = $driver[:name => 'expMonth']
    #  click expMonth
      expMonth.find_elements( :tag_name => 'option' ).find do |option|
        option.text == '07'
      end.click

      expYear = $driver[:name => 'expYear']
    #  click expYear
      expYear.find_elements( :tag_name => 'option' ).find do |option|
        option.text == '2015'
      end.click

      sendKeys $driver[:name => 'address1'], '123 Fake St.'
      if !type.include? 'autofill'
        $driver[:name => 'city'].clear
        sendKeys $driver[:name => 'city'], 'Vancouver'
      end

      sendKeys $driver[:name => 'postalCode'], 'V1V 2V2'
      sendKeys $driver[:name => 'question'], 'What Question?'
      sendKeys $driver[:name => 'answer'], '42'
      $driver[:name => 'agree'].click

      countryCode = $driver[:name => 'countryCode']
    end

    if !type.include? 'autofill'
      if type.include? 'Canada'
       # click countryCode
        countryCode.find_elements( :tag_name => 'option' ).find do |option|
          option.text == 'Canada'
        end.click

        sleep 1;

        if type.include? 'free' or type.include? 'different_billing'
          province = $driver[:name => 'registration_provinceCode']
        end

        if type.include? 'paid'
          province = $driver[:name => 'provinceCode']
        end

      #  click province
        province.find_elements( :tag_name => 'option').find do |option|
          option.text == 'British Columbia'
        end.click
      elsif type.include? 'US'
       # click countryCode
        countryCode.find_elements( :tag_name => 'option' ).find do |option|
          option.text == 'United States'
        end.click
        sleep 1;
        if type.include? 'free' or type.include? 'different_billing'
          province = $driver[:name => 'registration_provinceCode']
        end

        if type.include? 'paid'
          province = $driver[:name => 'provinceCode']
        end

      #  click province
        province.find_elements( :tag_name => 'option').find do |option|
          option.text == 'California'
        end.click
      else
      #  click countryCode
        countryCode.find_elements( :tag_name => 'option' ).find do |option|
          option.text == 'Bermuda'
        end.click
        sleep 1;
        if type.include? 'free' or type.include? 'different_billing'
          $driver[:name => 'registration_state'].clear
          sendKeys $driver[:name => 'registration_state'], 'Bermudian State'
        end
        if type.include? 'paid'
          $driver[:name => 'state'].clear
          sendKeys $driver[:name => 'state'], 'Bermudian State'
        end
      end
    end

    if type.include? 'different_billing'
      # click countryCode
      countryCode = $driver[:name => 'countryCode']
      countryCode.find_elements( :tag_name => 'option' ).find do |option|
        option.text == 'Antarctica'
      end.click
      sleep 1;
      #  click province
      $driver[:name => 'state'].clear
      sendKeys $driver[:name => 'state'], 'Zooropa'
    end
  end
end
