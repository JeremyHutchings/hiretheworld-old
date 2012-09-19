$(function() {

  // Toggle the HTW sign up form on click
  $('#signup-link').live('click', function(ev) {
    ev.preventDefault();
    $('#signup-form').slideToggle('fast');
  });

  // The session fields will save info to session on change
  $('.session').live('change', function(ev) {
    var url = '/designtourney/projects/saveToSession';
    var name = $('#name').val();

    if( $('#private').is(':checked') ) {
      $.post(url, {name: name, is_private: true});
    } else {
      $.post(url, {name: name});
    }
  });

  // Simple spam repeller
  $('#signup-form button[type="submit"]').live('click', function(ev) {
    ev.preventDefault();
    $('#signup-form').append($('<input type="hidden" name="jscheck" />').val($('#email_address').val()));
    $('#signup-form').submit();
  });

  // Validation for registration form
  $('#signup-form').validate(
  {
    rules:
    {
      email_address:
      {
        remote: $('#base_url').val()+'validate/unique/email_address/'
      }
    },
    messages:
    {
      email_address:
      {
        remote: 'This email address is already registered.'
      }
    }
  });
});