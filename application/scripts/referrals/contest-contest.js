$(function(){

    $('#register').validate({
    rules:
    {
      user_name:
      {
        remote: $('#base_url').val()+'validate/username'
      },
      email_address:
      {
        remote: $('#base_url').val()+'validate/unique/email_address'
      },
      confirm_password:
      {
        equalTo: '#signup input[name="password"]'
      },
    },
    messages:
    {
      email_address:
      {
        remote: 'This email address is already registered.'
      },
      user_name:
      {
        remote: jQuery.format("{0}")
      }
    }
  });

  $('#submit-button').live('click', function(ev)
  {

    $('form#register').append($('<input type="hidden" name="jscheck" />').val($('#email_address').val()));
    ev.preventDefault();
    $('form#project-info').ajaxSubmit(
    {
      url: $('#base_url').val() + 'designtourney/projects/saveBrief/',
      type: 'POST',
      dataType: 'json',
      beforeSubmit: function()
      {
        $('#project-info').validate();
        return $('#project-info').valid();
      },
      success: function(data)
      {
        $('form#register').ajaxSubmit(
        {
          url: $('#base_url').val() + 'users/add/true',
          type: 'POST',
          dataType: 'json',
          beforeSubmit: function()
          {
            return $('#register').valid();
          },
          success: function(data)
          {
            $('input[name="jscheck"]').remove();
            $('#username').text(data.username);
            $('#url').text(data.link + 'cc/');
            $('#signup-form').hide();
            $('#success').fadeIn()
          },
          error: function(xhr, options, err)
          {
            $('input[name="jscheck"]').remove();
          }
        });

      },
      error: function(xhr, options, err)
      {

      }
    });
  });
});
