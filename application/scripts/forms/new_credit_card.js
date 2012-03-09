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
}

$(function()
{
  $('div.registration-form .add-credit-card-info').hide();
  if($('div.registration-form').length > 0)
  {
    $('div.add-credit-card-form .different_billing').show();
  }

  setRequired();

  // Event handler for getting province / state details
  $('select[name="countryCode"], select[name="paypal-country"]').live('change', function(ev) {
    $('select[name="countryCode"], select[name="paypal-country"]').val( $(this).val() );

    var i, url = $('#base_url').val()+'ajax/provinces/'+$(this).val()+'/';
    $('#province_input_div').html('');

    $.getJSON(url,function(data) {
      var options = '<option value="">Select One ...</option>';

      if ( data.length > 0 )
      {
        for ( i = 0; i < data.length; i++ )
        {
          options += '<option value="'+data[i].code+'">'+data[i].name+'</option>';
        }

        var label = '<label for="provinceCode">State / Province</label>';
        var select = $('<select name="provinceCode" class="required cc-info account-info"></select>');

        select.append(options).autoFill( { type: 'province' } );
        $('#province_input_div').append(label);
        $('#province_input_div').find('label').append('<span style="color: red;"> *</span>');
        $('#province_input_div').append(select);
        $('select[name="provinceCode"]').autoFill( { type : 'province' } );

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
        $('input[name="state"]').autoFill( { type : 'province' } );
      }
      $('#province_input_div').show();
    });
  });

  $('select[name="countryCode"], select[name="paypal-country"], select[name="provinceCode"], select[name="paypal-province"]').live('change', function(ev) {
    $('select[name="provinceCode"], select[name="paypal-province"]').val( $(this).val() );
  });
  $('select[name="countryCode"]').change(function(ev) {
    ev.preventDefault();
    fillCountryCode($('select[name="countryCode"]').val());
  });

  if( $('select[name="countryCode"]').length && $('select[name="countryCode"]').val() == '' ) {
    $('select[name="countryCode"]').autoFill( {callChange: true} );
    $('input[name="city"]').autoFill( {type : 'city'} );
  }

  // Building the phone number from the
  // country code, area code and number
  var number = $('input[name="country_code"]').val() + '-' + $('input[name="area_code"]').val() + '-' + $('input[name="number"]').val();
  $('input[name="phone"]').val( number );
  $('input[name="country_code"], input[name="area_code"], input[name="number"]').change(function(ev) {
    var number = $('input[name="country_code"]').val() + '-' + $('input[name="area_code"]').val() + '-' + $('input[name="number"]').val();
    $('input[name="phone"]').val( number );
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
