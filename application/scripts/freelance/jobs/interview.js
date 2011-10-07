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
  var height = $('div#application-page').height()-20;
  var allowedHeight = $('div#left-col').height() - 118;
  var currentHeight = $('div#application-page').height();
  if( $('div#application-page').height() > allowedHeight ) 
  {
    $this.('div#application-page').height(allowedHeight);
    $('a#read-more').show();
  }

  $("a#read-more").live('click', function(ev){
    ev.preventDefault();
    if(currentHeight > allowedHeight){
      $('div#application-page').height(height);
      document.getElementById('read-more').innerHTML = 'Close';
      currentHeight = allowedHeight;
    }
    else
    {
      $('div#application-page').height(allowedHeight);
      document.getElementById('read-more').innerHTML = 'Read More';
      currentHeight = height;
    }
  });
});



