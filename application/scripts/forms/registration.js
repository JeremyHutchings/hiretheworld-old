$(function()
{
  setRequired();

  // Event handler for getting province / state details
  $('select[name="registration_countryCode"]').live('change', function(ev) {
    $('select[name="registration_countryCode"]').val( $(this).val() );

    var i, url = $('#base_url').val()+'ajax/provinces/'+$(this).val()+'/';
    $('#registration_province_input_div').html('');

    $.getJSON(url,function(data) {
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
        $('select[name="registration_provinceCode"]').autoFill( { type : 'province' } );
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
  $('input[name="registration_country_code"], input[name="registration_area_code"], input[name="registration_phone_number"]').change(function(ev) {
    var number = $('input[name="registration_country_code"]').val() + '-' + $('input[name="registration_area_code"]').val() + '-' + $('input[name="registration_phone_number"]').val();
    $('input[name="registration_phone"]').val( number );
  });
});

