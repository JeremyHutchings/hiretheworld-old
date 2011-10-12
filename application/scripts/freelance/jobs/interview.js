$(function()
{
  $('form#message-form').validate();
	$('div.full-comment').not(':last').hide();
  $('div.excerpt:last').hide();
  $('div.filler:last').show();
	$('div.short-comment:last').hide();
	$('div.clickable').click(function(ev)
	{
    ev.preventDefault();
    if( $(this).hasClass('excerpt') || $(this).hasClass('filler') )
      $(this).prevAll('div.sender').click();
    else
    {

      var excerpt = $(this).nextAll('div.excerpt');
      var filler = $(this).nextAll('div.filler');
      var full_message = $(this).nextAll('div.full-comment');
      if( excerpt.is(':visible') )
      {
		    excerpt.hide();
        filler.show();
        full_message.show();
      }
      else
      {
        full_message.hide();
        filler.hide();
        excerpt.show();
      }
    }
	});

  $('textarea.send-message').live('click',function(ev)
  {
    ev.preventDefault();
    $('textarea[name="body"]').focus();
    var top = $('textarea[name="body"]').offset().top - 50;
	  $('html,body').animate({'scrollTop' :top}, 500);
  });


  $(document).ready(function(){
    $('div.interview').scrollTop($('div.interview-thread').height());
  })
  

  $('a.btn-send').click(function(ev)
  {
    ev.preventDefault();
    $('form#message-form').submit();
  });
  
  $('a.btn-submit').live('click',function(ev)
  {
    ev.preventDefault();
    $('form#form').validate(
        {
          onkeyup: false,
          rules:
          {
            'password':
            {
              remote: $('#base_url').val()+'freelance/validate/password/'
            },
            'amount':
            {
              required: true,
              number: true,
              min: 0.01,
              max: 1000000
            }
          },
          messages:
          {
            'password':
            {
              remote: 'Invalid password'
            },
            'amount':
            {
              min: 'Amount paid must be greater than $0',
              max: 'Amount paid must not exceed $1,000,000'
            }
          }
        }
      );
    $('form#form').submit();
  });  
  
  var originalHeight = $('div#coverletter-content').height()-20;
  var allowedHeight = $('div#left-col').parent().height() - $('div#application-header').height() - 60;
  var currentHeight = 0;
  if( $('div#coverletter-content').height() > allowedHeight ) 
  {
    $('div#coverletter-content').height(allowedHeight);
    $('a#read-more').show();
  }

  $("a#read-more").live('click', function(ev){
    ev.preventDefault();
    if(currentHeight > allowedHeight){
      currentHeight = allowedHeight;
      $('a#read-more').html('Read More');
    }
    else {
      currentHeight = originalHeight;
      $('a#read-more').html('Close');
    }
    $('div#coverletter-content').height(currentHeight);
  });
});



