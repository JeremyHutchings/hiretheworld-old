$(function()
{
  $('a.btn-submit').live('click',function(ev)
  {
    $('form#hire').validate();
    ev.preventDefault();
    $('form#hire').submit();
  });
  
  $('div#hire-form-div').animate({ scrollTop: $('div#hire-form-div').offset().top}, 500 );
});
