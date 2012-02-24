var base_url = $('#base_url').val();
var current_page = 0;
var original_header_offset = $('.fixed').offset().top;	
var current_date;
var current_scale;

function fetchWorkdiary(id, start_date, time_scale, clear, options)
{
	current_page++;
	var url = base_url + 'freelance/assignments/workdiary_ajax';
	$.get(url+'/' + id + '/' + start_date + '/' + time_scale + '/' + current_page, options, function(data)
	{
		if( clear )
		{
			$('#evidences').html(data);

			// If we are down the page, come to the top since the diary
			// has been reset
			if( $(window).scrollTop() >  original_header_offset )
			{
				$(window).scrollTop(original_header_offset - 50);
			}
		}
		else
		{
			$('#evidences').append(data);
		}
		if($('input[name=new_date]').val())
		{

			current_date = $('input[name=new_date]').val();
			current_page = 1;
			
			$('input[name=new_date]').remove();
		}

		$('.date-picker').val(current_date);
	});
}

$(function()
{
	current_scale = $('input[name=scale]').val();
	current_date = $('input[name=start_date]').val();

	var assignment_id = $('input[name=assignment_id]').val();
	var monthNames = [ "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December" ];
	
	$('.prev-day').click(function()
	{
		var date = new Date(current_date);
		var new_date = new Date();
		new_date.setDate(date.getDate() - 1);
		current_date = monthNames[new_date.getMonth()] + ' ' + new_date.getDate() + ',' + new_date.getFullYear();
		current_page = 0;

		fetchWorkdiary(assignment_id, current_date, current_scale, true);
	});
	
	$('.next-day').click(function()
	{
		var date = new Date(current_date);
		var new_date = new Date();
		new_date.setDate(date.getDate() + 1);
		current_date = monthNames[new_date.getMonth()] + ' ' + new_date.getDate() + ',' + new_date.getFullYear();
		current_page = 0;

		fetchWorkdiary(assignment_id, current_date, current_scale, true, {direction: 'forward'});
	});

	$('.prev-btn').click(function()
	{
		if(current_scale == 'day')
		{
			$('.prev-day').click();
		}
	});
	$('.next-btn').click(function()
	{
		if(current_scale == 'day')
		{
			$('.next-day').click();
		}
	});

	$('.week-btn').click(function(ev)
	{
		ev.preventDefault();
		if( current_scale == 'week' )
			return;

		$('.' + current_scale + '-btn').parent().removeClass('current');
		$(this).parent().addClass('current');
		
		current_scale = 'week';
		current_page = 0;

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
		current_page = 0;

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
		current_page = 0;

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

	$('.add-btn').live('click',function(ev)
	{
		ev.preventDefault();
		alert('add');
	});
	// Get current evidences
	fetchWorkdiary(assignment_id, current_date, current_scale, true);

	var original_document_height = $(document).height();
	var original_window_height = $(window).height();
	
	$('.date-picker').datepicker(
	{     
      dateFormat: 'MM dd,yy'
   });

	$('.date-picker').change(function()
	{     
      current_date = $(this).val();
      current_page = 0;

      fetchWorkdiary(assignment_id, current_date, current_scale, true);
   });

	$('#filter').change(function()
	{
		if($(this).val() == 'Manual')
		{
			$('.evidence').each(function()
			{
				if($(this).children('.evidence-type').html().trim() != 'Manual')
				{
					$(this).hide();
				}
				else
				{
					$(this).show();
				}
			});
		}
		else if($(this).val() == 'Auto')
		{
			$('.evidence').each(function()
			{
				if($(this).children('.evidence-type').html().trim() != 'Auto')
				{
					$(this).hide();
				}
				else
				{
					$(this).show();
				}
			});
		}
		else if($(this).val() == 'All')
		{
			$('.evidence').each(function()
			{
				$(this).show();
			});
		}
	});

	// GO BACK IN TIME... FOREVER!!
	$(window).scroll(function()
	{
		if($(window).scrollTop() >= $(document).height() - $(window).height() - 200)
		{
			fetchWorkdiary(assignment_id, current_date, current_scale, false);
		}

		if($('.fixed').offset().top < original_header_offset)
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