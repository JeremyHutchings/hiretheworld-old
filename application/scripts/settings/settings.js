$(function()
{
  var ipcon="";

  /* Form validation rules */
  $('form#setting-form').validate({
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

  $('select[name="country_id"]').change(function(ev) {
    var state_div = $('#state-div'),
        url = $('#base_url').val()+'ajax/provinces/'+$(this).val()+'/';
    $.getJSON(url, function(data) {
      if ( data.length > 0 ) {
        var options = '<select name="state" class="required account-info cc-info"><option value="">Select One ...</option>';
        for ( i = 0; i < data.length; i++ ) {
          options += '<option value="'+data[i].code+'">'+data[i].name+'</option>';
        }
        options += '</select><span style = "color: red;"> *</span>';
        state_div.html(options);
        state_div.children('select').autoFill( { type : 'province' } );
        state_div.children('select').focus();
      } else {
        var input = $('<input type="text" name="state" class="account-info cc-info" maxlength = "50" />');
        state_div.html('');
        $('#state-div').append(input);

        if (ipcon == $('select[name="country_id"]').val())
        {
          input.autoFill( { type : 'province' } );
        }
        state_div.children('input').focus();
      }
    });
  });

  $('select[name="country_id"]').change(function(ev) {
    if (ipcon == '')
    {
      ipcon = $('select[name="country_id"]').val();
    }
    fillCountryCode($(this).val());
  });

  if( $('select[name="country_id"]').val() == '' ) {
    $('select[name="country_id"]').autoFill( {callChange : true, useID : true } );
  }

  $('input[name="country_code"],input[name="area_code"],input[name="number"]').change(function(ev) {
    var phone = $('input[name="country_code"]').val()+'-'+$('input[name="area_code"]').val()+'-'+$('input[name="number"]').val();
    $('input[name="phone_number"]').val(phone);
  });

  // Confirm deactivation
  $('#deactivate-link').click(function(ev) {
    ev.preventDefault();
    var url = $(this).attr('href');
    var data = $('#deactivation-content').html();
    $.fallr('show', {
      icon    : 'minus',
      position: 'center',
      width   : '670px',
      content : data,
      buttons : {
        'deactivate' : { text : 'Permanently Deactivate my Account', onclick : function() { window.location.href = url }, danger: true },
        'cancel' : { text : 'Cancel' }
      }
    });
  });
});
