function newEmail(ev) {
  /* Popup for changing email */
  ev.preventDefault();
  $.get('/settings/newEmail/', function(data) {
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
              url: $('#base_url').val()+'validate/unique/email_address/',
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
              url: $('#base_url').val()+'validate/password/',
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

function changeEmail()
{
  // Make sure all the ajax calls are done
  if($.active >= 1)
  {
    setTimeout('changeEmail', 100);
  }
  else
  {
    if($('form#change-email-form').valid()) {
      var url = $('#base_url').val() + 'validate/unique/email_address/?email_address=' + $('input[name="email_addr"]').val();
      $.get(url, function(data){
        if(data == 'true'){
          var url = $('#base_url').val() + 'settings/changeEmail/';
          $('form#change-email-form').ajaxSubmit({
            url: url,
            dataType : 'text',
            success: function(data) {
              $.fallr('hide', function(){
                $.fallr('show', {
                    icon    : 'check',
                    position: 'center',
                    width   : '470px',
                    content : 'A confirmation message has been sent to the email address you provided. Your email address will not be changed until you click on the confirmation link provided in that message.',
                });
              });
            }
          });
        }
      });
    }
  }
}
