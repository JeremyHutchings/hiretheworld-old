$(function()
{
  var total_balance = parseFloat( $('input[name="sub_amount"]').val() );
  $('form#withdraw-form').validate(
  {
    onkeyup: false,
    rules:
    {
      amount:
      {
        number: true,
        max: total_balance
      },
      answer:
      {
        remote: $('#base_url').val()+'/validate/securityAnswer/' 
      }
    },
    messages:
    {
      amount:
      {
        max: "The total amount cannot be greater than $"+total_balance.toFixed(2) 
      },
      answer:
      {
        remote: 'Wrong answer!' 
      }
    }
  });
  $('input.dateISO').datepicker({dateFormat: 'yy-mm-dd'});
  $('form#date-form').validate();
});
