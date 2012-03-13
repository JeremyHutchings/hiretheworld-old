var base_url = $('#base_url').val();
var monthNames = [ "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December" ];
var current_page = 0;
var original_header_offset = $('.fixed').offset().top;	
var current_date;
var current_scale;
var loading = false;

function fetchWorkdiary(id, start_date, time_scale, clear, options)
{
	// safty check
	if( loading )
		return;

	current_page++;
	var url = base_url + 'freelance/assignments/workdiary_ajax';
	loading = true;

	$('#update-loading').show();

	$.get(url+'/' + id + '/' + start_date + '/' + time_scale + '/' + current_page, options, function(data)
	{
		//got a response.
		loading = false;
		$('#update-loading').hide();

		if( data['workdiary'] )
		{
			if( clear )
			{
				$('#updates').html(data['workdiary']);

				// If we are down the page, come to the top since the diary
				// has been reset
				if( $(window).scrollTop() >  original_header_offset )
				{
					$(window).scrollTop(original_header_offset - 50);
				}
			}
			else
			{
				$('#updates').append(data['workdiary']);
			}
		}
		else
		{
			if( clear )
			{
				$('#updates').html('<p class="error">No records for this date.</p>');
			}
		}

		if( data['new_date'] )
		{
			current_date = data['new_date'];
			current_page = 1;
		}
		if( data['graph'] )
		{
			$('#time').html(data['graph']);
		}
		$('.date-picker').val(current_date);
	}, 'json');
}

function getNextMonth(date)
{
	var date = new Date(date);
	if (date.getMonth() == 11)
	{
	    new_date = new Date(date.getFullYear() + 1, 0, date.getDate());
	}
	else
	{
	    new_date = new Date(date.getFullYear(), date.getMonth() + 1, date.getDate());
	}

	return new_date;
}

function getPrevMonth(date)
{
	var date = new Date(date);
	if (date.getMonth() == 0)
	{
	    new_date = new Date(date.getFullYear() - 1, 11, date.getDate());
	}
	else
	{
	    new_date = new Date(date.getFullYear(), date.getMonth() - 1, date.getDate());
	}

	return new_date;
}

