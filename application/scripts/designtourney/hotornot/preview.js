$(function()
{
  var registering = false;
  var base_url = $('#base_url').val();

	$('.js-start-rating-btn').click(function(ev)
	{
		if( $('input[name="islogged"]').val() == 0 )
		{
      ev.preventDefault();
      href = $('input[name="rate_link"]').val();

      $.fallr('show',
      {
        content: $('div#start-fallr'),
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
              if( registering )
              {
                $('form#register-form').append($('<input type="hidden" name="jscheck" />').val($('#email_address').val()));

                $('form#register-form').ajaxSubmit({
                  url: base_url + 'users/add/true/',
                  type: 'POST',
                  dataType: 'json',
                  beforeSubmit: function()
                  {
                    $('#register-form').validate({
                     rules:
                        {
                          user_name:
                          {
                            remote: $('#base_url').val()+'validate/username/'
                          },
                          email_address:
                          {
                            remote: $('#base_url').val()+'validate/unique/email_address/'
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
                    return $('#register-form').valid();
                  },
                  success: function(data)
                  {
                    if( data.response == true)
                    {
                      window.location = href;
                    }
                    
                    $('input[name="jscheck"]').remove();
                  },
                  error: function(xhr, options, err)
                  {
                    console.log(xhr);
                    if( err.length )
                    {
                      $('#register-error').html(err);
                      $('#register-error').fadeIn('fast');
                    }

                    $('input[name="jscheck"]').remove();
                  }
                });
              }
              else
              {
                if( $('#email-form').find('input[name="email"]').val() != "" )
                {
                  $('#email-form').submit();
                }                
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

  $('.login-btn').live('click', function()
  {
    $.ajax({
      url: '/users/processLogin/false/true',
      data: $('form#login-form').serialize(),
      type: 'POST',
      dataType: 'json',
      success: function(data)
      {
        if( data.email.length )
        {
          window.location = $('input[name="rate_link"]').val();
        }
      },
      error: function(xhr, options, err)
      {
        if( err.length )
        {
          $('#login-error').html(err);
          $('#login-error').fadeIn('fast');
        }
      }
    });
  });

  $('.register-btn').live('click', function(ev)
  {
    ev.preventDefault();
    $('#login-div').fadeOut('fast',function()
    {
      $('#register-div').fadeIn('fast');
      registering = true;
    });
  });
});