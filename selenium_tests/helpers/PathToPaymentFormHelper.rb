module PathToPaymentFormHelper
  def form_fill_first_page 
    $driver[:name => 'organization_name'].send_keys 'Magic/More Magic'
    $driver[:name => 'question_38'].send_keys 'As mentioned above, we make magic and more magic.'
    $driver[:name => 'question_39'].send_keys 'People who like magic and more magic, as opposed to less magic.'
    $driver[:id=> 'show-more'].click
    $driver[:name => 'question_41'].send_keys 'Im putting shit into question 41'
    $driver[:name => 'question_45'].send_keys 'Im putting shit into question 45'
    $driver[:id => 'pref'].click
    $driver[:id => 'style_id_4'].click
  end

  def form_fill_second_page
    $driver[:id => 'prize_1'].clear
    $driver[:id => 'prize_1'].send_keys '500'
    $driver[:id => 'add-prizes'].click
    $driver[:id => 'prize_2'].send_keys '350'
    $driver[:id => 'add-prizes'].click
  end

  def form_fill_exceed_limit
    (1..400).each do |i|
      $driver[:name => 'organization_name'].send_keys 'a '
      $driver[:name => 'question_38'].send_keys 'b '
      $driver[:name => 'question_39'].send_keys 'c '
    end
    $driver[:id=> 'show-more'].click
    (1..800).each do |i|
      $driver[:name => 'question_41'].send_keys 'b '
      $driver[:name => 'question_45'].send_keys 'c '
    end
  end

  def change_budget_type id
    $driver[:id => id].click
  end

  def form_fill_third_page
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
    $driver[:name => 'postalCode'].send_keys 'abc'
    $driver[:name => 'phone'].send_keys '123 456 789'
    # $driver[:name => 'email'].send_keys 'htw+hansolo@mailinator.com' # don't think this is required yet
  end
end