$(function()
{
	current_scale = $('input[name=scale]').val();
	current_date = $('input[name=start_date]').val();

	var assignment_id = $('input[name=assignment_id]').val();
	
	$('.today-btn').click(function()
	{
		var date = new Date();
		current_date = monthNames[date.getMonth()] + ' ' + date.getDate() + ',' + date.getFullYear();
		current_page = 0;

		fetchWorkdiary(assignment_id, current_date, current_scale, true);
	});

	$('.prev-day').click(function()
	{
		var date = new Date(current_date);
		date.setDate(date.getDate() - 1);
		current_date = monthNames[date.getMonth()] + ' ' + date.getDate() + ',' + date.getFullYear();
		current_page = 0;

		fetchWorkdiary(assignment_id, current_date, current_scale, true);
	});
	
	$('.next-day').click(function()
	{
		var date = new Date(current_date);
		date.setDate(date.getDate() + 1);
		current_date = monthNames[date.getMonth()] + ' ' + date.getDate() + ',' + date.getFullYear();
		current_page = 0;

		fetchWorkdiary(assignment_id, current_date, current_scale, true, {direction: 'forward'});
	});

	$('.prev-btn').click(function()
	{
		if(current_scale == 'day')
		{
			$('.prev-day').click();
		}
		else if( current_scale == 'week' )
		{
			// Go back 7 days
			var date = new Date(current_date);
			date.setDate(date.getDate() - 7);
			current_date = monthNames[date.getMonth()] + ' ' + date.getDate() + ',' + date.getFullYear();
			current_page = 0;

			fetchWorkdiary(assignment_id, current_date, current_scale, true);
		}
		else if( current_scale == 'month' )
		{
			// Go back 1 month
			var date = getPrevMonth(current_date);
			current_date = monthNames[date.getMonth()] + ' ' + date.getDate() + ',' + date.getFullYear();
			current_page = 0;

			fetchWorkdiary(assignment_id, current_date, current_scale, true);
		}
	});
	$('.next-btn').click(function()
	{
		if(current_scale == 'day')
		{
			$('.next-day').click();
		}
		else if( current_scale == 'week' )
		{
			// Go forward 7 days
			var date = new Date(current_date);
			date.setDate(date.getDate() + 7);
			current_date = monthNames[date.getMonth()] + ' ' + date.getDate() + ',' + date.getFullYear();
			current_page = 0;

			fetchWorkdiary(assignment_id, current_date, current_scale, true);
		}
		else if( current_scale == 'month' )
		{
			// Go forward 1 month
			var date = getNextMonth(current_date);
			current_date = monthNames[date.getMonth()] + ' ' + date.getDate() + ',' + date.getFullYear();
			current_page = 0;

			fetchWorkdiary(assignment_id, current_date, current_scale, true);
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

		fetchWorkdiary(assignment_id, current_date, current_scale, true);
	});


	$('.delete-btn').live('click',function(ev)
	{
		ev.preventDefault();
		var form = $(this).siblings('.action-form');
		form.attr('action', base_url + 'freelance/assignments/deleteUpdate/' + assignment_id);
		form.submit();
	});

	$('.edit-btn').live('click',function(ev)
	{
		ev.preventDefault();
		var update = $(this).parent().parent();
		var edit_form = $(this).parent().parent().find('#edit-form');
		var comment_text = $(this).parent().parent().find('.comment-text');

		if( !update.hasClass('edit') )
		{
			$(this).children('img').attr('src', '/application/images/icon/profile-icons-blue-edit.png');

			update.addClass('edit');
			comment_text.hide();
			edit_form.show();
		}
		else
		{
			$(this).children('img').attr('src', '/application/images/icon/toolbars-icons-edit.png');

			update.removeClass('edit');
			comment_text.show();
			edit_form.hide();
		}
	});

	$('.reject-btn').live('click',function(ev)
	{
		ev.preventDefault();
		var form = $(this).siblings('.action-form');
		form.attr('action', base_url + 'freelance/assignments/rejectUpdate/' + assignment_id);
		form.submit();
	});

	$('.approve-btn').live('click',function(ev)
	{
		ev.preventDefault();
		var form = $(this).siblings('.action-form');
		form.attr('action', base_url + 'freelance/assignments/approveUpdate/' + assignment_id);
		form.submit();
	});

	$('.send-btn').live('click',function(ev)
	{
		ev.preventDefault();
		var form = $(this).siblings('.action-form');
		form.attr('action', base_url + 'freelance/assignments/sendUpdate/' + assignment_id);
		form.submit();
	});

	// Get current updates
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
			$('.update').each(function()
			{
				if($(this).find('.update-type').html().trim() != 'Manual')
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
			$('.update').each(function()
			{
				if($(this).find('.update-type').html().trim() != 'Auto')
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
			$('.update').each(function()
			{
				$(this).show();
			});
		}
	});

	$('.open-close-btn').live('click', function()
	{
		var interval_div = $(this).siblings('.update-interval');
		var update_div = $(this).parents('.update');

		if($(this).html() == 'expand')
		{
			$(this).html('collapse').addClass('collapse').removeClass('expand');	
			interval_div.find('.update-total-time').hide();
			interval_div.find('.update-single-time').show();

			update_div.find('.screenshot-2').animate({top: 0, left: 0, opacity: 0.7}, 200);
			update_div.find('.screenshot-3').animate({top: 0, left: 0, opacity: 0.7}, 400);
			update_div.find('.update-count').fadeOut('fast');

			update_div.find('.start-time').hide();
			update_div.find('.update-time').show();
		}
		else
		{
			$(this).html('expand').addClass('expand').removeClass('collapse');	
			interval_div.find('.update-total-time').show();
			interval_div.find('.update-single-time').hide();
			update_div.find('.screenshot-2').animate({top: 4, left: 4, opacity: 1}, 200);
			update_div.find('.screenshot-3').animate({top: 8, left: 8, opacity: 1}, 400);
			update_div.find('.update-count').fadeIn('fast');
			update_div.find('.start-time').show();
			update_div.find('.update-time').hide();

		}
		$(this).parents('.update').siblings('.collapse').fadeToggle('fast');
	});

	$('.update-screenshot').live('mouseover', function()
	{
		$(this).find('.update-number-back').stop(true, true).fadeIn('fast');
		$(this).find('.update-number').stop(true, true).fadeIn('fast');
	});
	$('.update-screenshot').live('mouseout', function()
	{
		$(this).find('.update-number-back').stop(true, true).fadeOut('fast');
		$(this).find('.update-number').stop(true, true).fadeOut('fast');
	});

	$('.start').live('mouseover', function()
	{

	});

	$('.HTW-scroll').htwScroll().change(function()
	{
		//console.log($(this).scrollTop());
	});
/*
	// GO BACK IN TIME... FOREVER!!
	$(window).scroll(function()
	{
		
		if($(window).scrollTop() >= $(document).height() - $(window).height())
		{
			fetchWorkdiary(assignment_id, current_date, current_scale, false);
		}

		// Make sure the top part of the work diary sticks
		if($('.fixed').offset().top < original_header_offset)
		{
			// Reset everything to normal view
			$('.fixed').css('position', 'relative');
			$('.section-header').css('position', 'relative');
			$('.sidebar .section').css('position', 'relative');

			$('.sidebar .section').css('top', '0');
			$('.section-header').css('top', '0');
			$('.fixed').css('top', '0');
		}
		else
		{
			if($('.fixed').offset().top < $(window).scrollTop() )
			{
				$('.fixed').css('position', 'fixed');
				$('.fixed').css('top', '37px');
				$('.sidebar .section').css('position', 'fixed');
				$('.sidebar .section').css('top', '37px');
				$('.sidebar .section').css('width', '190px');
				$('.section-header').css('position', 'fixed');
				$('.section-header').css('top', '0');
			}
		}
	});
*/
});