$(function()
{
  $('form#entry-form').validate();

	var source = $('div.source:first');

	$('input[type="radio"]').click(function(ev)
	{
		if( $(this).val() == 'clip-stock' )
		{
      if( $('div.source','div#clipart').length == 0 )
        $('a#add_more').click();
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

	$('a#submit-entry').click(function(ev)
	{
    if( $('input[type="radio"]:checked').val() == 'original' )
      $('div.source','div#clipart').remove();
		ev.preventDefault();
		if( $('input[name="originality"]:checked').val() == 'clip-stock' && ( $.trim($('input[name="url[]"]').val()) !='' ) )
		{
			var message = 'I have used Clip Art and Stock images in my design. Source URLs are :<br /> ';
			for(var i=0; i<$('input[name="url[]"]').length; i++)
			{
				message += $.trim($('input[name="url[]"]').eq(i).val());
				if( $('input[name="must_purchase[]"]').eq(i).is(':checked') )
				{
					var price = $.trim( $('input[name="price[]"]').eq(i).val() );
					if( price != '' )
						message += ' ( Must be Purchased at $'+price+' )';
					else
						message += ' ( Must be Purchased - Amount not specified )';
					message += '<br />';
				}
			}
			$('input[name="disclaimer"]').val(message);
		}
    // if( $(!'input[name="printer_safe"]:checked') {
      // message
    // }
		$('form#entry-form').submit();
	});

  $('input.char-count , textarea.char-count','form#entry-form').keyup(function(ev)
  {
    var current_length = $(this).val().length;
    var max_length = $(this).attr('maxlength');
    var length_remaining = max_length - current_length;
    var name = $(this).attr('name');
    var span = $('.char-count','label[for="'+name+'"]');
    span.text(max_length - current_length);
    if( length_remaining < 10 && !span.hasClass('error') )
      span.addClass('error');
    else if( length_remaining > 10 )
      span.removeClass('error');
  });

});

function addURLField()
{
  var url_field = $('div.source:last').clone(); 
  url_field.removeClass('hidden');
  if( $('div.source','div#clipart').length == 0 )
    $('div#clipart').prepend(url_field);
  else
    $('a#add_more').before(url_field);
}
