var base_url = $('#base_url').val();
var assignment_id = $('input[name=assignment_id]').val()
$(function()
{
  // Show the warning
  if( $('#unverfied-warning').length )
  {
    $.fallr('show',
    {
      content: $('#unverfied-warning').html(),
      position: 'center',
      width: '650px',
      zIndex: 90,
      buttons: null
    },function() {
      // Make sure the fallr doesn't disable the footer
      $('.nav-footer').css(
      {
        zIndex: 91,
        position: 'relative'
      });
    });

    // bind the continue button
    $('.continue-btn').live('click',function()
    {
      // signal that we shouldn't show the unverified warning again
      var uri = unescape($('#current_url').val());
      var assignment_id = uri.match(/\/(\d+)\/$/);
      if (assignment_id.length)
      {
        assignment_id = assignment_id[1];
        var confirmUrl = baseURL + 'freelance/assignments/confirmUnverifiedWarning/' + assignment_id + '/';
        $.get(confirmUrl);
      }

      $.fallr('hide');
    });
  }

  if( $('#virtual-office-download-fallr').length )
  {
    $.fallr('show',
    {
      icon: 'warning',
      content: $('#virtual-office-download-fallr').html(),
      position: 'center',
      width: '650px',
      zIndex: 90,
      buttons: null
    },function() {
      // Make sure the fallr doesn't disable the footer
      $('.nav-footer').css(
      {
        zIndex: 91,
        position: 'relative'
      });
    });
  }

  // Changing the hourly cap.
  // It's in common file because it is being used in the timeline and the
  // contract terms page
  $('.cap-btn').click(function(ev)
  {
    ev.preventDefault();
    $('.hourly-cap').slideToggle();
  });

  // min_cap is total time worked + 1 interval
  $('#workload-form').validate({
    rules:
    {
      workload:
      {
        min: $('input[name="min_cap"]').val(),
        max: 168
      }
    }
  });

  $('#workload-form').submit(function(ev)
  {
    ev.preventDefault();
    $.ajax(
    {
      url: base_url + 'freelance/assignments/changeCap/' + assignment_id + '/true',
      type: 'post',
      dataType: 'json',
      data: $(this).serialize(),
      success: function(data)
      {
        if( data && data.success )
        {
          if(data.workload == 'undefined' || data.workload == 0)
          {
            $('#workload_unlimited').attr('checked', true);
            $('input[name="workload"]').val('');
          }
          else
          {
            $('input[name="workload"]').val(data.workload);
            $('#workload_limited').attr('checked', true);
          }

          if( $('.workload-hours').length )
          {
            var workload_text = data.workload == 0 ? 'Not set. ' : data.workload + ' Hours/week';
            $('.workload-hours').html(workload_text);
          }

          $('.hourly-cap').slideUp('fast');
        }
      }
    });
  });

  // Select "limtited" workload if not selected
  $('input[name="workload"]').keyup(function()
  {
    $(this).siblings('#workload_limited').attr('checked', true);
  });
});