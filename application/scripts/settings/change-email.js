function newEmail(ev) {
  /* Popup for changing email */
  ev.preventDefault();
  $.get('/settings/newEmail', function(data) {
    $.fallr('show', {
      icon    : 'info',
      position: 'center',
      width   : '470px',
      content : data,
      buttons : {
        'email-resend' : { text : 'Change', onclick : changeEmail },
        'email-cancel' : { text : 'Cancel' }
      }
    }, function(){
      $('form#change-email-form').validate({
        rules: {
          email_addr: {
            email: true,
            remote: {
              url: $('#base_url').val()+'validate/unique/email_address',
              type: "get",
              data: {
                email_address: function() {
                   return $('input[name="email_addr"]').val();
                }
              }
            }
          },
          passw: {
            remote: {
              url: $('#base_url').val()+'validate/password',
              type: "get",
              data: {
                password: function() {
                  return $('input[name="passw"]').val(); 
                }
              }
            }
          }
        },
        messages: {
          email_address: {
            remote: 'This email address is already in use'
          },
          passw: {
            remote: 'Invalid password',
            required: 'Please enter your password'
          }
        }
      });          
    });
  });
}

function changeEmail(){
  $('form#change-email-form').submit();
}
