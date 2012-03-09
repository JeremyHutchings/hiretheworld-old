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
  $('select[name="countryCode"]').change(changeCountry).autoFill( {callChange : true } );
  $('select[name="countryCode"]').change(function(ev) {
    fillCountryCode($(this).val());
  });

  $('input[name="country_code"], input[name="area_code"], input[name="phone_number"]').change(function(ev) {
    var number = $('input[name="country_code"]').val() + '-' + $('input[name="area_code"]').val() + '-' + $('input[name="phone_number"]').val();
    $('input[name="phone"]').val( number );
  });
});
