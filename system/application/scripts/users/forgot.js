$(function()
{
  $('form#forgot-form').validate({
    rules:
    {
      email_address:
      {
        required: true,
        email: true,
        remote: $('#base_url').val()+'validate/emailExists' 
      }
    },
    messages:
    {
      email_address:
      {
        remote: 'Email address does not exist' 
      }
    }
  });
	$('a.action').click(function(ev)
	{
		ev.preventDefault();
    $('form#forgot-form').submit();	
  });
})
