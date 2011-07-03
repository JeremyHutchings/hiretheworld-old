$(function()
{
  $('form#interview-form').validate();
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
	
  $('a.scroll-to-interview-thread').click(function() {
     var elementClicked = $(this).attr("href");
     var destination = $(elementClicked).offset().top;
     $("html:not(:animated),body:not(:animated)").animate({ scrollTop: destination + $('#interview-thread').height()}, 500 );
     return false;
  });

  $('a.interview').live('click',function(ev)
  {
    ev.preventDefault();
    $('textarea[name="body"]').focus();
    var top = $('textarea[name="body"]').offset().top - 50;
	  $('html,body').animate({'scrollTop' :top}, 500);
  });

  $('a.btn-send').click(function(ev)
  {
    ev.preventDefault();
    $('form#interview-form').submit();
  });
});

