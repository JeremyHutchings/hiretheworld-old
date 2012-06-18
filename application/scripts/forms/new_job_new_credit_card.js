$(function()
{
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
        $('#province_input_div').append(label);
        $('#province_input_div').append(input);
        $('#province_input_div').append(provinceCode);

        label = '<div class="span-4 left first"><label for="state">State / Province</label></div>';
        input = '<div class="span-8 left last"><input type="text" name="state" class="account-info" /></div>';
        $('#paypal_province_input_div').append(label);
        $('#paypal_province_input_div').append(input);

        $('input[name="state"]').autoFill( { type: 'province', callChange : true } );
        $('input[name="state"]', input).change();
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