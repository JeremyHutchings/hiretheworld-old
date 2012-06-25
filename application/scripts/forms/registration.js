var baseURL = $('#base_url').val();

var registrationValidator = {
  rules: {
    first_name: {
      required: true,
      minlength: 2,
      names: true
    },
    last_name: {
      required: true,
      minlength: 2,
      names: true
    },
    user_name: {
      required: true,
      remote: baseURL + 'validate/username'
    },
    email: {
      required: true,
      remote: baseURL + 'validate/unique/email_address/current_user'
    },
    confirm_password: {
      required: true,
      equalTo: $('div.registration-form input[name="password"]')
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
      break;
      default :
      {
        feedbackPlacement(error, element);
      }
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
};

$(function()
{
  $('.partialphone').live('change', function()
    {
      if(!($(this).attr('name') == 'registration_country_code' && $('input[name="registration_area_code"]').val() == '' && $('input[name="registration_number"]').val() == '')
        && !($(this).attr('name') == 'country_code' && $('input[name="area_code"]').val() == '' && $('input[name="number"]').val() == ''))
      {
        $('.partialphone:visible').valid();
      }
    });
  $('input[name="registration_country_code"]').keyup(function() { validateInputCharacters($('input[name="registration_country_code"]'), /[^\d]/g) });
  $('input[name="registration_area_code"]').keyup(function() { validateInputCharacters($('input[name="registration_area_code"]'), /[^\d]/g) });
  $('input[name="registration_number"]').keyup(function() { validateInputCharacters($('input[name="registration_number"]'), /[^\d]/g) });
  $('input[name="registration_provinceCode"]').keyup(function() { validateInputCharacters($('input[name="registration_provinceCode"]'), /[^\da-zA-Z\- ]/g) });

  var ipcon="";

  if($('div.add-credit-card-form').length > 0 && $('div#profile.container').length == 0)
  {
    $('div.registration-form .add-credit-card-info').hide();
  }

  if($('div.add-credit-card-form').length > 0 && typeof hideDifferentBilling == 'undefined')
  {
    $('div.registration-form .different_billing').show();
  }

  $('div.registration-form').parents('form').validate(registrationValidator);

  setRequired();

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

        var label = '<label for="registration_provinceCode">State / Province</label>';
        var select = $('<select name="registration_provinceCode" class="required account-info"></select>');

        select.append(options).autoFill( { type: 'province' } );
        $('#registration_province_input_div').append(label);
        $('#registration_province_input_div').find('label').append('<span style="color: red;"> *</span>');
        $('#registration_province_input_div').append(select);
        if( ipcon == $('select[name="registration_countryCode"]').val() )
        {
          $('select[name="registration_provinceCode"]').autoFill( { type : 'province' } );
        }
      }
      else
      {
        var label = '<label for="registration_state">State / Province</label>';
        var input = $('<input type="text" name="registration_state" class="account-info" />');

        // If the country is not CA or US, then we need to add a provinceCode
        // With the value of -- for beanstream
        var provinceCode = $('<input type="hidden" name="registration_provinceCode" value="--" class="account-info" />');
        $('#registration_province_input_div').append(label);
        $('#registration_province_input_div').append(input);
        $('#registration_province_input_div').append(provinceCode);

        if( ipcon == $('select[name="registration_countryCode"]').val() )
        {
          $('input[name="registration_state"]').autoFill( { type : 'province' } );
        }
      }
      $('#registration_province_input_div').removeClass('hidden');
    });
  });

  $('select[name="registration_countryCode"]').change(function(ev)
  {
    ev.preventDefault();

    if (ipcon == '')
    {
      ipcon = $('select[name="registration_countryCode"]').val();
    }

    fillCountryCode($('select[name="registration_countryCode"]').val(), $('input[name="registration_country_code"]'));
  });

  if( $('select[name="registration_countryCode"]').length && $('select[name="registration_countryCode"]').val() == "" ) {
    $('select[name="registration_countryCode"]').autoFill( {callChange: true} );
  }

  // Building the phone number from the
  // country code, area code and number
  $('input[name="registration_country_code"]').change();
  $('input[name="registration_country_code"], input[name="registration_area_code"], input[name="registration_number"]').change(function(ev) {
    var number = $('input[name="registration_country_code"]').val() + '-' + $('input[name="registration_area_code"]').val() + '-' + $('input[name="registration_number"]').val();
    $('input[name="registration_phone"]').val( number );
  });

  $('div.registration-form').parents('form').submit(function() {
    var number = $('input[name="registration_country_code"]').val() + '-' + $('input[name="registration_area_code"]').val() + '-' + $('input[name="registration_number"]').val();
    $('input[name="registration_phone"]').val( number );
  });

  $('input[name=different_billing]').live('change', function()
  {
    if($(this).attr('checked'))
    {
      $('div.registration-form .add-credit-card-info:not(.hidden)').slideDown();
    }
    else
    {
      $('div.registration-form .add-credit-card-info').slideUp();
    }
  });
});

