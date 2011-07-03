$(function()
{
	$('table').tablesorter(
  { 
    headers: 
    {
		  5: {sorter: 'usLongDate'}
		},
		sortList: [[6,1]],
    widthFixed: true
    }); 
	var total =parseInt( $('tbody tr').length );
	var started = parseInt( $('td.started').length );
	var not_started = parseInt( total - started );
	$('#total').text(total);
	$('#started').text(started);
	$('#not-started').text(not_started);
});
