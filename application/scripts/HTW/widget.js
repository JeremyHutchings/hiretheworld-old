$(document).ready(function(){

  $('.widget').find('.close-x').click
  (
    function(ev)
    {
      ev.stopPropagation();
      if($(this).parents('#heard-about-us-message').length == 1)
      {
        $(this).parents('#heard-about-us-message').css('display', 'none');
        $.post($('#base_url').val()+'users/closeSystemMessage/8');
      }
    }
  );

  $('.widget').find('.close-x2').click
  (
    function(ev)
    {
      ev.stopPropagation();
      if($(this).parents('#heard-about-us-message').length == 1)
      {
        $(this).parents('#heard-about-us-message').css('display', 'none');
      }
    }
  );

  $('.widget').children('.widget-header').click(
    function(ev){
      if ( $(this).next('.widget-dropdown').css('display') === 'block' )
      {
        $(this).next('.widget-dropdown').hide('fast');
        $(this).find('span.down-arrow').attr('class','up-arrow');
      }
      else if ( $(this).next('.widget-dropdown').css('display') === 'none' )
      {
        $(this).next('.widget-dropdown').show('fast');
        $(this).find('span.up-arrow').attr('class','down-arrow');
      }
  });

  // Yellow Box Messages ("How did you hear about us?")
  $('form#heard-system-message').find('select[name=heard_id]').live('change', function(ev)
    {
      if($(this).val() != "")
      {
        $(this).parent().find('input[name=custom_response]').show();
        $(this).parent().find('input[type=submit]').show();
      }
      else
      {
        $(this).parent().find('input[name=custom_response]').hide();
        $(this).parent().find('input[type=submit]').hide();
      }
    }
  );

  $('form#heard-system-message').find('input[type=submit]').live('click', function(ev)
    {
      ev.preventDefault();
      $(this).parents('form#heard-system-message').ajaxSubmit
      (
        {
          success: function(data)
          {
            $('form#heard-system-message').parent().parent().hide();
          },
          error: function()
          {
            $('form#heard-system-message').parent().parent().hide();
          }
        });
    });

    $('form#email-system-message').find('input[type=submit]').live('click', function(ev)
    {
      ev.preventDefault();

      // will confirm email if no is clicked in email verification dialogue
      if ($('form#email-system-message').find('input[id="no"]').is(':checked')) {
        confirmEmail();
      }

      $(this).parents('form#email-system-message').ajaxSubmit
      (
        {
          success: function(data)
          {
            $('form#email-system-message').parent().parent().hide();
          },
          error: function()
          {
            $('form#email-system-message').parent().parent().hide();
          }
        });
    });
});
