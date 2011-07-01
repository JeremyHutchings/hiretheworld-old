$(function()
{
	$('table').tablesorter({ 
		headers: {
			2: {sorter: 'usLongDate'}
		},				   
		sortList: [[4,1]]
    }); 
});
