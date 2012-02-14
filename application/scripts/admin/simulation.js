$(function()
{
  $('select[name="email_id"]').change(function(ev)
  {
    $.get('AJAX/' + $(this).val(), function(data)
    {
      $('#ajax_form_display').html(data);
    });
  });
});
