$(function() {
  $('#confirm-email-box').dialog({
    autoOpen: false,
    height: 400,
    width: 750,
    modal: true,
    draggable: true,
    hide: 'slide',
    title: 'Confirm your email address',
    buttons: {
      'Close': function() {
        $(this).dialog('close');
      }
    }
  });
  $('#confirm-email').click(function(ev) {
    ev.preventDefault();
    $('#confirm-email-box').dialog('open');
  });
  $('#email-form').validate({
    rules: {
      email_address: {
        remote: $('#base_url').val() + 'validate/unique/email_address/' + $('input[name="user_id"]').val()
      }
    },
    messages: {
      email_address: {
        remote: 'That email address already exists.'
      }
    }
  });
  $('#submit-form').click(function(ev) {
    ev.preventDefault();
    $('#email-form').submit();
  });
  $(".progressFill").width( $(".progressFill").parent().width()*$("#completeness").val() ).show();
});