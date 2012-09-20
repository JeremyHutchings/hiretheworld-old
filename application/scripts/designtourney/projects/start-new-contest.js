$(function() {

  // Toggle the HTW sign up form on click
  $('#signup-link').live('click', function(ev) {
    ev.preventDefault();
    $('#signup-form').slideToggle('fast');
  });

  // Toggle the HTW login form
  $('#login-link').live('click', function(ev) {
    ev.preventDefault();
    $('#login-form').slideToggle('fast');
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

  // Clicking any save and continue buttons should save the project
  $('.save-and-continue').live('click', function(ev) {
    ev.preventDefault();
    if( $('#step-one-form').valid() ) {
      var continue_url = $(this).attr('href');
      var next_step = $(this).data('step');
      var url = '/designtourney/projects/saveNewBrief/';
      var project_data = new projectData();
      $.ajax({
        type: 'POST',
        url: url,
        data: project_data,
        success: function(data) {
          if( data.return_status == true ) {
            continue_url += data.project_id+'/?step='+next_step;
            window.location.href = continue_url;
          }
        },
        dataType: 'json'
      });
    }
  });
});

// Collect project data from the form
function projectData()
{
  this.name = $('#name').val();
  this.project_type_id = $('input[name="project_type_id"]').val();
  if( $('#private').is(':checked') ) {
    this.is_private = true;
  }
}