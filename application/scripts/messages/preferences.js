$(function()
{
  $('a.btn-submit').click(function(ev)
  {
    ev.preventDefault();
    $('form#preferences-form').submit();
  }); 
  $('input[type="checkbox"][value="p"]').click(function(ev)
  {
    if( $(this).is(':checked') )
      $('div#new-projects').show();
    else
      $('div#new-projects').hide(); 
  })
  if( $('input[type="checkbox"][value="p"]').is(':checked') )
    $('div#new-projects').show();
  else
    $('div#new-projects').hide();
});
