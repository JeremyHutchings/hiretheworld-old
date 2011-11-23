$(function()
{
  $('input').keypress(function(ev){
    if(ev.which == 13)
      $('form#login-form').submit();
  });
  $('form#login-form').validate({
      unhighlight: function (element, errorPlacement){
      console.log(element);
      switch (element.attr('name'))
      {
        case ("password"):
          console.log("password");
          makeZen(element);
          break;
        default:
          console.log("not password");
          makeZen(element);
      }
    }
  });
  $('a.btn-login').click(function(ev)
  {
    ev.preventDefault();
    $('form#login-form').submit();
  })
});
