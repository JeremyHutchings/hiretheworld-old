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
      },
      domain:
      {
        remote: $('#base_url').val()+'validate/active_promo_domain_exists' 
      }
    },
    messages:
    {
      code:
      {
        remote: 'This code has already been used' 
      },
      domain:
      {
        remote: 'This domain is already active' 
      }
    }
  });
  $('a.action').click(function(ev)
  {
    ev.preventDefault();
    $(this).closest('form').submit(); 
  });
  
  $('a.show_percentage').click(function(ev)
  {
    ev.preventDefault();
    $('#credit_input').attr('value','');
    $('div.percentage').addClass('required');
    $('div.percentage').removeClass('hidden');
    $('div.credit').addClass('hidden');
    $('div.credit').removeClass('required');
    $('div.select_discount').addClass('hidden');
  });
  
  $('a.show_credit').click(function(ev)
  {
    ev.preventDefault();
    $('#percentage_input').attr('value','');
    $('div.credit').addClass('required');
    $('div.credit').removeClass('hidden');
    $('div.percentage').addClass('hidden');
    $('div.percentage').removeClass('required');
    $('div.select_discount').addClass('hidden');
  });
});