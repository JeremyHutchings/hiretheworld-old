var ApplicationSubmit = function(ev)
{
  var email;
  var contact;

  ev.preventDefault();

  // check if user has already confirmed
  // somewhere else or during the application process
   var ts = new Date().getTime();   // again, putting a timestamp for IE
  var url = $('#base_url').val() + 'freelance/applications/userConfirmed';
  $.get(url, {NoCache: ts}, function(data) {
    ApplicationSubmit.email = data;
    if(ApplicationSubmit.email == '1' && ApplicationSubmit.contact == '1'){
      $('input[name="bid"]').val($('input[name="bid"]').val().replace(/,/g, ''));
      $('form#application').submit();
    }
    else if(ApplicationSubmit.contact != 1)
    {
      contactForm();
    }
    else if(ApplicationSubmit.email != 1)
    {
      confirmEmail();
    }
  })
  
}

$(function(){
  ApplicationSubmit.email = $('input[name = "email-confirm"]').val();
  ApplicationSubmit.contact = $('input[name = "contact-complete"]').val();

  $('form#application').validate(
  {
    rules:
    {
      bid:
      {
        min: 0
      },
      upfront_percent:
      {
        min: 0,
        max: 100
      }
    },
    messages:
    {
      bid:
      {
        min: 'Amount paid must be greater than 0'
      },
      upfront_percent:
      {
        min: 'Please enter a valid percentage',
        max: 'Please enter a valid percentage'
      }
    }
  });

  $('a.btn-submit').click(ApplicationSubmit);

  $('input[name="bid"]').keyup(function(ev)
  {
    var bid = $(this).val().replace(/,/g, '');
    var fee_rate = $('input[name="htw-fee-percent"]').val() * 1;
    var paid = bid * ( 1 - fee_rate );
    var htw_fee = bid *  fee_rate;
    $('div#htw-fee').html('$'+htw_fee.toFixed(2));
    $('div#paid-to-contractor').html('$'+paid.toFixed(2));
    var prc = $('input[name="upfront_percent"]').val();
    if( prc>0 ) 
      $('input[name="upfront_percent"]').keyup();
    else
      $('input[name="upfront_payment"]').keyup();
  }).keyup();

  $('input[name="upfront_percent"]').keyup(function(ev)
  {
    var amount = ( $(this).val() / 100 ) * $('input[name="bid"]').val().replace(/,/g, '');
    $('input[name="upfront_payment"]').val(amount.toFixed(2));
  });

  $('input[name="upfront_payment"]').keyup(function(ev)
  {
    var amount = $('input[name="bid"]').val().replace(/,/g, '');
    if( amount>0 )
    {
      var prc = ( $(this).val() / amount ) * 100;
      if(!isNaN(prc))
        $('input[name="upfront_percent"]').val(Math.ceil(prc).toFixed(0));
    }
    else
    {
      // infinity -> we should always set the upfront payment to 0
      $('input[name="upfront_percent"]').val(0);
      $('input[name="upfront_percent"]').keyup();
    }
  });
  
  $('input.help').tooltip({position:"center right", offset: [0,10]});
  $('textarea.help').tooltip({position:"center right", offset: [0,10]});

  $('input.char-count , textarea.char-count').keyup(function(ev)
  {
    var current_length = $(this).val().length;
    var max_length = $(this).attr('maxlength');
    var length_remaining = max_length - current_length;
    var name = $(this).attr('name');
    var span = $('.char-count', 'label[for="'+name+'"]');
    span.text(max_length - current_length);
    if( length_remaining < 10 && !span.hasClass('error') )
      $(this).val() = field.val().substring(0,maxlen);
    else if( length_remaining > 10 )
      span.removeClass('error');
  });
});

function submitContactForm() {
  var contactValidator = $('#complete-contact-form').validate({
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
  if(contactValidator.form()){
    $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
    var url = $('#base_url').val() + 'users/processBasicContact';
    $('#complete-contact-form').ajaxSubmit({
      url : url,
      dataType: 'json',
      success: function(data) {
        $.modal.close();
        $.fallr('hide');
        ApplicationSubmit.email = data.email;
        ApplicationSubmit.contact = data.contact;
      }
    });
  }
}

function contactForm(){
  $.get('/ajax/completeContact', function(data) {
    $.fallr('show', {
      position: 'center',
      icon: 'warning',
      content : data,
      width: '450px',
      buttons : {
      'email-resend' : { text : 'Save', onclick : submitContactForm },
      'email-cancel' : { text : 'Cancel' }
    }
    });
    $('select[name="country_id"]').change(function(ev) {
      var state_div = $('#state-div');
      var label = '<label for="state" class="span-10">Province/State</label>';
      url = $('#base_url').val()+'ajax/provinces/'+$(this).val()+'/';
      $.getJSON(url, function(data) {
        var options = '<option value="">Select One ...</option>';
        if ( data.length > 0 ) {
          for ( i = 0; i < data.length; i++ ) {
          options += '<option value="'+data[i].code+'">'+data[i].name+'</option>';
          }
          var select = $('<select name="state" class="required span-7"></select>');
          select.append(options);
          state_div.html('');
          $('#state-div').append(label);
          $('#state-div').append(select);
        } else {
          var input = $('<input type="text" name="state" class="span-7" />');
          state_div.html('');
          $('#state-div').append(label);
          $('#state-div').append(input);
        }
      });
    });
    $('input[name="country_code"],input[name="area_code"],input[name="number"]').change(function(ev) {
      var phone = $('input[name="country_code"]').val()+'-'+$('input[name="area_code"]').val()+'-'+$('input[name="number"]').val();
      $('input[name="phone_number"]').val(phone);
    });
  });
}



