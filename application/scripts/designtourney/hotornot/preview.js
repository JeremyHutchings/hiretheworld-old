$(function()
{
  var registering = false;
  var base_url = $('#base_url').val();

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


  var page = 1;
  var project_id = $('input[name="project_id"]').val();
  var code = $('input[name="code"]').val();
  var base_url = $('#base_url').val();

  function getEntries(url)
  {
    $.get(url  + '?preview=true',function(data)
    {
      $('#entries').html(data);

      $('.user-rating').qtip({
        content: 'Your Rating',
        style : {
          classes : 'ui-tooltip-dark ui-tooltip-rounded vote-qtip',
        },
        position :
        {
          my: 'right center',
          at: 'left center',
        },
        hide: {
          delay: 100,
          fixed: true
        }
      });

      $('.average-rating').qtip({
        content: 'Average Rating',
        style : {
          classes : 'ui-tooltip-dark ui-tooltip-rounded vote-qtip',
        },
        position :
        {
          my: 'left center',
          at: 'right center',
        },
        hide: {
          delay: 100,
          fixed: true
        }
      });

    });
  }

  getEntries(base_url + 'designtourney/hotornot/entries_ajax/' + project_id + '/' + code + '/' + page + '/');

  $('.pagination a').live('click',function(ev)
  {
    ev.preventDefault();
    getEntries($(this).attr('href'));
  });

});