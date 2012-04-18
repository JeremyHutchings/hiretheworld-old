$(function()
{


	$('.js-start-rating-btn').click(function(ev)
	{
		if( $('input[name="islogged"]').val() == 0 )
		{
      ev.preventDefault();
      $.fallr('show',
      {
        content: $('form#email-form'),
        position: 'center',
        icon: 'chat',
        width: '485px',
        buttons:
        {
          button1:
          {
            text: 'Start Rating!',
            onclick: function()
            {
              if( $('#email-form').find('input[name="email"]').val() != "" )
              {
                $('#email-form').submit();
              }
            }
          }
        }
      }, function()
      {
        $('form#email-form').validate({
          onkeyup: false,
          rules: {
            'email':{
              required: true,
              email: true
            }
          },
          messages: {
            'email':{
              email: 'Wrong email.'
            }
          }

        });
      });
		}
	});
});