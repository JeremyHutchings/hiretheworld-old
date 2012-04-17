$(function()
{
  $('form#dispute-form').validate();

  $('a#btn-submit').live('click',function(ev) {
    ev.preventDefault();
    $(this).closest('form').submit();
  });

});