$(function()
{


	$('.js-start-rating-btn').click(function(ev)
	{
		if( $('input[name="islogged"]').val() == 0 )
		{
      ev.preventDefault();
      href = $(this).attr('href');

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
          },
          button2:
          {
            text: 'Skip',
            onclick: function()
            {
              window.location = href;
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