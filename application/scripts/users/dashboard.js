$(function()
{
  console.log('hi');

  var user_id = $('input[name="user_id"][type="hidden"]').val();
  $('form#email-form').validate(
  {
    rules:
    {
      email_address: 
      {
        remote: $('#base_url').val()+'validate/unique/email_address/'+user_id+'/' 
      }
    },
    messages:
    {
      email_address: 
      {
        remote: 'Email address already exists' 
      }
    }
  });
  $('#confirm-email-box').dialog(
  {
    autoOpen: false,
    height: 400,
    width:750,
    modal: true,
    draggable: true,
    hide: 'slide',
    title: 'Confirm your email address',
    buttons: 
    {
      'Close': function()
      {
        $(this).dialog('close');
      }
    }
  });
  $('a#confirm-email').click(function(ev)
  {
    ev.preventDefault();
    $('div#confirm-email-box').dialog('open');
  });
  $('a.confirm-email').click(function(ev)
  {
    ev.preventDefault();
    $('div#confirm-email-box').dialog('open');
  });
  $('a#submit-form').click(function(ev)
  {
    ev.preventDefault();
    $('form#email-form').submit();
  });
  var w = $(".progressFill").parent().width()*$("#completeness").val();
  $(".progressFill").width(w).show();
});
