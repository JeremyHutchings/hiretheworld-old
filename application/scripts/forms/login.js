$(function()
{
  $('div.login-form form').validate(
  {
    invalidHandler: function(form)
    {
      // setTimeout(0) is needed to delay it just enough for the $() selector to not return null
      setTimeout(function()
      {
        var top = $(':input.notok:first').offset().top;
        $('html,body').animate({scrollTop:top-20}, 'fast');
      }, 0);
    }
  });

  $('div.login-form form').submit(function(ev) {
    ev.preventDefault();

    if($('div.login-form input[name=user_name]').val().length > 0 && $('div.login-form input[name=password]').val().length > 0 )
    {
      $('div.login-form div.login-error').slideUp(100);
      $('div.login-form form').ajaxSubmit({
        dataType: 'json',
        success: function(data)
        {
          $('div.login-form div.login-error').addClass('success').html("Logged In").slideDown(100);
          $('div.login-form').trigger('login-success', [data.email]);
        },
        error: function(data)
        {
          $('div.login-form div.login-error').addClass('error').html("Invalid Username or Password").slideDown(100);
          setTimeout(function() {
            var top = $('div.login-form div.login-error').offset().top;
            $(document).scrollTop(top - 20);
            $.modal.close();
          }, 10);
        },
      });
    }
  });
});
