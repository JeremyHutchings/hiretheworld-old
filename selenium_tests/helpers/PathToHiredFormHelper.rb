module PathToHiredFormHelper
  def form_fill_first_page type = 'good'
    sendKeys $driver[:id => 'title'], 'Magic/More Magic Job'
    
    category = $driver[:name => 'category_id']
    click category 
    category.find_elements( :tag_name => 'option' ).find do |option|
      option.text == 'Design'
    end.click 
    sleep 1
    
    subcategory = $driver[:name => 'subcategory_id']
    click subcategory
    subcategory.find_elements( :tag_name => 'option' ).find do |option|
      option.text == 'Logo Design'
    end.click

    sendKeys $driver[:id => 'description'], 'Lorizzle ipsum dolizzle shizznit amet'

    sendKeys $driver[:id => 'deliverables'], 'ass adipiscing mofo. Nullam sapizzle velizzle, rizzle volutpizzle'

    sendKeys $driver[:id => 'skills'], 'Photoshop, Adobe Illustrator'

    sendKeys $driver[:id => 'fixed_budget'], '300'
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
    sendKeys $driver[:id => 'cardOwner'], 'Han Solo'

    if( !logged_in )
      sendKeys $driver[:id => 'email'], 'han_solo1@mailinator.com'
    end

    if( !logged_in )
      sendKeys $driver[:id => 'user_name'], 'han_solo1'
    end
    
    if( !logged_in )
      sendKeys $driver[:id => 'password'], '1234'
    end
    
    if( !logged_in )
      sendKeys $driver[:id => 'confirm_password'], '1234'
    end
    
    countryCode = $driver[:name => 'countryCode']

      if type.include? 'Canada'
        click countryCode
        countryCode.find_elements( :tag_name => 'option' ).find do |option|
          option.text == 'Canada'
        end.click
        province = $driver[:name => 'provinceCode']
        click province
        province.find_elements( :tag_name => 'option').find do |option|
          option.text == 'British Columbia'
        end.click
      elsif type.include? 'US'
        click countryCode
        countryCode.find_elements( :tag_name => 'option' ).find do |option|
          option.text == 'United States'
        end.click
        province = $driver[:name => 'provinceCode']
        click province
        province.find_elements( :tag_name => 'option').find do |option|
          option.text == 'California'
        end.click
      else
        click countryCode
        countryCode.find_elements( :tag_name => 'option' ).find do |option|
          option.text == 'Bermuda'
        end.click
        sendKeys $driver[:name => 'state'], 'Bermudian State'
      end

    sendKeys $driver[:id => 'country_code'], '1'
    sendKeys $driver[:id => 'area_code'], '778'
    sendKeys $driver[:id => 'number'], '1234567'

    if type.include? 'paid'
      sendKeys $driver[:id => 'cardNumber'], '4030000010001234'

      sendKeys $driver[:id => 'CVDNumber'], '123'

      expMonth = $driver[:name => 'expMonth']
      click expMonth
      expMonth.find_elements( :tag_name => 'option' ).find do |option|
        option.text == '07'
      end.click
      
      expYear = $driver[:name => 'expYear']
      click expYear
      expYear.find_elements( :tag_name => 'option' ).find do |option|
        option.text == '2015'
      end.click

      sendKeys $driver[:id => 'address1'], '123 Fake St.'

      sendKeys $driver[:id => 'city'], 'Vancouver'
      
      sendKeys $driver[:id => 'postalCode'], 'V1V 2V2'
    end
  end
end
