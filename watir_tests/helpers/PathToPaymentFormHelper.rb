module PathToPaymentFormHelper
  def register_new_user
    $b.text_field(:name, 'first_name').set('Han');
    $b.text_field(:name, 'last_name').set('Solo');
    $b.text_field(:name, 'email_address').set('han.solo@mailinator.com');
    $b.text_field(:id, 'reg-password').set('1234');
    $b.driver[:id => 'signup-button'].click
  end
  def form_fill_first_page type = 'good logo'
    if type.include? 'good'
      $b.text_field(:name, 'question_38').set('As mentioned above, we make magic and more magic.')
      $b.text_field(:name, 'question_39').set('People who like magic and more magic, as opposed to less magic.')
      auto_complete 'industries', 'Baby Care'
      auto_complete 'industries', 'Beer'
      auto_complete 'industries', 'Magic'

      $b.driver[:id => 'customer-experience'].click
      sleep 1 # Waiting for animation
      $b.text_field(:name, 'question_42').set('Customers need to be happy no?')
      $b.driver[:id => 'example-links'].click
      sleep 1 # Waiting for animation
      $b.text_field(:name, 'question_380').set('http://google.com and http://youtube.com')
      $b.driver[:id => 'must-haves'].click
      sleep 1 # Waiting for animation
      $b.text_field(:name, 'question_44').set('We must have something nice!')
      $b.driver[:id => 'additional-comments'].click
      sleep 1 # Waiting for animation
      $b.text_field(:name, 'question_45').set('Some more guidelines for our designers')
      $b.driver[:id => 'tagline'].click
      sleep 1 # Waiting for animation
      $b.text_field(:name, 'question_41').set('Magic is real!')

      $b.driver[:class => 'save-and-continue'].click
    elsif type.include? 'website'
      $b.text_field(:name, 'question_95').set('As mentioned above, we make magic and more magic.')
      $b.text_field(:name, 'question_96').set('People who like magic and more magic, as opposed to less magic.')
      auto_complete 'industries', 'Baby Care'
      auto_complete 'industries', 'Beer'
      auto_complete 'industries', 'Magic'

      $b.driver[:id => 'option_2'].click

      $b.driver[:id => 'customer-experience'].click
      sleep 1 # Waiting for animation
      $b.text_field(:name, 'question_99').set('Customers need to be happy no?')
      $b.driver[:id => 'example-links'].click
      sleep 1 # Waiting for animation
      $b.text_field(:name, 'question_389').set('http://google.com and http://youtube.com')
      $b.driver[:id => 'must-haves'].click
      sleep 1 # Waiting for animation
      $b.text_field(:name, 'question_101').set('We must have something nice!')
      $b.driver[:id => 'additional-comments'].click
      sleep 1 # Waiting for animation
      $b.text_field(:name, 'question_102').set('Some more guidelines for our designers')

      $b.driver[:class => 'save-and-continue'].click
    elsif type.include? 'bookcover'
      $b.text_field(:name, 'question_62').set('As mentioned above, we make magic and more magic.')
      $b.text_field(:name, 'question_63').set('People who like magic and more magic, as opposed to less magic.')
      auto_complete 'industries', 'Baby Care'
      auto_complete 'industries', 'Beer'
      auto_complete 'industries', 'Magic'
      $b.text_field(:name, 'question_390').set('50" X 45" X 3"')

      $b.driver[:id => 'customer-experience'].click
      sleep 1 # Waiting for animation
      $b.text_field(:name, 'question_66').set('Customers need to be happy no?')
      $b.driver[:id => 'example-links'].click
      sleep 1 # Waiting for animation
      $b.text_field(:name, 'question_386').set('http://google.com and http://youtube.com')
      $b.driver[:id => 'must-haves'].click
      sleep 1 # Waiting for animation
      $b.text_field(:name, 'question_68').set('We must have something nice!')
      $b.driver[:id => 'additional-comments'].click
      sleep 1 # Waiting for animation
      $b.text_field(:name, 'question_69').set('Some more guidelines for our designers')

      $b.driver[:class => 'save-and-continue'].click
    elsif type.include? 'bizcard'
      $b.text_field(:name, 'question_46').set('As mentioned above, we make magic and more magic.')
      $b.text_field(:name, 'question_47').set('People who like magic and more magic, as opposed to less magic.')
      auto_complete 'industries', 'Baby Care'
      auto_complete 'industries', 'Beer'
      auto_complete 'industries', 'Magic'
      $b.text_field(:name, 'question_392').set('My first and last name')
      $b.text_field(:name, 'question_391').set('50" X 45" X 3"')

      $b.driver[:id => 'customer-experience'].click
      sleep 1 # Waiting for animation
      $b.text_field(:name, 'question_50').set('Customers need to be happy no?')
      $b.driver[:id => 'example-links'].click
      sleep 1 # Waiting for animation
      $b.text_field(:name, 'question_385').set('http://google.com and http://youtube.com')
      $b.driver[:id => 'must-haves'].click
      sleep 1 # Waiting for animation
      $b.text_field(:name, 'question_52').set('We must have something nice!')
      $b.driver[:id => 'additional-comments'].click
      sleep 1 # Waiting for animation
      $b.text_field(:name, 'question_53').set('Some more guidelines for our designers')

      $b.driver[:class => 'save-and-continue'].click
    elsif type.include? 'modified'
      $b.text_field(:name, 'question_38').set('As mentioned above, we make magic and more magic. -- Modified --')
      $b.text_field(:name, 'question_39').set('People who like magic and more magic, as opposed to less magic. -- Modified --')

      $b.driver[:class => 'search-choice-close'].click

      $b.text_field(:name, 'question_42').set('Customers need to be happy no? -- Modified --')
      $b.text_field(:name, 'question_380').set('http://google.com and http://youtube.com -- Modified --')
      $b.text_field(:name, 'question_44').set('We must have something nice! -- Modified --')
      $b.text_field(:name, 'question_45').set('Some more guidelines for our designers -- Modified --')
      $b.text_field(:name, 'question_41').set('Magic is real! -- Modified --')

      $b.driver[:class => 'save-and-continue'].click
    end
  end

  def form_fill_credit_card type = 'good'
    if type.include? 'good'

      $b.driver[:id => 'promo-link'].click
      $b.text_field(:id, 'promo_code').set('cr001');
      $b.driver[:id => 'save-promo'].click

      $b.text_field(:name, 'cardOwner').set('Han Solo')

      $b.text_field(:name, 'cardNumber').set('5100000010001004')

      $b.select_list(:name, 'expMonth').select '07'
      $b.select_list(:name, 'expYear').select '2015'


      $b.text_field(:name, 'CVDNumber').set('123')


      countryCode = $b.select_list(:id, 'countryCode-cc')

      if !type.include? 'autofill'
        if type.include? 'Canada'
          #click countryCode
          countryCode.select 'Canada'
          sleep 1 #should be nough time to get the provinces and states
          $b.select_list(:id, 'provinceCode-select-cc').select 'British Columbia'
        elsif type.include? 'US'
          #click countryCode
          countryCode.select 'United States'
          sleep 1 #should be nough time to get the provinces and states
          $b.select_list(:id, 'provinceCode-select-cc').select 'California'
        else
          #click countryCode
          countryCode.select 'Iceland'
          $b.wait_until { $b.text_field(:name, 'provinceCode-input').visible? }
          $b.text_field(:name, 'provinceCode-input').set('Bermudian State')
        end
      end

      $b.text_field(:name, 'address1').set('123 Somewhere')

      if !type.include? 'autofill'
        $b.text_field(:name, 'city').set('Some City')
      end

      $b.text_field(:name, 'postalCode').set('V7H 9J9')
      $b.text_field(:id, 'phone-cc').set('1-123-45678')
      $b.driver[:id => 'pay-and-start'].click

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
        $b.select_list(:id, 'countryCode-paypal').select 'Canada'
        $b.select_list(:id, 'provinceCode-select-paypal').select 'British Columbia'
        $b.text_field(:id, 'phone-paypal').set('1-123-45678')
        $b.driver[:id => 'continue-to-paypal'].click
      end
    end
  end
end
