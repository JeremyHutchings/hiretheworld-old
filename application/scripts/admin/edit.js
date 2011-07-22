$(function()
{
  $('.help').tooltip({position: "center right"});
  $('input.date').datepicker({dateFormat: 'yy-mm-dd', minDate: new Date()});
  $('form#edit-form').validate({
    rules:
    {
      campaign_code:
      {
        remote: $('#base_url').val()+'admin/uniqueCode/campaign' 
      }
    },
    messages:
    {
      code:
      {
        remote: 'This code has already been used' 
      }
    }
  });
  $('a.action').click(function(ev){
    ev.preventDefault();
    $(this).closest('form').submit(); 
  });
});
