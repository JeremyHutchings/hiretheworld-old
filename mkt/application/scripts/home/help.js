$(function()
{
	$('a.question').click(function(ev)
	{
		ev.preventDefault();
		var index = $('a.question').index(this);
		var top = $('a.answer').eq(index).offset().top;
		$('html,body').animate({'scrollTop' :top}, 1000);
	});
});