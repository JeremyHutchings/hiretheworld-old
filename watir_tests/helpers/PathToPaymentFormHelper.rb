module PathToPaymentFormHelper
  def form_fill_first_page type = 'good'
    if type.include? 'good'
      $b.text_field(:name, 'organization_name').set('Magic/More Magic')
      $b.text_field(:name, 'question_38').set('As mentioned above, we make magic and more magic.')
      $b.text_field(:name, 'question_39').set('People who like magic and more magic, as opposed to less magic.')
      auto_complete 'industries', 'Baby Care'
      auto_complete 'industries', 'beer'
      auto_complete 'industries', 'Magic'

      $b.link(:id=> 'show-more').click
      $b.text_field(:name, 'question_41').set('Im putting shit into question 41')
      $b.text_field(:name, 'question_45').set('Im putting shit into question 45')

    if !type.include? 'all-styles'
      $b.radio(:id, 'pref').set
      $b.checkbox(:id, 'style_id_4').set
    end
    elsif type.include? 'long'
      long_string = ''
      (1..250).each do |i|
        long_string += 'a ';
      end;
      $b.text_field(:name, 'organization_name').set(long_string)

      $b.text_field(:name, 'question_38').set(long_string)

      $b.text_field(:name, 'question_39').set(long_string)

      $b.text_field(:name, 'question_41').set(long_string)

      $b.text_field(:name, 'question_45').set(long_string)

    elsif type.include? 'print'
      $b.text_field(:name, 'organization_name').set('Magic/More Magic')

      $b.text_field(:name, 'question_144').set('As mentioned above, we make magic and more magic.')

      $b.text_field(:name, 'question_145').set('People who like magic and more magic, as opposed to less magic.')

    end
  end

  def form_fill_mult_prize type = 'good'
    $b.wait_until { $b.div(:id, 'prize_1').exists? }
    sleep 0.5 # Waiting for animation
    if type == 'good'
      $b.link(:id, 'add-prizes').click
      $b.wait_until { $b.div(:id, 'prize_2').exists? }

      handle = $b.div(:id, 'prize_2').div(:class, 'prize-slider').link(:class, 'ui-slider-handle')
      handle.click

      while $b.execute_script("return $('#prize_2').find('input').val()") != '375'
        handle.send_keys :arrow_right
      end

    elsif type == 'non_numeric'
      # Cannot input non_numeric anymore
    elsif type == 'below_minimum'
      $b.link(:id, 'add-prizes').click
      $b.wait_until { $b.div(:id, 'prize_2').exists? }

      handle = $b.div(:id, 'prize_2').div(:class, 'prize-slider').link(:class, 'ui-slider-handle')
      handle.click

      while $b.execute_script("return $('#prize_2').find('input').val()") != '100'
        handle.send_keys :arrow_right
      end
    end
  end

  def form_fill_second_page type = 'good'
    $b.wait_until { $b.div(:id, 'prize_1').exists? }
    sleep 0.5 # Waiting for animation
    if type == 'good'
      $b.div(:id, 'nda-box').link(:class, 'add-btn').click
      wait_for_jquery
      $b.div(:id, 'ps-box').link(:class, 'add-btn').click

      handle = $b.div(:id, 'prize_1').div(:class, 'prize-slider').link(:class, 'ui-slider-handle')
      handle.click

      while $b.execute_script("return $('#prize_1').find('input').val()") != '800'
        handle.send_keys :arrow_right
      end

      $b.link(:id, 'add-prizes').click

      handle = $b.div(:id, 'prize_2').div(:class, 'prize-slider').link(:class, 'ui-slider-handle')
      handle.click

      while $b.execute_script("return $('#prize_2').find('input').val()") != '375'
        handle.send_keys :arrow_right
      end

      $b.link(:id, 'add-prizes').click
    elsif type == 'non_numeric'
      # Cannot input non_numeric any more
    elsif type == 'below_minimum'
      handle = $b.div(:id, 'prize_1').div(:class, 'prize-slider').link(:class, 'ui-slider-handle')
      handle.click

      for i in 1..10
        handle.send_keys :arrow_left
      end

      $b.link(:id, 'add-prizes').click

      handle = $b.div(:id, 'prize_2').div(:class, 'prize-slider').link(:class, 'ui-slider-handle')
      handle.click

      direction = :arrow_right
      if $b.execute_script("return $('#prize_2').find('input').val()").to_i > 100
        direction = :arrow_left
      end

      while $b.execute_script("return $('#prize_2').find('input').val()") != '100'
        handle.send_keys direction
      end

    end
  end

  def change_budget_type id
    $b.link(:id, id).click
  end


  def form_fill_third_page type = 'good'
    if type.include? 'good'
      $b.text_field(:name, 'cardOwner').set('Han Solo')

      $b.text_field(:name, 'cardNumber').set('5100000010001004')

      $b.select_list(:name, 'expMonth').select '07'
      $b.select_list(:name, 'expYear').select '2015'


      $b.text_field(:name, 'CVDNumber').set('123')


      countryCode = $b.select_list(:name, 'countryCode')

      if !type.include? 'autofill'
        if type.include? 'Canada'
          #click countryCode
          countryCode.select 'Canada'
          $b.div(:id, 'ajax-loader').wait_while_present
          $b.wait_until { $b.select_list(:name, 'provinceCode').exists? }
          $b.select_list(:name, 'provinceCode').select 'British Columbia'
          $b.div(:id, 'ajax-loader').wait_while_present
        elsif type.include? 'US'
          #click countryCode
          countryCode.select 'United States'
          $b.div(:id, 'ajax-loader').wait_while_present
          $b.wait_until { $b.select_list(:name, 'provinceCode').exists? }
          $b.select_list(:name, 'provinceCode').select 'California'
          $b.div(:id, 'ajax-loader').wait_while_present
        else
          #click countryCode
          countryCode.select 'Iran'
          $b.div(:id, 'ajax-loader').wait_while_present
          $b.wait_until { $b.text_field(:name, 'state').exists? }
          $b.text_field(:name, 'state').set('Bermudian State')
        end
      end

      $b.text_field(:name, 'address1').set('123 Somewhere')

      if !type.include? 'autofill'
        $b.text_field(:name, 'city').set('Some City')
      end

      $b.text_field(:name, 'postalCode').set('V7H 9J9')


      $b.text_field(:name, 'area_code').set('778')
      $b.text_field(:name, 'number').set('1234567')

      $b.checkbox(:name, 'agree').set

      $b.link(:id, 'add-promo-code').click
      $b.text_field(:name, 'promo_code').set('cr001')

      if( $b.text_field(:name, 'email_address').exists? )
        $b.text_field(:name, 'email_address').set('han_solo_dude@mailinator.com')
      end
    elsif type.include? 'bad_name'
      $b.link(:id, 'edit-contest-name').click
      $b.text_field(:name, 'name').set('Something thats not good')
      wait_for_jquery

      $b.link(:id, 'edit-contest-summary').click
      $b.text_field(:name, 'cardNumber').set('abc')

      $b.text_field(:name, 'CVDNumber').set('abc')

      $b.text_field(:name, 'country_code').set('a')
      $b.text_field(:name, 'area_code').set('bcd')
      $b.text_field(:name, 'number').set('efgh')

      $b.checkbox(:name, 'agree').set

      $b.link(:id, 'add-promo-code').click
      $b.text_field(:name, 'promo_code').set('abc')

      $b.text_field(:name, 'email_address').set('abc')

    elsif type.include? 'paypal'
      if !type.include? 'autofill'
        $b.select_list(:name, 'paypal-country').select 'Canada'
        $b.select_list(:name, 'paypal-province').select 'British Columbia'
      end
      if( $b.text_field(:name, 'email_address').exists? )
        $b.text_field(:name, 'email_address').set('han_solo_dude@mailinator.com')
      end
    end
    # $driver[:name, 'email_address').set('htw+hansolo@mailinator.com' # don't think this is required yet
    $b.div(:id, 'ajax-loader').wait_while_present
  end
end
