$(function() {
  var i, ct;
  $('#email').validate({
    rules: {
      email_address: {
        required: true,
        remote: $('#base_url').val()+'validate/unique/email_address/'
      },
      password: {
        required: true,
        remote: $('#base_url').val()+'validate/password'
      }
    },
    messages: {
      email_address: {
        remote: 'This email address is already in use'
      },
      password: {
        remote: 'Invalid password'
      }
    }
  })

  $('#email .action').click( function(ev) {
    ev.preventDefault();
    $('#email').submit();
  })
  $('#contact-form').validate({
    rules: {
      first_name: {
        required: true,
        minlength: 2,
        remote: {
          url: $('#base_url').val() + 'validate/characters/letter/',
          data: {
            value: function() {
              return $('input[name="first_name"]').val();
            }
          }
        }
      },
      last_name: {
        required: true,
        minlength: 2,
        remote: {
          url: $('#base_url').val() + 'validate/characters/letter/',
          data: {
            value: function() {
              return $('input[name="last_name"]').val();
            }
          }
        }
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
        minlength: "Please type in your real name. We won't show it to anyone unless you ask us to",
        remote: 'Please use only letters'
      },
      last_name: {
        minlength: "Please type in your real name. We won't show it to anyone unless you ask us to",
        remote: 'Please use only letters'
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
  $('input[name="country_code"],input[name="area_code"],input[name="number"]').change(function(ev) {
    var phone = $('input[name="country_code"]').val()+'-'+$('input[name="area_code"]').val()+'-'+$('input[name="number"]').val();
    $('input[name="phone_number"]').val(phone);
  });
  $('a.btn-submit').click(function(ev) {
    ev.preventDefault();
    $('#contact-form').submit();
  });
  $('select[name="country_id"]', '#contact-form').change(function(ev) {
    var state_div = $('#state-div'),
        url = $('#base_url').val()+'ajax/provinces/'+$(this).val()+'/';
    $.getJSON(url, function(data) {
      var options = '<option value="">Select One ...</option>';
      for ( i = 0; i < data.length; i++ ) {
        options += '<option value="'+data[i].code+'">'+data[i].name+'</option>';
      }
      if ( data.length > 0 ) {
        var select = $('<select name="state" class="required span-7"></select>');
        select.append(options);
        state_div.html('');
        $('#state-div').append(select);
      } else {
        var input = $('<input type="text" name="state" class="span-7" maxlength = "50" />');
        state_div.html('');
        $('#state-div').append(input);
      }
    });
  });
  $('.help').tooltip({
    position:"center right",
    offset: [0,10]
  });
});
