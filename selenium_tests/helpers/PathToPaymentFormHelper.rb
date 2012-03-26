module PathToPaymentFormHelper
  def form_fill_first_page type = 'good'
    $driver[:name => 'organization_name'].clear
    if type.include? 'good'
      sendKeys $driver[:name => 'organization_name'], 'Magic/More Magic'
      sendKeys $driver[:name => 'question_38'], 'As mentioned above, we make magic and more magic.'
      sendKeys $driver[:name => 'question_39'], 'People who like magic and more magic, as opposed to less magic.'
      click $driver[:id=> 'show-more']
      sendKeys $driver[:name => 'question_41'], 'Im putting shit into question 41'
      sendKeys $driver[:name => 'question_45'], 'Im putting shit into question 45'

    if !type.include? 'all-styles'
      click $driver[:id => 'pref']
      click $driver[:id => 'style_id_4']
    end
    elsif type.include? 'long'
      long_string = ''
      (1..250).each do |i|
        long_string += 'a ';
      end;
      sendKeys $driver[:name => 'organization_name'], long_string

      sendKeys $driver[:name => 'question_38'], long_string

      sendKeys $driver[:name => 'question_39'], long_string

      sendKeys $driver[:name => 'question_41'], long_string

      sendKeys $driver[:name => 'question_45'], long_string

    elsif type.include? 'print'
      sendKeys $driver[:name => 'organization_name'], 'Magic/More Magic'

      sendKeys $driver[:name => 'question_144'], 'As mentioned above, we make magic and more magic.'

      sendKeys $driver[:name => 'question_145'], 'People who like magic and more magic, as opposed to less magic.'

    end
  end

  def form_fill_mult_prize type = 'good'
    if type == 'good'
      click $driver[:id => 'add-prizes']
      $driver[:id => 'prize_2'].clear

      sendKeys $driver[:id => 'prize_2'], '350'

    elsif type == 'non_numeric'
      click $driver[:id => 'add-prizes']
      $driver[:id => 'prize_2'].clear

      sendKeys $driver[:id => 'prize_2'], 'sss'

    elsif type == 'below_minimum'
      click $driver[:id => 'add-prizes']
      $driver[:id => 'prize_2'].clear

      sendKeys $driver[:id => 'prize_2'], '200'
    end
  end

  def form_fill_second_page type = 'good'
    if type == 'good'
      click $driver[:id => 'nda']

      click $driver[:id => 'ps']

      $driver[:id => 'prize_1'].clear

      sendKeys $driver[:id => 'prize_1'], '500'

      click $driver[:id => 'add-prizes']
      sendKeys $driver[:id => 'prize_2'], '350'

      click $driver[:id => 'add-prizes']
    elsif type == 'non_numeric'
      $driver[:id => 'prize_1'].clear
      sendKeys $driver[:id => 'prize_1'], 'abc'

      click $driver[:id => 'add-prizes']
      $driver[:id => 'prize_2'].clear
      sendKeys $driver[:id => 'prize_2'], 'cde'

    elsif type == 'below_minimum'
      $driver[:id => 'prize_1'].clear
      sendKeys $driver[:id => 'prize_1'], '100'

      click $driver[:id => 'add-prizes']
      $driver[:id => 'prize_2'].clear
      sendKeys $driver[:id => 'prize_2'], '100'

    end
  end

  def change_budget_type id
    click $driver[:id => id]
  end


  def form_fill_third_page type = 'good'
    if type.include? 'good'
      sendKeys $driver[:name => 'cardOwner'], 'Han Solo'

      sendKeys $driver[:name => 'cardNumber'], '5100000010001004'


      expMonth = $driver[:name => 'expMonth']
      # click expMonth
      expMonth.find_elements( :tag_name => 'option' ).find do |option|
        option.text == '07'
      end.click

      expYear = $driver[:name => 'expYear']
      # click expYear
      expYear.find_elements( :tag_name => 'option' ).find do |option|
        option.text == '2015'
      end.click


      sendKeys $driver[:name => 'CVDNumber'], '123'


      countryCode = $driver[:name => 'countryCode']

      if !type.include? 'autofill'
        if type.include? 'Canada'
          #click countryCode
          countryCode.find_elements( :tag_name => 'option' ).find do |option|
            option.text == 'Canada'
          end.click
		sleep 2
          province = $driver[:name => 'provinceCode']
          #click province
          province.find_elements( :tag_name => 'option').find do |option|
            option.text == 'British Columbia'
          end.click
        elsif type.include? 'US'
          #click countryCode
          countryCode.find_elements( :tag_name => 'option' ).find do |option|
            option.text == 'United States'
          end.click
		sleep 2
          province = $driver[:name => 'provinceCode']
          #click province
          province.find_elements( :tag_name => 'option').find do |option|
            option.text == 'California'
          end.click
        else
          #click countryCode
          countryCode.find_elements( :tag_name => 'option' ).find do |option|
            option.text == 'Bermuda'
          end.click
		sleep 2
          $driver[:name => 'state'].clear
          sendKeys $driver[:name => 'state'], 'Bermudian State'
        end
      end

      sendKeys $driver[:name => 'address1'], '123 Somewhere'

      if !type.include? 'autofill'
        $driver[:name => 'city'].clear
        sendKeys $driver[:name => 'city'], 'Some City'
      end

      sendKeys $driver[:name => 'postalCode'], 'V7H 9J9'


      sendKeys $driver[:name => 'area_code'], '778'
      sendKeys $driver[:name => 'number'], '1234567'

      click $driver[:id => 'add-promo-code']
      sendKeys $driver[:name => 'promo_code'], 'cr001'

      sendKeys $driver[:name => 'question'], 'What Question?'
      sendKeys $driver[:name => 'answer'], '42'
      $driver[:name => 'agree'].click

      if( $driver[:name => 'email_address'].displayed? )
        sendKeys $driver[:name => 'email_address'], 'han_solo_dude@mailinator.com'
      end
    elsif type.include? 'bad_name'
      click $driver[:id => 'edit-contest-name']
      $driver[:name => 'name'].clear
      sendKeys $driver[:name => 'name'], 'Something thats not good'

      click $driver[:id => 'edit-contest-summary']
      $driver[:name => 'public_description'].clear
      sendKeys $driver[:name => 'cardNumber'], 'abc'

      sendKeys $driver[:name => 'CVDNumber'], 'abc'

      sendKeys $driver[:name => 'country_code'], 'a'
      sendKeys $driver[:name => 'area_code'], 'bcd'
      sendKeys $driver[:name => 'number'], 'efgh'

      click $driver[:id => 'add-promo-code']
      sendKeys $driver[:name => 'promo_code'], 'abc'

      sendKeys $driver[:name => 'email_address'], 'abc'

      sendKeys $driver[:name => 'question'], 'What Question?'
      sendKeys $driver[:name => 'answer'], '42'
      $driver[:name => 'agree'].click

    elsif type.include? 'paypal'
      if !type.include? 'autofill'
        countryCode = $driver[:name => 'paypal-country']
        # click countryCode
        countryCode.find_elements( :tag_name => 'option' ).find do |option|
          option.text == 'Canada'
        end.click
        sleep 1
        province = $driver[:name => 'paypal-province']
        # click province
        province.find_elements( :tag_name => 'option' ).find do |option|
          option.text == 'British Columbia'
        end.click
      end
      if( $driver[:name => 'email_address'].displayed? )
        sendKeys $driver[:name => 'email_address'], 'han_solo_dude@mailinator.com'
      end
    end
    # $driver[:name => 'email_address'], 'htw+hansolo@mailinator.com' # don't think this is required yet
  end
end
