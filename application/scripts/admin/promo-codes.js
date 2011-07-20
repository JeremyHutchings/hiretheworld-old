$(function()
{
  $('.help').tooltip({position: "center right"});
  $('input.date').datepicker({dateFormat: 'yy-mm-dd', minDate: new Date()});
  $('form#promo-form').validate(
  {
    rules:
    {
      code:
      {
        remote: $('#base_url').val()+'validate/unique/promo_code' 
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
  $('a.action').click(function(ev)
  {
    ev.preventDefault();
    $(this).closest('form').submit(); 
  });
});
