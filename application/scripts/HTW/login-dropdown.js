function dropdownSubmit() {
  var url = $('form#login-dropdown').attr('action');
  $('form#login-dropdown').ajaxSubmit({
    url: url,
    dataType: 'json',
    success: function(data) 
    {
      if(data.success)
      {
        $('div#login-fail').addClass('success').html("Logging In...");
        window.location = "/";
      }
      else
      {
        $('div#login-fail').addClass('error').html("Invalid Username or Password");
        replaceDummyButtons();
      }
    }
  });
}

$(function()
{
  $('form#login-dropdown input').keydown(function(ev){
    if (!$('div#login-fail').html() == ""){
      $('div#login-fail').removeClass('success error').html("");
    }
    if(ev.which == $.ui.keyCode.ENTER) {
      dropdownSubmit();
    }
  });
  $('form#login-dropdown a.btn-login-dropdown').click(function(ev)
  {
    ev.preventDefault();
    dropdownSubmit();
  })

  //Login menu should always stay up when hovered until a click occurs
  $('#login-dropdown').hover(function(){
    $(this).addClass('hover');
  });
});
