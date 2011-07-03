$(function()
{
	$('.help').tooltip({position: "center right",offset:[0,10]});
	$('label.required').append('<span>&nbsp;*</span>');

	$('form#pitch-form').validate();

	$('a#submit-form').click(function(ev)
	{
		ev.preventDefault();
		$('form#pitch-form').submit(); 
	});

	$('.limit').keyup(function(ev)
	{
		var count = $(this).val().length,
				limit = $(this).attr('maxlength');
		if ( count === limit )
		{
			ev.preventDefault();
		}
		var left = limit - count + ' characters left';
		var parent_div = $(this).parent();
		$('.counter',parent_div).html(left); 
	});
});