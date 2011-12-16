$(function(){
  /* Form validation rules */
  $('form#password-form').validate({
    rules:{
      password:{remote:$('#base_url').val()+'validate/password'},
      confirm_password:{equalTo:'input[name="new_password"]'}
      },
    messages:{
      password:{remote:'Invalid password'},
      confirm_password:{equalTo: 'Please enter the same password'}
    }
  });

  $('a#btn-password-save').live('click',function(ev){
    ev.preventDefault();
    $('form#password-form').submit();
  });
});
