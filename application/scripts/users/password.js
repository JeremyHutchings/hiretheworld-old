$(function(){
  $('form#password-form').validate({
    rules: {
      password: {
        remote:$('#base_url').val()+'validate/password'
      },
      confirm_password:{
        equalTo:'input[name="new_password"]'
      }
    },
    messages: {
      password: {
        remote:'Invalid password'
      }
    },
    unhighlight: function(element, errorPlacement) {
      console.log(element);
      switch(element.attr('name'))
      {
        case 'password' :
          makeZen(element);
          break;
        default :
          notsuck(element);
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
