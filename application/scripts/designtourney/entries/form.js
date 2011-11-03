function EntrySubmit(ev){  
  ev.preventDefault();
  checkUser(function(){
    var price = 0;
    var message = 'I have used Clip Art and Stock images in my design. Source URLs are :\n ';
    var i = 0;
    if( $('input[type="radio"]:checked').val() === 'original' )
    {
      $('div.source','div#clipart').remove();
    }
    ev.preventDefault();
    if( $('input[name="originality"]:checked').val() === 'clip-stock' && ( $.trim($('input[name="url[]"]').val()) !=='' ) )
    {
      for(i=0; i<$('input[name="url[]"]').length; i++)
      {
        message += $.trim($('input[name="url[]"]').eq(i).val());
        if( $('input[name="must_purchase[]"]').eq(i).is(':checked') )
        {
          price = $.trim( $('input[name="price[]"]').eq(i).val() );
          if( price !== '' )
          {
            message += ' ( Must be Purchased at $'+price+' )';
          }
          else
          {
            message += ' ( Must be Purchased - Amount not specified )';
          }
        }
        message += '\n';
      }
      $('input[name="disclaimer"]').val(message);
    }
    $('form#entry-form').submit();
  });
}

function addURLField()
{
  var url_field = $('div.source:last').clone();
  var count = $('div.source').length;
  
  //The must_purchase field needs to be incremented based on the number of sources present.
  //This is so that the labels match the checkboxes
  $('div.source:last input[type=checkbox]').attr('id', 'must_purchase[' + count + ']' );
  $('div.source:last label').attr('for', 'must_purchase[' + count + ']' );
  
  url_field.removeClass('hidden');
  if( $('div.source','div#clipart').length === 0 )
  {
    $('div#clipart').prepend(url_field);
  }
  else
  {
    $('a#add_more').before(url_field);
  }
  
  //When the "Must Purchase" checkbox is ticked, show the price field. Otherwise it should be hidden.
  $('div.source input[type=checkbox]').change(function()
  {
    if($(this).is(':checked')){
      $(this).parent().parent().find('div.price').show();
    } 
    else {
      $(this).parent().parent().find('div.price').hide(); 
    }
  });
}

$(function()
{
  contactForm.email = $('input[name = "email-confirm"]').val();
  contactForm.contact = $('input[name = "contact-complete"]').val();
  $('form#entry-form').validate();
	var source = $('div.source:first');

	$('input[type="radio"]').click(function(ev)
	{
		if( $(this).val() === 'clip-stock' )
		{
      if( $('div.source','div#clipart').length === 0 )
      {
        $('a#add_more').click();
      }
      $('div#clipart').show();
		}
		else
		{
			$('div#clipart').hide();
		}
	});

	$('#add_more').click(function(ev)
	{
		 ev.preventDefault();
     addURLField();
     $('a.remove:first').hide();
	});

  $('a.remove').live('click',function(ev)
  {
    ev.preventDefault();
    $(this).parents('div.source').remove();
  });

	$('a#submit-entry').click(EntrySubmit);

  $('input.char-count , textarea.char-count','form#entry-form').keyup(function(ev)
  {
    var current_length = $(this).val().length;
    var max_length = $(this).attr('maxlength');
    var length_remaining = max_length - current_length;
    var name = $(this).attr('name');
    var span = $('.char-count','label[for="'+name+'"]');
    span.text(max_length - current_length);
    if( length_remaining < 10 && !span.hasClass('error') )
    {
      span.addClass('error');
    }
    else if( length_remaining > 10 )
    {
      span.removeClass('error');
    }
  });
  
});
