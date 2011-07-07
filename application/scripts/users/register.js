$(function()
{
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
        equalTo: 'input[name="password"]' 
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
  $('a.btn-submit').click(function(ev)
  {
    ev.preventDefault();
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
  $('input[type="radio"]').change();
});
