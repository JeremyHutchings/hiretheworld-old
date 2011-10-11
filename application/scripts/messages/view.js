$(function()
{
  $('form#message-form').validate(
  {
    submitHandler: function(form)
    {
      $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
      $(form).ajaxSubmit(
      {
        dataType: 'json',
        success: function(data)
        {
          if( data.response == true )
          {
            $(form).clearForm();
            $.modal.close();
            location.reload();
          }
          else
          {
            $.modal.close();
          }
        }
      });
    }
  });
	$('div.full-message').not(':last').hide();
  $('div.sender').css('color','#3cb878')
  $('div.sender.viewer').css('color','#f06eaa');
  $('div.excerpt:last').hide();
  $('div.filler:last').show();
//	var top = $('div.full-message:last').offset().top - 100;
//	$('html,body').animate({'scrollTop' :top}, 1000);
	$('div.short-message:last').hide();
  $('div.sender:last').addClass('append-bottom');
	$('div.clickable').click(function(ev)
	{
    ev.preventDefault();
    if( $(this).hasClass('excerpt') || $(this).hasClass('filler') )
      $(this).prevAll('div.sender').click();
    else
    {
    
      var excerpt = $(this).nextAll('div.excerpt');
      var filler = $(this).nextAll('div.filler');
      var full_message = $(this).nextAll('div.full-message');
      if( excerpt.is(':visible') )
      {
		    excerpt.hide();
        filler.show();
        full_message.show();
        $(this).parent().children('div.sender').addClass('append-bottom');
      }
      else
      {
        full_message.hide();
        filler.hide();
        excerpt.show();
        $(this).parent().children('div.sender').removeClass('append-bottom');
      }
    }
	});
  $('a.reply').click(function(ev)
  {
    ev.preventDefault();
    $('textarea[name="body"]').focus(); 
    var top = $('textarea[name="body"]').offset().top;
	  $('html,body').animate({'scrollTop' :top}, 500);
  })
  $('a.btn-send').click(function(ev)
  {
    ev.preventDefault();
    $('form#message-form').submit();
  }); 
});
