$(function(){
  var rating_clicked = false;

  $('.rate-btn').click(function(ev)
  {
    ev.preventDefault();
    var rating = parseInt($(this).children('input[name="rate-value"]').val());
    pushEvent('Vote for Entry', {'Rating':rating});
    if( !rating_clicked )
    {
      if(rating)
      {
        $('input[name="rating"]').val(rating);
        $('form#rate-form').submit();
      }
      rating_clicked = true;
    }
  });

  $('.rate-btn').hover(function()
  {
    $(this).addClass('hover');
  },function()
  {
    $(this).removeClass('hover');
  });

  if( $('#email-fallr').length )
  {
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
          text: 'Submit!',
          onclick: function()
          {
            var project_id = $('input[name="project_id"]').val();
            var code = $('input[name="code"]').val();

            $.ajaxSetup({ cache: false });
            $('#email-form').ajaxSubmit({
              url: $('#base_url').val() + 'designtourney/hotornot/registerUserEmail/' + project_id + '/' + code + '/',
              type: 'POST',
              dataType: 'json',
              beforeSubmit: function()
              {
                $('#email-form').validate({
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
                return $('#email-form').valid();
              },
              success: function(data)
              {
                $.fallr('hide');
              }
            });
          }
        },
        button2: { text: 'Skip' }
      }
    });

    $('.register-btn').live('click', function(ev)
    {
      ev.preventDefault();
      $.fallr('hide', function()
      {
        $.fallr('show',
        {
          content: $('form#register-form'),
          position: 'center',
          icon: 'chat',
          width: '485px',
          buttons:
          {
            button1:
            {
              text: 'Register!',
              onclick: function()
              {
                $('form#register-form').append($('<input type="hidden" name="jscheck" />').val($('#email_address').val()));

                $('form#register-form').ajaxSubmit(
                {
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
                      $.fallr('hide');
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
            button2: {text: 'Skip'}
          }
        });
      });
    });
  }


  var page = 1;
  var project_id = $('input[name="project_id"]').val();
  var code = $('input[name="code"]').val();
  var base_url = $('#base_url').val();
  getEntries(base_url + 'designtourney/hotornot/entries_ajax/' + project_id + '/' + code + '/' + page + '/', false);

  //Expander code
  $('#entries-button').click(function(ev) {
    ev.preventDefault();
    $(this).toggleClass('closed');
    $('.expander-content').slideToggle();

    // We just changed it to closed, change classes, etc to match
    $(this).html(($(this).hasClass('closed')) ? 'Hide All Entries' : 'Show All Entries');

  });
});