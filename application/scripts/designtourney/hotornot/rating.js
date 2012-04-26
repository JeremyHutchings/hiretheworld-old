$(function(){
  var rating_clicked = false;

  $('.rate-btn').click(function(ev)
  {
    ev.preventDefault();
    if( !rating_clicked )
    {
      var rating = parseInt($(this).children('input[name="rate-value"]').val());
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

  if( $('#register-fallr').length )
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
            $('#email-form').ajaxSubmit({
              beforeSubmit: function()
              {
                $('#email-form').validate({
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
  }

  var page = 1;
  var project_id = $('input[name="project_id"]').val();
  var code = $('input[name="code"]').val();
  var base_url = $('#base_url').val();

  function getEntries(url)
  {
    $.get(url,function(data)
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


  //Expander code
  $('.expander-content').hide();

  $('.expander li#entries-button').removeClass('current');

  $('.expander').removeClass('frame light-grey');
  $('.expander').toggleClass('closed');

  var handler = expanderHandler('Hide All Entries', 'Show All Entries');
  $('.expander li#entries-button a').click(handler);
});