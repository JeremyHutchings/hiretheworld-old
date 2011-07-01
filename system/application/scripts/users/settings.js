$(function()
{
	$('#save').click(function(ev)
	{
		ev.preventDefault();
		$('form').submit();
	});

    //  Display/Hide the form for file upload
  $('input[type="radio"]:last').click(function(ev)
	{
		$('#own_avatar').fadeIn('slow');
		$('input[name="custom_avatar"]').val('1');
	});
	
	$('input[type="radio"]').not(':last').click(function(ev)
	{
		$('input[name="custom_avatar"]').val('0');
		$('#own_avatar').fadeOut('slow');
	});
	
	if($('input[type="radio"]:last').is(':checked'))
	{
		$('input[name="custom_avatar"]').val('1');
		$('#own_avatar').show();
	}
});
