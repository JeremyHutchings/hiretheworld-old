$(function()
{
  $('select[name="email_id"]').change(function(ev)
  {
    $.get('AJAX/' + $(this).val(), function(data)
    {
      if($.trim(data) == "<strong> No Such Email </strong>" || $.trim(data) == "<strong> No Such Email </strong>")
        $('input').hide();
      else
        $('input').show();

      $('#ajax_form_display').html(data);
    });
  });
});
