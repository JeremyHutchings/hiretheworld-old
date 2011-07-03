$(function()
{
  $('a.btn-send').click(function(ev)
  {
    ev.preventDefault();
    $('form#message-form').submit();
  }); 
});
