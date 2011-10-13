$(function()
{
  $('a.btn-submit').live('click', function(ev)
  {
    $('form#hire').validate();
    ev.preventDefault();
    $('form#hire').submit();
  });
});
