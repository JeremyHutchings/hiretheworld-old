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

  $('#project-info').validate();

  $('#submit-button').live('click', function(ev)
  {
    ev.preventDefault();
    $('form#register').append($('<input type="hidden" name="jscheck" />').val($('#email_address').val()));
    $('form#project-info').ajaxSubmit(
    {
      url: $('#base_url').val() + 'designtourney/projects/saveBrief/',
      type: 'POST',
      dataType: 'json',
      beforeSubmit: function()
      {
        $('#ajax-loader').modal({close: false ,containerCss: { maxHeight: 50, maxWidth: 50}});
        if( !$('#project-info').valid() )
          $.modal.close();
        return $('#project-info').valid();
      },
      success: function(data)
      {
        $('form#register').ajaxSubmit(
        {
          url: $('#base_url').val() + 'users/add/true/true/',
          type: 'POST',
          dataType: 'json',
          beforeSubmit: function()
          {
            if( !$('#register').valid() )
              $.modal.close();
            return $('#register').valid();
          },
          success: function(data)
          {
            $('input[name="jscheck"]').remove();
            $('#username').text(data.username);
            $('#url').text(data.link + 'cc/');
            $('#social-stuff').html(data.share);
            setupSocialHandlers();
            $('#signup-form').hide();
            $.modal.close();
            $('#success').fadeIn();
          },
          error: function(xhr, options, err)
          {
            $('input[name="jscheck"]').remove();
            $.modal.close();
          }
        });

      },
      error: function(xhr, options, err)
      {
        $.modal.close();
      }
    });
  });
});