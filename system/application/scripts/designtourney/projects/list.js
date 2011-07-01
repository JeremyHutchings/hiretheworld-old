$(function()
{
	$('.confirm').click(function(ev)
	{
		if( ! $(this).parent().children('input[type="checkbox"]').is(':checked') )
		{
			ev.preventDefault();
			alert('You must accept the Contract, in order to proceed');
		}
			
	});
	
  $('a#filter_link').click(function(ev)
  {
    ev.preventDefault();
    $('div.filter').toggle();
  });

  $('div.project-category:last').addClass('last');
});
