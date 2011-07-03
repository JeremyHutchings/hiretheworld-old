$(function()
{
	$('.help').tooltip({ position: "center right", offset:[0,10]});
	$('label.required').append('<span>&nbsp;*</span>');

	$('form#video-form').validate({
		rules: {
			title: {
				maxlength: 60
			},
			description: {
				minlength: 75,
				maxlength: 5000
			},
			tags: {
				maxlength: 500
			}
		}	
	});
	
	function stripForm()
	{
		$('form#video-form').hide('fast');
		$('form#video-form').find('input,textarea,select').not('input[name="file"],input[name="token"]').remove();
	}
	
	function getYoutubeCreds()
	{
		var url = $('form#video-form').attr('action');
		$.post( 
			url, 
			{
				genre_id: $('select[name="genre_id"]').val(),
				rating_id: $('select[name="rating_id"]').val(),
				tags: $('textarea[name="tags"]').val(),
				id: $('input[name="id"]').val(),
				user_id: $('input[name="user_id"]').val(),
				contest_id: $('input[name="contest_id"]').val(),
				title: $('input[name="title"]').val(), 
				description: $('textarea[name="description"]').val()
			}, 
			function(data)
			{	
				$('form#video-form').attr('action',data.action);
				$('form#video-form').append('<input type="hidden" name="token" value="'+data.token+'" />');	
				$('form#video-form').append('<input type="hidden" name="credits_set" value="true" />');	
				stripForm();
				$('form#video-form').submit();
			}
			,"json");
	}
	
	$('a#submit-form').click(function(ev)
	{
		ev.preventDefault();
		if( $('form#video-form').valid() )
		{ 
			$('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
			var url = $('#base_url').val()+'viral-contests/entries/setThumbnail/'+$('#contest-id').val();
			$.ajaxFileUpload({
					url:url,
					secureuri:true,
					fileElementId:'thumbnail',
					dataType: 'json',
					success: function (data, status)
					{
						$('form#video-form').append('<input type="hidden" name="id" value="'+data.entry_id+'" />');
						getYoutubeCreds();
					},
					error: function (data, status, e)
					{
						alert(e);
					}
				});
		} 
	});
	
	$('.limit').keyup(function(ev)
	{
		var count = $(this).val().length,
				limit = $(this).attr('maxlength'),
				left = limit - count + ' characters left',
				parent_div = $(this).parent();
		if( count === limit )
		{
			ev.preventDefault();
		}
		$('.counter',parent_div).html(left); 
	});

});