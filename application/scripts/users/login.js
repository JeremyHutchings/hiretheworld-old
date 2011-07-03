$(function()
{
  $('input').keypress(function(ev){
    if(ev.which == 13)
      $('form#login-form').submit();
  });
  $('form#login-form').validate();
  $('a.btn-login').click(function(ev)
  {
    ev.preventDefault();
    $('form#login-form').submit();
  })
});
