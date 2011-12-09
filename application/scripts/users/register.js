$(function()
{
  $('input[name="user_type_id"]').live('click', function(ev) {
    if ( $('#user_type_id_2').is(':checked') ) {
      $('#employer-banner').addClass('hidden');
      $('#contractor-banner').removeClass('hidden');
    } else {
      $('#employer-banner').removeClass('hidden');
      $('#contractor-banner').addClass('hidden');
    }
  });
  
  $('form#register-form').validate(
  {
    rules:
    {
      user_name:
      {
        remote: $('#base_url').val()+'validate/username' 
      },
      email_address:
      {
        remote: $('#base_url').val()+'validate/unique/email_address'
      },
      confirm_password:
      {
        equalTo: 'input[name="password"].register-input'
      },
      interested:
      {
        required: '#provider_type:checked' 
      }
    },
    messages:
    {
      email_address:
      {
        remote: 'This email address is already registered.' 
      },
      user_name:
      {
        remote: jQuery.format("{0}") 
      }
    }
  });
  
  $('a.btn-submit').click(function(ev) {
    /* 
     * adds a copy of their email address to jscheck to be checked on the server
     * if email address === jscheck, then the users has submited the form by 
     * clicking on the submit button 
     */
    ev.preventDefault();
    $('form#register-form').append($('<input type="hidden" name="jscheck" />').val($('#email_address').val()));
    $('form#register-form').submit();
  });
  
  $('input#user_type_id_2').click(function(ev) 
  {
    $('#newsletter').attr('checked','');  
  });
  
  $('input#user_type_id_1').click(function(ev) 
  {
    $('#newsletter').attr('checked','checked');  
  });

  $('select[name="organisation_id"]').change(function(ev){
    if( $('select[name="organisation_id"]').val() == 'other' )
      $('div#other-organisation').show();
    else
      $('div#other-organisation').hide();
  })

  $('input[type="radio"]:checked').click();
});
