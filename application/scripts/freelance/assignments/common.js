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
      $.fallr('hide');
    });
  }
});