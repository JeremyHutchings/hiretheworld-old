$(function()
{
	$('table').tablesorter({ 
        headers: {
			3: {sorter: 'usLongDate'},
			4: {sorter: 'usLongDate'}
		}
    }); 
	$('input.datepicker').datepicker({ dateFormat: 'yy-mm-dd' });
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
	$('input[name="export-projects"]').click(function(ev)
	{
		ev.preventDefault();
		if( $('form#excel-projects-form').children().length > 1 )
		{
			$('form#excel-projects-form').children().not(this).remove();
		}
		if( $('input[name="all"]:checked').length == 1 )
		{
			var $all = $('<input type="hidden" name="all" value="1" />');
			$(this).before($all);
		}
		var $month = $('<input type="hidden" name="month" value="'+$('select[name="month"]').val()+'" />');
		$(this).before($month);
		var $year = $('<input type="hidden" name="year" value="'+$('select[name="year"]').val()+'" />');
		$(this).before($year);
		$('form#excel-projects-form').submit();
		
	});
	
});
