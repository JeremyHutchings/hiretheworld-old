$(function()
{
	if( $('input[name="allow_edit"]').val() == 1 )
	{
		$('.editsmall,.editbig').hover(
			function(){
				$(this).css({'cursor':'pointer','color':'#FFCC00'})
			},
			function() {
				$(this).css({'cursor':'pointer','color':''})
			});
		$('.editbig').editable($('#base_url').val()+'designtourney/projects/update', {
			type: 'textarea',		
			indicator : 'Saving...',
			tooltip   : 'Click to edit...',
			submit: 'Save',
			cancel: 'Cancel',
			width: 590,
			id: 'field',
			submitdata: {'id': $('input[name="project_id"]').val()},
			onblur: 'ignore'
		 });
		$('.editsmall').editable($('#base_url').val()+'designtourney/projects/update', {
			type: 'textarea',		
			indicator : 'Saving...',
			tooltip   : 'Click to edit...',
			submit: 'Save',
			cancel: 'Cancel',
			width: 190,
			id: 'field',
			submitdata: {'id': $('input[name="project_id"]').val()},
			onblur: 'ignore'
		 });
	}

});