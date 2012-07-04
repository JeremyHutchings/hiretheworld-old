$(function()
{
  console.log('new p2h second page');
  if($('input[name="needsToPay"]').val()) {
      console.log('New P2H p2 credit card');
    } else {
      console.log('New P2H p2 no credit card');
    }
    
  if(typeof _kmq != "undefined") {
    _kmq.push(['record', 'New P2H second page']);
    if($('input[name="needsToPay"]').val()) {
      _kmq.push(['record', 'New P2H p2 credit card']);
    } else {
      _kmq.push(['record', 'New P2H p2 no credit card']);
    }
  }

  $('div.registration-form').parents('form').validate({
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

  // Event handler for getting province / state details
  $('select[name="registration_countryCode"]').live('change', function(ev) {
    $('select[name="registration_countryCode"]').val( $(this).val() );

    var i, url = $('#base_url').val()+'ajax/provinces/'+$(this).val()+'/';

    $.getJSON(url,function(data) {
      $('#registration_province_input_div').html('');
      var options = '<option value="">Select One ...</option>';

      if ( data.length > 0 )
      {
        for ( i = 0; i < data.length; i++ )
        {
          options += '<option value="'+data[i].code+'">'+data[i].name+'</option>';
        }

        var select = $('<select name="registration_provinceCode" class="required account-info"></select>');

        select.append(options).autoFill( { type: 'province' } );
        $('#registration_province_input_div').append(select);
        $('select[name="registration_provinceCode"]').autoFill( { type : 'province' } );
      }
      else
      {
        var label = '<label for="registration_state">State / Province</label>';
        var input = $('<input type="text" name="registration_state" class="account-info" />');
        $('#registration_province_input_div').append(input);
        $('input[name="registration_state"]').autoFill( { type : 'province' } );
      }
      $('#registration_province_input_div').removeClass('hidden');
    });
  });

  $('select[name="registration_countryCode"]').change(function(ev)
  {
    ev.preventDefault();
    fillCountryCode($('select[name="registration_countryCode"]').val(), $('input[name="registration_country_code"]'));
  });

  if( $('select[name="registration_countryCode"]').length && $('select[name="registration_countryCode"]').val() == "" ) {
    $('select[name="registration_countryCode"]').autoFill( {callChange: true} );
  }

  // Building the phone number from the
  // country code, area code and number
  $('input[name="registration_country_code"]').change();
  $('input[name="registration_country_code"], input[name="registration_area_code"], input[name="registration_local_number"]').change(function(ev) {
    var number = $('input[name="registration_country_code"]').val() + '-' + $('input[name="registration_area_code"]').val() + '-' + $('input[name="registration_local_number"]').val();
    $('input[name="registration_phone"]').val( number );
  });

  $('input[name=different_billing]').live('change', function()
  {
    if($(this).attr('checked'))
    {
      $('#registration-info').slideDown();
    }
    else
    {
      $('#registration-info').slideUp();
    }
  });
});

