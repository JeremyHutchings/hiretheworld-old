$(function()
{
	$('table').tablesorter({ 
		sortList: [[4,1]]
    }); 
	$('table tr:odd').children('td').css('backgroundColor','#CCCCCC');
	var total =parseInt( $('tbody tr').length );
	var referred = parseInt( $('td.referred').length );
	var not_referred = parseInt( total-referred );
	$('#total').text(total);
	$('#referred').text(referred);
	$('#not-referred').text(not_referred);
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
});
