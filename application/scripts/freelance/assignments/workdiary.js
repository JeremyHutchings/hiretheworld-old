var base_url = $('#base_url').val();
var current_page = 1;
function fetchWorkdiary(id, start_date, time_scale, clear)
{
	var url = base_url + 'freelance/assignments/workdiary_ajax';
	$.get(url+'/' + id + '/' + start_date + '/' + time_scale,function(data)
	{
		if( clear )
		{
			$('#evidences').html(data);
		}
		else
		{
			$('#evidences').append(data);
		}
	});
}

$(function()
{
	var current_scale = $('input[name=scale]').val();
	var current_date = $('input[name=start_date]').val();
	var assignment_id = $('input[name=assignment_id]').val();

	$('.week-btn').click(function(ev)
	{
		ev.preventDefault();
		if( current_scale == 'week' )
			return;

		$('.' + current_scale + '-btn').parent().removeClass('current');
		$(this).parent().addClass('current');
		current_scale = 'week';

		fetchWorkdiary(assignment_id, current_date, current_scale, true);
	});

	$('.day-btn').click(function(ev)
	{
		ev.preventDefault();
		if( current_scale == 'day' )
			return;

		$('.' + current_scale + '-btn').parent().removeClass('current');
		$(this).parent().addClass('current');
		current_scale = 'day';

		fetchWorkdiary(assignment_id, current_date, current_scale, true);
	});

	$('.month-btn').click(function(ev)
	{
		ev.preventDefault();
		if( current_scale == 'month' )
			return;

		$('.' + current_scale + '-btn').parent().removeClass('current');
		$(this).parent().addClass('current');
		current_scale = 'month';

		fetchWorkdiary(assignment_id, current_date, current_scale, false);
	});


	$('.delete-btn').live('click',function(ev)
	{
		ev.preventDefault();
		alert('delete');
	});

	$('.edit-btn').live('click',function(ev)
	{
		ev.preventDefault();
		alert('edit');
	});

	// Get current evidences
	fetchWorkdiary(assignment_id, current_date, current_scale, true);

	var original_document_height = $(document).height();
	var original_window_height = $(window).height();
	var original_offset = $('.fixed').offset().top;	

	// GO BACK IN TIME... FOREVER!!
	$(window).scroll(function()
	{
		if($(window).scrollTop() == $(document).height() - $(window).height())
		{
			// @TODO change time
			// GET MORE EVIDENCE, FROM BEFORE!
			fetchWorkdiary(assignment_id, current_date, current_scale, false);
		}

		if($('.fixed').offset().top < original_offset)
		{
			$('.fixed').css('position', 'relative');
		}
		else
		{
			if($('.fixed').offset().top < $(window).scrollTop() )
			{
				$('.fixed').css('position', 'fixed');	
			}
		}
	});
});