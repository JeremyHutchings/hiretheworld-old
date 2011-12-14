$(function(){
  $('form#password-form').validate({
    rules: {
      password: {
        remote:$('#base_url').val()+'validate/password'
      },
      confirm_password:{
        equalTo:'form#password-form input[name="new_password"]'
      }
    },
    messages: {
      password: {
        remote:'Invalid password'
      }
    }
  });

  $('a#change-password').live('click',function(ev){
    ev.preventDefault();
    if ($('form#password-form').valid()){
      $('form#password-form').submit();
    }
  });
});
