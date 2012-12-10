$(function()
{
  var base_url = $('#base_url').val();

  $('form#email-form').validate({
    onkeyup: false,
    rules: {
      email:
      {
        remote: $('#base_url').val()+'validate/unique/email_address/',
        email: true
      }
    },
    messages: {
      'email':{
        remote: 'This email address is already registered.',
        email: 'Wrong email.'
      }
    }
  });

  $('.js-start-rating-btn').live('click', function(ev)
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
              // sync up form values
              $('#email_address').val($('#email').val());
              $('#receive-promotions').attr('checked', $('#promotions').is(':checked'));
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
                  if( err.length )
                  {
                    $('#register-error').html(err);
                    $('#register-error').fadeIn('fast');
                  }

                  $('input[name="jscheck"]').remove();
                }
              });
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

  var page = 1;
  var project_id = $('input[name="project_id"]').val();
  var code = $('input[name="code"]').val();
  var base_url = $('#base_url').val();

  getEntries(base_url + 'designtourney/hotornot/entries_ajax/' + project_id + '/' + code + '/' + page + '/', true);
});