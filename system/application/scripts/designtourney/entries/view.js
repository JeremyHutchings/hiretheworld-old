$(function(ev)
{
	if( $('input[name="entry_number"]').length == 1 )
		$('textarea[name="body"]','form#formcomment-form"').val('Regarding Entry #'+$('input[name="entry_number"]').val()+': ');

  $('a.btn-post-comment').click(function(ev)
  {
    ev.preventDefault();
    $(this).parents('form').submit();
  });
  
  $('img.entry').imgCenter(
  {
    centerVertical: false,
    scaleToFit: false 
  }).show();

  $('a#comment').click(function(ev)
  {
    ev.preventDefault();
    var value = $('textarea').val();
    $('textarea','form#formcomment-form').val('').focus().val(value);
  })

  $('a#message-designer').click(function(ev)
  {
    ev.preventDefault();
    var receiver = $(this).nextAll('input[name="receiver_name"]').first().val();
    var receiver_id = $(this).nextAll('input[name="receiver_id"]').first().val();
    $('input[name="receiver_id"]','form#message-form').val(receiver_id);
    $('#message-box').dialog('option','title','Send '+receiver+' a message');
    $('#message-box').dialog('open'); 
  });
});
