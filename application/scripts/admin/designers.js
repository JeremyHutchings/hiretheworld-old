$(function()
{
	$('table').tablesorter({ 
        headers: {
			5: {sorter: 'usLongDate'}
		},
		sortList: [[7,1]]
    }); 
	var total =parseInt( $('tbody tr').length );
	var confirmed = parseInt( $('td.confirmed').length );
	var non_confirmed = parseInt( total-confirmed );
	$('#total').text(total);
	$('#confirmed').text(confirmed);
	$('#non-confirmed').text(non_confirmed);
});
