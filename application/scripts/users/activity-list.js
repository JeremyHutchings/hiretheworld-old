function oldestFirst () {
	$('.activity-instance').sortElements(function(a,b){
		return $(a).attr('id') < $(b).attr('id') ? 1 : -1;
	});
}

function newestFirst () {
	$('.activity-instance').sortElements(function(a,b){
		return $(a).attr('id') > $(b).attr('id') ? 1 : -1;
	});
}

$(function()
{			
	$('#current_filter').val('all');
	
	$('select[name="entry_filter"]').change(function(ev)
	{
		var filter = $(this).val(),
			entries = $('#activity-list');
		
		switch( filter ) {
      case 'all':
        entries.find('.activity-instance').show();
        break;
      case 'c':
        entries.find('.activity-instance').hide();
        entries.find('.activity-instance[activity-type="design"]').show();
        entries.find('.activity-instance[activity-type="idea"]').show();
        break;
      case 'd':
        entries.find('.activity-instance').hide();
        entries.find('.activity-instance[activity-type="design"]').show();
        break;
      case 'i':
        entries.find('.activity-instance').hide();
        entries.find('.activity-instance[activity-type="idea"]').show();
        break;
      case 'oc':
        entries.find('.activity-instance').hide();
        entries.find('.activity-instance[activity-type="design"]').show();
        entries.find('.activity-instance[activity-type="idea"]').show();
        entries.find('.activity-instance[status="Closed"]').hide();
        break;
      case 'cc':
        entries.find('.activity-instance').hide();
        entries.find('.activity-instance[activity-type="design"]').show();
        entries.find('.activity-instance[activity-type="idea"]').show();
        entries.find('.activity-instance[status="Open"]').hide();
        break;
      case 'j':
        entries.find('.activity-instance').hide();
        entries.find('.activity-instance[activity-type="job"]').show();
        break;
      case 'oj':
        entries.find('.activity-instance').hide();
        entries.find('.activity-instance[activity-type="job"]').show();
        entries.find('.activity-instance[status="Closed"]').hide();
        break;
      case 'cj':
        entries.find('.activity-instance').hide();
        entries.find('.activity-instance[activity-type="job"]').show();
        entries.find('.activity-instance[status="Open"]').hide();
        break;
    }
		$('#current_filter').val(filter);
	});	
	
	
	$('select[name="entry_sorter"]').change(function(ev){
		var order = $(this).val();
    switch (order) {
      case "desc":
        newestFirst();
        break;
      case "asc":
        oldestFirst();
        break;
    }	
	});
});