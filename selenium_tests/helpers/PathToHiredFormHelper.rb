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
  end

  def form_fill_third_page type = 'free'
    sendKeys $driver[:id => 'cardOwner'], 'Han Solo'

    sendKeys $driver[:id => 'email'], 'han_solo@mailinator.com'

    sendKeys $driver[:id => 'user_name'], 'han_solo'
    
    sendKeys $driver[:id => 'password'], '1234'
    
    sendKeys $driver[:id => 'confirm_password'], '1234'
    
    country = $driver[:name => 'countryCode']
    click country 
    country.find_elements( :tag_name => 'option' ).find do |option|
      option.text == 'Canada'
    end.click 
    sleep 1
    
    province = $driver[:name => 'provinceCode']
    click province 
    province.find_elements( :tag_name => 'option' ).find do |option|
      option.text == 'British Columbia'
    end.click 
    sleep 1

    sendKeys $driver[:id => 'country_code'], '1'
    sendKeys $driver[:id => 'area_code'], '778'
    sendKeys $driver[:id => 'number'], '1234567'

    if type == 'paid'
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
