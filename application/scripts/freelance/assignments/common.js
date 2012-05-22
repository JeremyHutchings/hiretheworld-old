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
});