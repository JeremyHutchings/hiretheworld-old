$(function()
{
  $('form#login-form input').keypress(function(ev){
    if(ev.which == 13)
      $('form#login-form').submit();
  });
  $('form#login-form').validate({
    unhighlight: function (element, errorPlacement){
      makeZen(element);
    }
  });
  $('a.btn-login').click(function(ev)
  {
    ev.preventDefault();
    $('form#login-form').submit();
  })
});
