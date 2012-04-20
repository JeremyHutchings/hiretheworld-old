$(function(){
	$('.rate-btn').click(function(ev)
	{
		ev.preventDefault();
		var rating = parseInt($(this).children('input[name="rate-value"]').val());
		if(rating)
		{
			$('input[name="rating"]').val(rating);
			$('form#rate-form').submit();
		}
	});
});