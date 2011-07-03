$(function()
{
  $('input[name="all"]').click(function(ev) 
	{
		if( $(this).is(':checked') )
			$('input[type="checkbox"]').attr('checked','checked');
		else
			$('input[type="checkbox"]').attr('checked','');
	});
});