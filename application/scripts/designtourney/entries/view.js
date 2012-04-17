$(function(ev)
{
	if( $('input[name="entry_number"]').length == 1 )
		$('textarea[name="body"]','form#formcomment-form"').val('Regarding Entry #'+$('input[name="entry_number"]').val()+': ');
  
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

});
