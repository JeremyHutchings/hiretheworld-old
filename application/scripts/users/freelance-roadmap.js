$(function() {
  $('#email-form').validate({
    rules: {
      email_address: {
        remote: $('#base_url').val() + 'validate/unique/email_address/' + $('input[name="user_id"][type="hidden"]').val()
      }
    },
    messages: {
      email_address: {
        remote: 'That email address already exists.'
      }
    }
  });

  $('#confirm-email-box').dialog(
  {
    autoOpen: false,
    
  });

  $('#confirm-email').click(function(ev) {
    ev.preventDefault();
    var part_1 = $('input[name="part_1"][type="hidden"]').val();
    if(!part_1){
      var clicked = function(){
        $('#email-form').submit();
      };
      $.fallr('show', {content: $('#confirm-email-box').show(),
          position: 'center',
          icon: 'info',
          width: '800px',
          buttons: {
            button1: {text: 'Resend', onclick: clicked},
            button2: {text: 'Cancel'}
          }
      });
      $('input[name = "email_address"]').click(function(ev) {
        $(this).select();
      });
    }
  });

  
  $('#submit-form').click(function(ev) {
    ev.preventDefault();
    $('#email-form').submit();
  });
  $('.disabled').click(function(ev) {
    ev.preventDefault();
  });
});