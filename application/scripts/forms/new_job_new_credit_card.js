$(function()
{
  // Form Validation
  var test = $('div.payment-methods').parents('form').length;
  $('div.payment-methods').parents('form').validate({
    rules: {
     number: {
        minlength: 4,
        maxlength: 15
      },
      country_code: {
        maxlength: 6
      },
      area_code: {
        maxlength: 6
      },
      state: {
        required: false
      },
      first_name: {
        required: true,
        minlength: 2,
        alpha: true
      },
      last_name: {
        required: true,
        minlength: 2,
        alpha: true
      },
      email: {
        required: true,
        remote: baseURL + 'validate/unique/email_address/current_user'
      },
      registration_number: {
        required: true,
        minlength: 4,
        maxlength: 15
      },
      registration_country_code: {
        required: true,
        maxlength: 6
      },
      registration_area_code: {
        required: true,
        maxlength: 6
      }
    },
    messages: {
      country_code: {
        required: 'Please enter a country code',
        maxlength: 'Please enter a valid country code'
      },
      area_code: {
        required: 'Please enter an area code',
        maxlength: 'Please enter a valid area code'
      },
      number: {
        required: 'Please enter a local number',
        minlength: 'This is not a valid phone number',
        maxlength: 'This phone number is too long'
      },
      registration_country_code: {
        required: 'Please enter a country code',
        maxlength: 'Please enter a valid country code'
      },
      registration_area_code: {
        required: 'Please enter an area code',
        maxlength: 'Please enter a valid area code'
      },
      registration_number: {
        required: 'Please enter a local number',
        minlength: 'This is not a valid phone number',
        maxlength: 'This phone number is too long'
      },
      first_name: {
        minlength: "Please type in your real name. We won't show it to anyone unless you ask us to"
      },
      last_name: {
        minlength: "Please type in your real name. We won't show it to anyone unless you ask us to"
      }
    },
    errorPlacement: function(error, element) {
      // custom error placement only for phone number fields
      switch (element.attr('name'))
      {
        case 'registration_country_code' :
        case 'registration_area_code' :
        case 'registration_number' :
        {
          feedbackPlacement(error, $('input[name=registration_number]'));
        }
        brake;
        case 'country_code' :
        case 'area_code' :
        case 'number' :
          feedbackPlacement(error, $('input[name=number]'));
        break;
        case 'expMonth' :
        case 'expYear' :
          feedbackPlacement(error, $('select[name=expYear]'));
          break;
        default :
          feedbackPlacement(error, element);
      }
    },
    invalidHandler: function(form)
    {
      // setTimeout(0) is needed to delay it just enough for the $() selector to not return null
      setTimeout(function()
      {
        var top = $(':input.notok:first').offset().top;
        $('html,body').animate({scrollTop:top-20}, 'fast');
      }, 0);
    }
  });

  // @todo copy input validation from bug fixing on dev
  //$('input[name="cardNumber"]').keyup(validateNumericEntries);
  //$('input[name="CVDNumber"]').keyup(validateNumericEntries);

  function creditCardType (cardNumber) {
    // Returns a string with the credit card type, based on the credit card number
    // Accepts partial numbers, will return a type as soon as enough digits have been given

    // Regexes from here:
    // - http://www.regular-expressions.info/creditcard.html
    // - http://en.wikipedia.org/wiki/List_of_Issuer_Identification_Numbers

    cardNumber = cardNumber.replace(/(\s|-)*/g, '');
    if (/^4\d{0,15}/.test(cardNumber)) {
      return 'visa';
    };
    if (/^5[1-5]\d{0,14}/.test(cardNumber)) {
      return 'mastercard';
    };
    if (/^3[68]\d{0,14}/.test(cardNumber)) {
      return 'diners-club';
    };
    if (/^3[47]\d{0,13}/.test(cardNumber)) {
      return 'american-express';
    };
    if (/^6(011|5)\d{0,14}/.test(cardNumber)) {
      return 'discover';
    };
    return '';
  };

  $('input[name="cardNumber"]').keyup(function(ev) {
    var card_type = creditCardType($(this).val());

    $('#credit-card-icons div').removeClass('color');
    if (card_type !== '') {
      $('#credit-card-icons div'+'.'+card_type).addClass('color');
    };
    switch (card_type) {
      case 'visa':
        $('#new-card h4.credit-card-title').text('New Visa Card');
        break;
      case 'mastercard':
        $('#new-card h4.credit-card-title').text('New Mastercard');
        break;
      default:
        $('#new-card h4.credit-card-title').text('New Payment Card');
        break;
    };

    if (card_type === 'american-express') {
      $('div#american_express').show('slow');
    } else {
      $('div#american_express').hide('slow');
    };
  });


	$('input, textarea').placeholder();

	$('input[name="payment_method_id"]').click(function(ev)
	{
    	unsetRequired();
    	if( $(this).attr('id') === 'payment_method_id_new')
    	{
      		$('#new-card').show();
    	}
    	else
    	{
      		$('#new-card').hide();
    	}
  });

  // IP Autofill
  if( $('select[name="countryCode"]').length && $('select[name="countryCode"]').val() == '')
  {
    $('select[name="countryCode"]').autoFill( {callChange: true} );
    $('input[name="city"]').autoFill( {type : 'city'} );
  }
  else
  {
    $('select[name="countryCode"]').change();
  }


  // Autofill phone country code from country
  $('select[name="countryCode"]').change(function(ev) {
    ev.preventDefault();
    fillCountryCode($('select[name="countryCode"]').val());
  });

  // AJAX Call To Get Province List
  $('select[name="countryCode"]').live('change', function(ev)
  {
    var i, url = $('#base_url').val()+'ajax/provinces/'+$(this).val()+'/';

    // Get Province List
    $.getJSON(url,function(data)
    {
      $('#province_input_div').html('');

      var options = '<option value="">Select One ...</option>';

      if ( data.length > 0 )
      {
        for ( i = 0; i < data.length; i++ )
        {
          options += '<option value="'+data[i].code+'">'+data[i].name+'</option>';
        }
        var select = $('<select name="provinceCode" class="required cc-info account-info"></select>');

        select.append(options);
        $('#province_input_div').append(select);

        select.autoFill( { type: 'province', callChange : true } );
        select.change();
        $('select[name="provinceCode"]').val(select.val());
        $('select[name="provinceCode"]').change();
      }
      else
      {
        var label = '<label for="state">State / Province</label>';
        var input = $('<input type="text" name="state" class="account-info" />');

        // If the country is not CA or US, then we need to add a provinceCode
        // With the value of -- for beanstream
        var provinceCode = $('<input type="hidden" name="provinceCode" value="--" class="cc-info" />');
        $('#province_input_div').append(input);
        $('#province_input_div').append(provinceCode);

        $('input[name="state"]').autoFill( { type: 'province', callChange : true } );
        $('input[name="state"]', input).change();
      }
    });
  });

  // Get the estimated charge with tax
  $('select[name="countryCode"], select[name="provinceCode"]').live('change', function(ev) {
      var fee = parseInt($('#fee').html());
      var deposit = parseInt($('#deposit').html());
      var url = $('#base_url').val() + 'ajax/estimateTax/'+fee+'/'+deposit;
      $('#new-card').parents('form').ajaxSubmit(
      {
        url: url,
        dataType: 'json',
        success: function(data)
        {
          if( data.success === true && data.total)
          {
            var amount = parseFloat(data.total.slice(1)) - parseFloat($('#credits').html());
            $('span.total').html(data.total);
            $('span.tax').html(data.tax);
          }
        }
      });
  });

  // Building the phone number from the
  // country code, area code and number
  $('input[name="country_code"]').change();
  $('input[name="country_code"], input[name="area_code"], input[name="local_number"]').change(function(ev) {
    var number = $('input[name="country_code"]').val() + '-' + $('input[name="area_code"]').val() + '-' + $('input[name="local_number"]').val();
    $('input[name="phone"]').val( number );
  });

  // Keep Registration and Payment Details Synced
  $('input[name="cardOwner"]').live('change', function()
  {
    if(!$('input[name=different_billing]').attr('checked'))
    {
      var names = $(this).val().split(' ', 2);
      if(names.length >= 1)
      {
        $('input[name="first_name"]').val(names[0]);
      }

      if(names.length >= 2)
      {
        var last_name = $(this).val().slice(names[0].length + 1);
        $('input[name="last_name"]').val(last_name);
      }
    }
  });

  $('select[name="countryCode"]').live('change', function() {
    if(!$('input[name=different_billing]').attr('checked'))
    {
      $('select[name="registration_countryCode"]').val($('select[name="countryCode"]').val());
      $('select[name="registration_countryCode"]').change();
    }
  });

  $('select[name="provinceCode"]').live('change', function() {
    if(!$('input[name=different_billing]').attr('checked'))
    {
      $('select[name="registration_provinceCode"]').val($('select[name="provinceCode"]').val());
    }
  });

  $('input[name="state"]').live('change', function() {
    if(!$('input[name=different_billing]').attr('checked'))
    {
      $('input[name="registration_state"]').val($('input[name="rstate"]').val());
    }
  });

  $('input[name="country_code"], input[name="registration_country_code"]').live('change', function() {
    if(!$('input[name=different_billing]').attr('checked'))
    {
      $('input[name="registration_country_code"]').val($(this).val());
      $('input[name="country_code"]').val($(this).val());
    }
  });

  $('input[name="area_code"]').live('change', function() {
    if(!$('input[name=different_billing]').attr('checked'))
    {
      $('input[name="registration_area_code"]').val($('input[name="area_code"]').val());
      $('input[name="registration_area_code"]').change();
    }
  });

  $('input[name="local_number"]').live('change', function() {
    if(!$('input[name=different_billing]').attr('checked'))
    {
      $('input[name="registration_local_number"]').val($('input[name="local_number"]').val());
      $('input[name="registration_local_number"]').change();
    }
  });
});