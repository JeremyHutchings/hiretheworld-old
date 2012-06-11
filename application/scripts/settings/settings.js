$(function()
{
  /* Form validation rules */
  $('form#setting-form').validate({
    rules: {
      first_name: {
        required: true,
        minlength: 2,
        spaces: true
      },
      last_name: {
        required: true,
        minlength: 2,
        spaces: true
      },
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
      user_name: {
        required: true,
        remote: $('#base_url').val()+'validate/username/true'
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
      first_name: {
        minlength: "Please type in your real name. You can always hide it."
      },
      last_name: {
        minlength: "Please type in your real name. You can always hide it."
      }
    },
    errorPlacement: function(error, element) {
      // custom error placement only for phone number fields
      switch (element.attr('name'))
      {
        case 'country_code' :
        case 'area_code' :
        case 'number' :
        {
          feedbackPlacement(error, $('input[name=number]'));
        }
        break;
        default :
        {
          feedbackPlacement(error, element);
        }
      }
    }
  });

  /* Event handlers */
  $('a#change-email').click(newEmail);
  $("#private-profile").click(function(ev){
    ev.preventDefault();
    $('input[name="private"]').click();
  });

  $("#show-name").click(function(ev){
    ev.preventDefault();
    $('input[name="show_name"]').click();
  });

  $('a#btn-setting-save').click(function(ev){
    ev.preventDefault();
    if($('input[name="email_addr"]').length == 1 && $('input[name="email_addr"]').val().replace(/ /g, '') != '')
      $('input[name="passw"]').addClass('required');
    else
      $('input[name="passw"]').removeClass('required');
    $('form#setting-form').submit();
  });

  $('select[name="country_id"]').change(changeCountry);

  $('select[name="country_id"]').change(function(ev) {
    fillCountryCode($(this).val());
  });
  if( $('select[name="country_id"]').val() == '' ) {
    $('select[name="country_id"]').autoFill( {callChange : true, useID : true } );
  }

  $('input[name="country_code"],input[name="area_code"],input[name="number"]').change(function(ev) {
    var phone = $('input[name="country_code"]').val()+'-'+$('input[name="area_code"]').val()+'-'+$('input[name="number"]').val();
    $('input[name="phone_number"]').val(phone);
  });
});
