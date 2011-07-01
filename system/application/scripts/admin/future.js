$(function()
{
	$('table').tablesorter({ 
        headers: {
			3: {sorter: 'usLongDate'}
		}
    }); 
	$('a.details').cluetip({
		activation: 'click',
		sticky: true,
		splitTitle: '|', 
		arrows: true, 
		dropShadow: false, 
		leftOffset: 20,
		positionBy: 'auto',
		closePosition: 'bottom',
		cluetipClass: 'jtip'}
	);
  $('.delete').click(function(ev)
  {
    if( !confirm('Are you sure you want to delete this project?') )
      ev.preventDefault();
  });
  
  $('.publish').click(function(ev)
  {
    if( !confirm('Are you sure you want to publish this project?') )
      ev.preventDefault();
  });
});
