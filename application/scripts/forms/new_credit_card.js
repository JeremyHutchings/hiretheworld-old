var form;

function validateNewCreditCardForm(f)
{
  if(typeof f !== 'undefined')
    form = f;

  return $(form).validate({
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
      }

   } ,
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
      }
    },
    errorPlacement: function(error, element) {
      // custom error placement only for phone number fields
      switch (element.attr('name'))
      {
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
        var notok = $(':input.notok:first');
        if( notok.length )
        {
          var top = notok.offset().top;
          $('html,body').animate({scrollTop:top-20}, 'fast');
        }
      }, 0);
    }
  });
}

$(function()
{
  var ipcon="";
  setRequired();

  $('input[name="cardNumber"]').keyup(function() { validateInputCharacters($('input[name="cardNumber"]'), /[^\d]/g) });
  $('input[name="CVDNumber"]').keyup(function() { validateInputCharacters($('input[name="CVDNumber"]'), /[^\d]/g) });
  $('input[name="postalCode"]').keyup(function() { validateInputCharacters($('input[name="postalCode"]'), /[^\da-zA-Z\- ]/g) });

  $('.partialphone').live('change', function()
    {
      if(!($(this).attr('name') == 'registration_country_code' && $('input[name="registration_area_code"]').val() == '' && $('input[name="registration_number"]').val() == '')
        && !($(this).attr('name') == 'country_code' && $('input[name="area_code"]').val() == '' && $('input[name="number"]').val() == ''))
      {
        $('.partialphone:visible').valid();
      }
    });
  $('input[name="country_code"]').keyup(function() { validateInputCharacters($('input[name="country_code"]'), /[^\d]/g) });
  $('input[name="area_code"]').keyup(function() { validateInputCharacters($('input[name="area_code"]'), /[^\d]/g) });
  $('input[name="number"]').keyup(function() { validateInputCharacters($('input[name="number"]'), /[^\d]/g) });

  // This is done because IE doesn't call the change handler properly.  This ensures that
  // the phone number is generated correctly.
  $('div.add-credit-card-form').parents('form').live('submit', function(ev) {
    $('input[name="number"]').change();
    setTimeout(function() { return true; }, 100);
  });

  // Get the estimated charge with tax
  $('select[name="countryCode"], select[name="paypal-country"], select[name="provinceCode"], select[name="paypal-province"]').live('change', function(ev) {
    if(typeof getTotalCreditCardCharge == 'undefined' || !getTotalCreditCardCharge)
    {
      var url = $('#base_url').val() + 'ajax/estimateTax/';
      $('div.add-credit-card-form').parents('form').ajaxSubmit(
      {
        url: url,
        dataType: 'json',
        success: function(data)
        {
          if( data.success === true && data.total)
          {
            $('label[for="agree"] span.total').html(data.total);
            $('div#total span.total').html(data.total);
          }
        }
      });
    }
    else if(typeof getTotalCreditCardCharge == 'function')
    {
      getTotalCreditCardCharge();
    }
  });

  // Event handler for getting province / state details
  $('select[name="countryCode"]').live('change', function(ev) {
    var i, url = $('#base_url').val()+'ajax/provinces/'+$(this).val()+'/';
    if (ipcon == '')
    {
      ipcon = $('select[name="countryCode"]').val();
    }
    // Get Province List
    $.getJSON(url,function(data) {
      $('#province_input_div').html('');
      $('#paypal_province_input_div').html('');

      var options = '<option value="">Select One ...</option>';

      if ( data.length > 0 )
      {
        for ( i = 0; i < data.length; i++ )
        {
          options += '<option value="'+data[i].code+'">'+data[i].name+'</option>';
        }

        var label = '<label for="provinceCode">State / Province</label>';
        var select = $('<select name="provinceCode" class="required cc-info account-info"></select>');

        select.append(options);
        $('#province_input_div').append(label);
        $('#province_input_div').find('label').append('<span style="color: red;"> *</span>');
        $('#province_input_div').append(select);

        select = $('<select name="paypal-province" class="required cc-info account-info"></select>');
        select.append(options);
        $('#paypal_province_input_div').append('<div class="span-4 left first">'+label+'</div>');
        $('#paypal_province_input_div').find('label').append('<span style="color: red;"> *</span>');
        $('#paypal_province_input_div').append(select);

        console.log(ipcon);
        console.log($('select[name="countryCode"]').val());

        if( ipcon == $('select[name="countryCode"]').val() )
        {
          $('select[name="provinceCode"]').autoFill( { type: 'province', callChange : true } );
          $('select[name="provinceCode"]').change();
          select.autoFill( { type: 'province', callChange : true } );
          select.change();
        }
      }
      else
      {
        var label = '<label for="state">State / Province</label>';
        var input = $('<input type="text" name="state" class="account-info" />');

        // If the country is not CA or US, then we need to add a provinceCode
        // With the value of -- for beanstream
        var provinceCode = $('<input type="hidden" name="provinceCode" value="--" class="cc-info" />');
        $('#province_input_div').append(label);
        $('#province_input_div').append(input);
        $('#province_input_div').append(provinceCode);

        label = '<div class="span-4 left first"><label for="state">State / Province</label></div>';
        input = '<div class="span-8 left last"><input type="text" name="state" class="account-info" /></div>';
        $('#paypal_province_input_div').append(label);
        $('#paypal_province_input_div').append(input);

        if( ipcon == $('select[name="countryCode"]').val() )
        {
          $('input[name="state"]').autoFill( { type: 'province', callChange : true } );
          $('input[name="state"]', input).change();
        }
      }

      if($('#province_input_div').length > 0)
      {
        $('#province_input_div').show();
      }

      if($('#paypal_province_input_div').length > 0)
      {
        $('#paypal_province_input_div').show();
      }
    });
  });

  $('select[name="countryCode"], select[name="paypal-country"]').live('change', function(ev) {
    $('select[name="countryCode"], select[name="paypal-country"]').val( $(this).val() );
  });

  $('select[name="countryCode"], select[name="paypal-country"], select[name="provinceCode"], select[name="paypal-province"]').live('change', function(ev) {
    $('select[name="provinceCode"], select[name="paypal-province"]').val( $(this).val() );
  });

  $('select[name="countryCode"]').change(function(ev) {
    ev.preventDefault();

    if (ipcon == '')
    {
      ipcon = $('select[name="countryCode"]').val();
    }

    fillCountryCode($('select[name="countryCode"]').val());
  });

  if( $('select[name="countryCode"]').length && $('select[name="countryCode"]').val() == '' ) {
    $('select[name="countryCode"]').autoFill( {callChange: true} );
    $('input[name="city"]').autoFill( {type : 'city'} );
  }
  else
  {
    $('select[name="countryCode"]').change();
  }

  // Building the phone number from the
  // country code, area code and number
  var number = $('input[name="country_code"]').val() + '-' + $('input[name="area_code"]').val() + '-' + $('input[name="number"]').val();
  $('input[name="phone"]').val( number );
  $('input[name="country_code"], input[name="area_code"], input[name="number"]').change(function(ev) {
    if (ipcon == '')
    {
      ipcon = $('select[name="countryCode"]').val();
    }
    var number = $('input[name="country_code"]').val() + '-' + $('input[name="area_code"]').val() + '-' + $('input[name="number"]').val();
    $('input[name="phone"]').val( number );
  });

  $('input[name="email_address"]').change(function(ev) {
    $('input[name="email"]').val( $(this).val() );
  });

  // Autofill from registration form
  $('div.registration-form').find('input[name="first_name"], input[name="last_name"]').live('change', function() {
    var name = $('div.registration-form input[name="first_name"]').val() + ' ' + $('div.registration-form input[name="last_name"]').val();

    if($.trim(name) !== '' && !$('input[name=different_billing]').attr('checked'))
    {
      $('div.add-credit-card-form input[name="cardOwner"]').val(name);
    }
  });

  $('div.registration-form select[name="registration_countryCode"]').live('change', function() {
    if(!$('input[name=different_billing]').attr('checked'))
    {
      $('div.add-credit-card-form select[name="countryCode"]').val($('div.registration-form select[name="registration_countryCode"]').val());
      $('div.add-credit-card-form select[name="countryCode"]').change();
    }
  });

  $('div.registration-form select[name="registration_provinceCode"]').live('change', function() {
    if(!$('input[name=different_billing]').attr('checked'))
    {
      $('div.add-credit-card-form select[name="provinceCode"]').val($('div.registration-form select[name="registration_provinceCode"]').val());
    }
  });

  $('div.registration-form input[name="registration_state"]').live('change', function() {
    if(!$('input[name=different_billing]').attr('checked'))
    {
      $('div.add-credit-card-form input[name="state"]').val($('div.registration-form input[name="registration_state"]').val());
    }
  });

  $('div.registration-form input[name="registration_country_code"]').live('change', function() {
    if(!$('input[name=different_billing]').attr('checked'))
    {
      $('div.add-credit-card-form input[name="country_code"]').val($('div.registration-form input[name="registration_country_code"]').val());
      $('div.add-credit-card-form input[name="country_code"]').change();
    }
  });

  $('div.registration-form input[name="registration_area_code"]').live('change', function() {
    if(!$('input[name=different_billing]').attr('checked'))
    {
      $('div.add-credit-card-form input[name="area_code"]').val($('div.registration-form input[name="registration_area_code"]').val());
      $('div.add-credit-card-form input[name="area_code"]').change();
    }
  });

  $('div.registration-form input[name="registration_number"]').live('change', function() {
    if(!$('input[name=different_billing]').attr('checked'))
    {
      $('div.add-credit-card-form input[name="number"]').val($('div.registration-form input[name="registration_number"]').val());
      $('div.add-credit-card-form input[name="number"]').change();
    }
  });

});
