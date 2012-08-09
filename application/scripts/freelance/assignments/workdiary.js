var base_url = $('#base_url').val();
var monthNames = [ "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December" ];
var current_page = 0;
var div_scrollTop = 0;
var current_date;
var current_scale;
var loading = false;

function fetchWorkdiary(id, start_date, time_scale, clear, options, callback, keep_selected_date)
{
  // safty check
  if( loading )
    return;

  current_page++;

  // default to false
  keep_selected_date = typeof keep_selected_date !== 'undefined' ? keep_selected_date : false;
  var url = base_url + 'freelance/assignments/timeline_ajax';
  var load_more = false;

  loading = true;

  $('#update-loading').show();

  $.ajax(
  {
    url: url+'/' + id + '/' + start_date + '/' + time_scale + '/' + current_page + '/',
    data: options,
    success: function(data)
    {
      //got a response.
      $('#update-loading').hide();

      if( data['workdiary'] )
      {
        if( clear )
        {
          $('#updates').html(data['workdiary']);
          $('#updates').resetScroll();

          // Does the current list fit in the page? load more
          var bar_height = $('#updates').barHeight();
          var updates_height = $('#updates').height();

          if( bar_height >= updates_height )
          {
            load_more = true;
          }
        }
        else
        {
          // Check for grouping?
          $('#updates').append(data['workdiary']);
        }

        addSliders();
        setupFancyBox();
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

      if( !keep_selected_date )
      {
        $('.date-picker').val(current_date);
      }

      window.history.replaceState({state: 'new_date'}, null, '/freelance/assignments/timeline/' + id + '/' + current_date + '/' + current_scale);

      // call the callback
      // This is used to make sure we update the scrollbar AFTER the new records are appended
      if( typeof callback == 'function' )
      {
        var loaded_data = (data['workdiary'].length > 0);
        callback.call(undefined, loaded_data);
      }

      // We are done.
      loading = false;

      if( load_more )
      {
        fetchWorkdiary(id, current_date, time_scale, false, {no_graph: true}, null, true);
      }
    },
    error: function(a,b,c)
    {
      loading = false;
      $('#update-loading').hide();
    },
    dataType: 'json'
  });
}


function addSliders()
{
  $('.percent-complete').each(function()
  {
    $(this).slider(
    {
      range: 'min',
      value: $(this).attr('value'),
      min: 0,
      max: 100, // 31 for ui leeway
      slide: function(event, ui)
      {
        var value = ui.value;
        $(this).siblings('.percent-complete-value').html(value + '%');
        $(this).siblings('input[name="percent_complete"]').val(value);
      }
    });
  });
}

function setupFancyBox()
{
  $("a[rel=timeline]").fancybox(
  {
    'titlePosition' : 'over',
    'centerOnScroll' : true,
    'titleFormat' : function(title, currentArray, currentIndex, currentOpts) 
    {
      return '<span id="fancybox-title-over"><strong>' + title + '</strong></span>';
    }
  }); 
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

  $('.today-btn').click(function(ev)
  {
    ev.preventDefault();

    var date = new Date();
    current_date = monthNames[date.getMonth()] + ' ' + date.getDate() + ',' + date.getFullYear();
    current_page = 0;

    fetchWorkdiary(assignment_id, current_date, current_scale, true);
  });

  $('.prev-day').click(function(ev)
  {
    ev.preventDefault();

    var date = new Date(current_date);
    date.setDate(date.getDate() - 1);
    current_date = monthNames[date.getMonth()] + ' ' + date.getDate() + ',' + date.getFullYear();
    current_page = 0;

    fetchWorkdiary(assignment_id, current_date, current_scale, true);
  });

  $('.next-day').click(function(ev)
  {
    ev.preventDefault();

    var date = new Date(current_date);
    date.setDate(date.getDate() + 1);
    current_date = monthNames[date.getMonth()] + ' ' + date.getDate() + ',' + date.getFullYear();
    current_page = 0;

    fetchWorkdiary(assignment_id, current_date, current_scale, true, {direction: 'forward'});
  });

  $('.prev-btn').click(function(ev)
  {
    ev.preventDefault();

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

  $('.next-btn').click(function(ev)
  {
    ev.preventDefault();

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

    var update = $(this).parents('.update');
    var updates_div = $(this).parents('#updates');
    var form = $(this).siblings('.action-form');

    $('#update-loading').show();

    $.ajax(
    {
      url: base_url + 'freelance/assignments/deleteUpdate/' + assignment_id + '/true/',
      data: form.serialize(),
      type: 'post',
      dataType: 'json',
      success: function(data)
      {
        if(data.status == 'success')
        {
          var next = update.next('.update');
          var prev = update.prev('.update');

          if( next.hasClass('start') && prev.hasClass('stop') )
          {
            next.hide();
            prev.hide();
          }

          $('#update-loading').hide();

          update.fadeOut('fast', function()
          {
            //update the scrollbar
            updates_div.update();
          });
        }
      },
      error: function(a,b,c)
      {
        $('#update-loading').hide();
      }
    });
  });

  $('.edit-btn').live('click',function(ev)
  {
    ev.preventDefault();
    var update = $(this).parent().parent();
    var edit_form = $(this).parent().parent().find('#edit-form');
    var comment_text = $(this).parent().parent().find('.comment-text');
    var percent_complete = $(this).parent().parent().find('.update-percent-complete');

    if( !update.hasClass('edit') )
    {
      $(this).children('img').attr('src', '/application/images/icon/profile-icons-blue-edit.png');

      update.addClass('edit');
      update.removeClass('narrow');
      comment_text.hide();
      percent_complete.hide();
      edit_form.show();
    }
    else
    {
      $(this).children('img').attr('src', '/application/images/icon/toolbars-icons-edit.png');

      update.removeClass('edit');
      comment_text.show();
      percent_complete.show();
      edit_form.hide();
    }
  });

  $('.edit-submit-btn').live('click', function(ev)
  {
    ev.preventDefault();
    var form = $(this).parent();
    var update = $(this).parents('.update');

    $.ajax(
    {
      url: base_url + 'freelance/assignments/editUpdate/' + assignment_id + '/true/',
      data: form.serialize(),
      type: 'post',
      dataType: 'json',
      context: update,
      success: function(data)
      {
        if(data.status == 'success')
        {
          if(data.new_percent)
          {
            $('#tab-header').find('.progress').animate({width: data.new_percent + '%'});
            $('#tab-header').find('.percent-number').html(data.new_percent + '%');
          }

          if(data.update_percent)
          {
            $(this).find('.progress').css({width: data.update_percent + '%'});
            $(this).find('.percent-number').html(' ' + data.update_percent + '%');
          }

          if(data.new_comment)
          {
            $(this).find('.comment-text').html(data.new_comment);
          }

          $(this).find('.edit-btn').trigger('click');
        }
      }
    });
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

    var update = $(this).parents('.update');
    var updates_div = $(this).parents('#updates');
    var form = $(this).siblings('.action-form');

    $.ajax(
    {
      url: base_url + 'freelance/assignments/sendUpdate/' + assignment_id + '/true/',
      data: form.serialize(),
      type: 'post',
      dataType: 'json',
      success: function(data)
      {
        if(data.status == 'success')
        {
          // it becomes a normal entry
          update.removeClass('back-grey');
          update.find('.delayed-text').hide();
        }
      }
    });
  });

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
        if($(this).find('.update-type').html() != 'Manual')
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
        if($(this).find('.update-type').html() != 'Auto')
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

      update_div.find('.batch-screenshot').addClass('expanded');

      // It is expanded don't update the whole batch
      update_div.find('input[name="batch_update"]').val('0');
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
      update_div.find('.batch-screenshot').removeClass('expanded');

      // In collapse mode update the whole batch
      update_div.find('input[name="batch_update"]').val('1');
    }
    $(this).parents('.update').siblings('.collapse').fadeToggle('fast', function()
    {
      // Update the scrollbar
      update_div.parents('#updates').update();
    });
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

  $('.batch-screenshot').live('click', function(ev)
  {
    if( !$(this).hasClass('expanded') )
    {
      // Click on the exapnd button
      ev.preventDefault();
      $.fancybox.cancel();
      
      $(this).parents('.parent').find('.open-close-btn').click();
    }
  });

  $('.HTW-scroll').htwScroll().change(function(ev, y)
  {
    var scroller = $(this).siblings('.htwScrollBar');
    var updates_div = $(this);

    if( $(this).scrollTop() >= $(this).getHeight() - 50  && $(this).scrollTop() > div_scrollTop )
    {
      // Load new updates, and update the scroller when done
      fetchWorkdiary(assignment_id, current_date, current_scale, false, null, function(new_data)
      {
        // Only update if we have new data
        if( new_data )
        {
          //Update the scroller height because we may have added new content
          updates_div.update();
        }
      });
    }

    div_scrollTop = $(this).scrollTop();
  });

  // Get current updates
  fetchWorkdiary(assignment_id, current_date, current_scale, true);

});