module PathToPaymentFormHelper
  def form_fill_first_page type = 'good'
    $driver[:name => 'organization_name'].clear
    if type == 'good'
      $driver[:name => 'organization_name'].send_keys 'Magic/More Magic'
      $driver[:name => 'question_38'].send_keys 'As mentioned above, we make magic and more magic.'
      $driver[:name => 'question_39'].send_keys 'People who like magic and more magic, as opposed to less magic.'
      $driver[:id=> 'show-more'].click
      $driver[:name => 'question_41'].send_keys 'Im putting shit into question 41'
      $driver[:name => 'question_45'].send_keys 'Im putting shit into question 45'
      $driver[:id => 'pref'].click
      $driver[:id => 'style_id_4'].click
    elsif type == 'long'
      long_string = ''
      (1..800).each do |i|
        long_string += 'a ';
      end;
      $driver[:name => 'organization_name'].send_keys long_string 
      $driver[:name => 'question_38'].send_keys long_string
      $driver[:name => 'question_39'].send_keys long_string
      $driver[:name => 'question_41'].send_keys long_string
      $driver[:name => 'question_45'].send_keys long_string
    elsif type == 'print'
      $driver[:name => 'organization_name'].send_keys 'Magic/More Magic'
      $driver[:name => 'question_144'].send_keys 'As mentioned above, we make magic and more magic.'
      $driver[:name => 'question_145'].send_keys 'People who like magic and more magic, as opposed to less magic.'
    end
  end

  def form_fill_second_page type = 'good'
    if type == 'good'
      $driver[:id => 'nda'].click
      $driver[:id => 'ps'].click
      $driver[:id => 'prize_1'].clear
      $driver[:id => 'prize_1'].send_keys '500'
      $driver[:id => 'add-prizes'].click
      $driver[:id => 'prize_2'].send_keys '350'
      $driver[:id => 'add-prizes'].click
    elsif type == 'non_numeric'
      $driver[:id => 'prize_1'].clear
      $driver[:id => 'prize_1'].send_keys 'abc'
      $driver[:id => 'add-prizes'].click
      $driver[:id => 'prize_2'].send_keys 'cde'
    elsif type == 'below_minimum'
      $driver[:id => 'prize_1'].clear
      $driver[:id => 'prize_1'].send_keys '100'
      $driver[:id => 'add-prizes'].click
      $driver[:id => 'prize_2'].send_keys '100'
    end
  end

  def change_budget_type id
    $driver[:id => id].click
  end

  def form_fill_third_page type = 'good'
    if type == 'good'
      $driver[:name => 'cardOwner'].send_keys 'Han Solo'
      $driver[:name => 'cardNumber'].send_keys '5100000010001004'
      
      expMonth = $driver[:name => 'expMonth']
      expMonth.click
      expMonth.find_elements( :tag_name => 'option' ).find do |option|
        option.text == '07'
      end.click
      
      expYear = $driver[:name => 'expYear']
      expYear.click
      expYear.find_elements( :tag_name => 'option' ).find do |option|
        option.text == '2015'
      end.click

      $driver[:name => 'CVDNumber'].send_keys '123'

      countryCode = $driver[:name => 'countryCode']
      countryCode.click
      countryCode.find_elements( :tag_name => 'option' ).find do |option|
        option.text == 'Bermuda'
      end.click

      $driver[:name => 'address1'].send_keys '123 Somewhere'
      $driver[:name => 'city'].send_keys 'Some City'
      $driver[:name => 'postalCode'].send_keys 'V7H 9J9'
      $driver[:name => 'phone'].send_keys '123456789'
      $driver[:id => 'add-promo-code'].click
      $driver[:name => 'promo_code'].send_keys 'cr001'
      if( $driver[:name => 'email'].displayed? )
        $driver[:name => 'email'].send_keys 'han_solo_dude@mailinator.com'
      end
    elsif type == 'bad_name'
      $driver[:id => 'edit-contest-name'].click
      $driver[:name => 'name'].clear
      $driver[:name => 'name'].send_keys 'Something thats not good'
      $driver[:id => 'edit-contest-summary'].click
      $driver[:name => 'public_description'].clear
      $driver[:name => 'cardNumber'].send_keys 'abc'
      $driver[:name => 'CVDNumber'].send_keys 'abc'
      $driver[:name => 'phone'].send_keys 'abc'
      $driver[:id => 'add-promo-code'].click
      $driver[:name => 'promo_code'].send_keys 'abc'
      $driver[:name => 'email'].send_keys 'abc'
    elsif type == 'paypal'
      countryCode = $driver[:name => 'paypal-country']
      countryCode.click
      countryCode.find_elements( :tag_name => 'option' ).find do |option|
        option.text == 'Canada'
      end.click
      sleep 1
      province = $driver[:name => 'paypal-province']
      province.click
      province.find_elements( :tag_name => 'option' ).find do |option|
        option.text == 'British Columbia'
      end.click
      if( $driver[:name => 'email'].displayed? )
        $driver[:name => 'email'].send_keys 'han_solo_dude@mailinator.com'
      end
    end
    # $driver[:name => 'email'].send_keys 'htw+hansolo@mailinator.com' # don't think this is required yet
  end
end
