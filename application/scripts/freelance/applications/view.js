$(function()
{
  var url = $('a#hire-link').attr('href');
  var buttons = '';
  var form = '';

  if ( $('div.comment').length < 1 )
  {
    $('div#interview-box').hide();
  }
  $('a.interview').live('click',function(ev) {
    $('div#interview-box').fadeIn();
  });

  $('a.reject').click(function(ev){
    if( !confirm('Are you sure you want to reject this application?') )
      ev.preventDefault();
  });
});
