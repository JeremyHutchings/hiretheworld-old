$(function()
{
	$('a.cashout').click(function(ev)
	{
		ev.preventDefault();
		var type = $(this).attr('title');
		var address = '';
		if( type == 'Western Union' )
			var address = prompt('Please Type in your full name and address below','Full Name - Address');
		else
			var address = prompt('Please type in your registered email address with '+type);
    if(address)
    {
		  $('input[name="type"]').val(type);
		  $('input[name="address"]').val(address);
		  $('form#cashout-form').submit();
    }
	});
	
});
