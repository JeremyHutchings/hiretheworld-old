function checkUser(onSuccess){
  // check if user has already confirmed his email
  // somewhere else or during the application process
  var ts = new Date().getTime();   // again, putting a timestamp for IE
  var url = $('#base_url').val() + 'users/userConfirmed';
  $.get(url, {NoCache: ts}, function(data) {
    contactForm.email = data;
    if(contactForm.email == '1' && contactForm.contact == '1')
      onSuccess();
    // else if(contactForm.contact != 1 )
    //   contactForm(checkUser);
    else if(contactForm.email != 1)
      confirmEmail();
  })  
}

function contactForm(onSuccess){
  var email;
  var contact;

  $.get('/ajax/completeContact', function(data) {
    $.fallr('show', {
      position: 'center',
      icon: 'warning',
      content : data,
      width: '450px',
      buttons : {
        'email-resend' : { text : 'Save', onclick : function(){submitContactForm(onSuccess);} },
        'email-cancel' : { text : 'Cancel' }
      }
    });
    contactValidate();
    $('select[name="country_id"]').change(function(ev) {
      var state_div = $('#state-div');
      var label = '<label for="state" class="span-10">Province/State</label>';
      var url = $('#base_url').val()+'ajax/provinces/'+$(this).val()+'/';
      $.getJSON(url, function(data) {
        var options = '<option value="">Select One ...</option>';
        if ( data.length > 0 ) {
          for ( i = 0; i < data.length; i++ ) {
            options += '<option value="'+data[i].code+'">'+data[i].name+'</option>';
          }
          var select = $('<select name="state" class="required span-7"></select>');
          select.append(options);
        } else {
          var select = $('<input type="text" name="state" class="span-7" maxlength="50"/>');
        }
        state_div.html('');
        state_div.append(label);
        state_div.append(select);
      });
    });
    $('input[name="country_code"],input[name="area_code"],input[name="number"]').change(function(ev) {
      var phone = $('input[name="country_code"]').val()+'-'+$('input[name="area_code"]').val()+'-'+$('input[name="number"]').val();
      $('input[name="phone_number"]').val(phone);
    });
  });
}

function submitContactForm(onSuccess) {
  var contactValidator = contactValidate();
  if( contactValidator.form() ){
    $('#ajax-loader').modal({close: false, maxHeight: 70, maxWidth: 120});
    var url = $('#base_url').val() + 'users/processBasicContact';
    $('#complete-contact-form').ajaxSubmit({
      url : url,
      dataType: 'json',
      success: function(data) {
        $.modal.close();
        contactForm.email = data.email;
        contactForm.contact = data.contact;
        $.fallr('hide', function(){
          if( typeof onSuccess != 'undefined' ) onSuccess();
        });
      }
    });
  }
}

function contactValidate() {
  return $('#complete-contact-form').validate({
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
          feedbackPlacement(error, $('input[name=number]'));
        break;
        default :
          feedbackPlacement(error, element);
      }
    }
  });
}