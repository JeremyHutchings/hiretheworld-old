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
        entries.find('.no-activity-message').hide();
        entries.find('.no-activities').show();
        break;
      case 'c':
        entries.find('.no-activity-message').hide();
        entries.find('.activity-instance').hide();
        entries.find('.activity-instance[activity-type="design"]').show();
        entries.find('.activity-instance[activity-type="idea"]').show();
        if ( $('.activity-instance:visible').length == 0 )
          entries.find('.no-contests').show();
        break;
      case 'd':
        entries.find('.no-activity-message').hide();
        entries.find('.activity-instance').hide();
        entries.find('.activity-instance[activity-type="design"]').show();
        if ( $('.activity-instance:visible').length == 0 )
          entries.find('.no-design-contests').show();
        break;
        break;
      case 'i':
        entries.find('.no-activity-message').hide();
        entries.find('.activity-instance').hide();
        entries.find('.activity-instance[activity-type="idea"]').show();
        if ( $('.activity-instance:visible').length == 0 )
          entries.find('.no-idea-contests').show();
        break;
        break;
      case 'oc':
        entries.find('.no-activity-message').hide();
        entries.find('.activity-instance').hide();
        entries.find('.activity-instance[activity-type="design"]').show();
        entries.find('.activity-instance[activity-type="idea"]').show();
        entries.find('.activity-instance[status="Closed"]').hide();
        if ( $('.activity-instance:visible').length == 0 )
          entries.find('.no-open-contests').show();
        break;
        break;
      case 'cc':
        entries.find('.no-activity-message').hide();
        entries.find('.activity-instance').hide();
        entries.find('.activity-instance[activity-type="design"]').show();
        entries.find('.activity-instance[activity-type="idea"]').show();
        entries.find('.activity-instance[status="Open"]').hide();
        if ( $('.activity-instance:visible').length == 0 )
          entries.find('.no-closed-contests').show();
        break;
        break;
      case 'j':
        entries.find('.no-activity-message').hide();
        entries.find('.activity-instance').hide();
        entries.find('.activity-instance[activity-type="job"]').show();
        if ( $('.activity-instance:visible').length == 0 )
          entries.find('.no-jobs').show();
        break;
        break;
      case 'oj':
        entries.find('.no-activity-message').hide();
        entries.find('.activity-instance').hide();
        entries.find('.activity-instance[activity-type="job"]').show();
        entries.find('.activity-instance[status="Closed"]').hide();
        if ( $('.activity-instance:visible').length == 0 )
          entries.find('.no-open-jobs').show();
        break;
        break;
      case 'cj':
        entries.find('.no-activity-message').hide();
        entries.find('.activity-instance').hide();
        entries.find('.activity-instance[activity-type="job"]').show();
        entries.find('.activity-instance[status="Open"]').hide();
        if ( $('.activity-instance:visible').length == 0 )
          entries.find('.no-closed-jobs').show();
        break;
        break;
    }
		$('#current_filter').val(filter);
	});	
	
  $(window).bind('load', function() {
  
    
  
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