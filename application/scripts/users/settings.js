$(function()
{
	$('a#btn-setting-save').click(function(ev){
    ev.preventDefault();
    if($('input[name="email_addr"]').length == 1 && $('input[name="email_addr"]').val().replace(/ /g, '') != '')
      $('input[name="passw"]').addClass('required');
    else
      $('input[name="passw"]').removeClass('required');
    $('form#setting-form').submit();
  });

  $('a#btn-password-save').live('click',function(ev){
    ev.preventDefault();
    $('form#password-form').submit();
  });

  $('a#btn-pref-save').click(function(ev){
    ev.preventDefault();
    $('form#preferences-form').submit();
  });

  $('select[name="country_id"]').change(function(ev) {
    var state_div = $('#state-div'),
    url = $('#base_url').val()+'ajax/provinces/'+$(this).val()+'/';
    label = '<div class = "prepend-third span-5 align-right bold prepend-top1" >State / Province</div>';
    $.getJSON(url, function(data) {
      var options = '<option value="">Select One ...</option>';
      if ( data.length > 0 ) {
        for ( i = 0; i < data.length; i++ ) {
          options += '<option value="'+data[i].code+'">'+data[i].name+'</option>';
        }
        var select = $('<select name="state" class="required span-5"></select>');
        select.append(options);
      } 
      else {
        var select = $('<input type="text" name="state" class="span-5" maxlength = "50" />');
      }
      state_div.html('');
      state_div.append(label);
      state_div.append(select);
    });
  });

  $('form#setting-form').validate({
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
      },
      email_addr: {
        email: true,
        remote: {
          url: $('#base_url').val()+'validate/unique/email_address',
          type: "get",
          data: {
            email_address: function() {
               return $('input[name="email_addr"]').val();
            }
          }
        }
      },
      passw: {
        remote: {
          url: $('#base_url').val()+'validate/password',
          type: "get",
          data: {
            password: function() {
              return $('input[name="passw"]').val(); 
            }
          }
        }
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
      },
      email_address: {
        remote: 'This email address is already in use'
      },
      passw: {
        remote: 'Invalid password',
        required: 'Please enter your password'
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

  $('form#password-form').validate({
    rules:{
      password:{remote:$('#base_url').val()+'validate/password'},
      confirm_password:{equalTo:'input[name="new_password"]'}
      },
    messages:{
      password:{remote:'Invalid password'},
      confirm_password:{equalTo: 'Please enter the same password'}
    }
  });

  $('input[name="country_code"],input[name="area_code"],input[name="number"]').change(function(ev) {
    var phone = $('input[name="country_code"]').val()+'-'+$('input[name="area_code"]').val()+'-'+$('input[name="number"]').val();
    $('input[name="phone_number"]').val(phone);
  });

  $('#preferences-form .selectAll').each(function() {
    $(this).tristate({
      children: $(this).parent().parent().next().find('input[type="checkbox"]'),
      classes: { checkbox: 'customcheck', checked: 'customcheckfull', partial: 'customcheckpartial', unchecked: 'customchecknone' }
    });
  });

  $('#preferences-form #everyday-select').each(function() {
    $(this).tristate({
      children: $(this).parent().next().next().find('input[type="checkbox"]'),
      classes: { checkbox: 'customcheck', checked: 'customcheckfull', partial: 'customchecknone', unchecked: 'customchecknone' }
    });
  });

  $('#preferences-form .customcheck').click(function(ev){
    if($(this).hasClass('customchecknone')){
      $(this).parent().parent().next().find('input[type="checkbox"].mand').attr('checked', 'checked');
      if($(this).parent().parent().next().find('input[type="checkbox"].mand').length > 0){ 
        $(this).removeClass('customchecknone');
        $(this).addClass('customcheckpartial');
      }
    }
  });

  $('#preferences-form .selectAll').prev('span.customcheck').click(function() {
    $(this).parent().next().show();
    $(this).parent().find('span.expandToggle').text('-');
  });

  $('.settings-category').children('span.expandToggle').text('+');

  $('.settings-category').click(function() {
    $(this).parent().next().toggle();
    if( $(this).parent().find('span.expandToggle').text() == '+' )
      $(this).parent().find('span.expandToggle').text('-');
    else
      $(this).parent().find('span.expandToggle').text('+');
  });

  $('select[name="country_id"]').change(function(ev) {
    fillCountryCode($(this).val());
  });

  $('a#change-email').click(function(ev){
    ev.preventDefault();
    $.get('/settings/newEmail', function(data) {
      $.fallr('show', {
        icon    : 'info',
        position: 'center',
        width   : '470px',
        content : data,
        buttons : {
          'email-resend' : { text : 'Resend', onclick : resendEmailConfirmation },
          'email-cancel' : { text : 'Close' }
        }
      });
    });
  });
});

function fillCountryCode(oSel)
{
  var url = $('#base_url').val() + 'ajax/countryCode/' + oSel;
  $.getJSON(url, function(country){
    $('input[name="country_code"]').val(country.country_code);
    var phone = $('input[name="country_code"]').val()+'-'+$('input[name="area_code"]').val()+'-'+$('input[name="number"]').val();
    $('input[name="phone_number"]').val(phone);
  });
}
