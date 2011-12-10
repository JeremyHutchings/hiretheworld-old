var baseURL = $('#base_url').val();

var registrationValidator = {
  rules: {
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
      equalTo: $('#account-info input[name="password"]')
    },
    phone_number: {
      required: true,
      minlength: 4,
      maxlength: 15
    },
    country_code: {
      required: true,
      maxlength: 6
    },
    area_code: {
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
    phone_number: {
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
      case 'country_code' :
      case 'area_code' :
      case 'phone_number' :
      {
        feedbackPlacement(error, $('input[name=phone_number]'));
      }
      break;
      default :
      {
        feedbackPlacement(error, element);
      }
    }
  }
};

$(function(){
  $('input[name="country_code"], input[name="area_code"], input[name="phone_number"]').change(function(ev) {
    var number = $('input[name="country_code"]').val() + '-' + $('input[name="area_code"]').val() + '-' + $('input[name="number"]').val();
    $('input[name="phone"]').val( number );
  });

  $('select[name="countryCode"]').change(function(ev) {
    var state_div = $('#state-div'),
        url = $('#base_url').val()+'ajax/provinces/'+$(this).val()+'/';
    $.getJSON(url, function(data) {
      var options = '<option value="">Select One ...</option>';
      for ( i = 0; i < data.length; i++ ) {
        options += '<option value="'+data[i].code+'">'+data[i].name+'</option>';
      }
      if ( data.length > 0 ) {
        var select = $('<select name="state" class="required account-info cc-info"></select><span style = "color: red;"> *</span>');
        select.append(options);
        state_div.html('');
        $('#state-div').append(select);
      } else {
        var input = $('<input type="text" name="state" class="account-info cc-info" maxlength = "50" />');
        state_div.html('');
        $('#state-div').append(input);
      }
    });
  });
});