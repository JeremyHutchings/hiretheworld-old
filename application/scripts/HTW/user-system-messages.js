$(function()
{
  //////////////////////////////////////////////////////////////////////
  //
  //  How Did You Hear About Us Message
  //
  //////////////////////////////////////////////////////////////////////

  $('form#heard-system-message').find('select[name=heard_id]').live('change', function(ev)
    {
      if($(this).val() == 8)
        $(this).parent().find('input[name=custom_response]').show();
      else
        $(this).parent().find('input[name=custom_response]').hide();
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
        }
      );
    }
  );

});
