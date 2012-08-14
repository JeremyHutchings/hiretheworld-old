$(function()
{
	$('a.link').click(function(ev)
	{
		var base_url = $('#base_url').val();
		ev.preventDefault();
		var index = $('a.link').index(this);
		var top = $('a.section').eq(index).offset().top;
		$('html,body').animate({'scrollTop' :top}, 1000);
	});
});