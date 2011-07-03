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
      password:
      {
        remote: $('#base_url').val()+'/validate/password/' 
      }
    },
    messages:
    {
      amount:
      {
        max: "The total amount cannot be greater than $"+total_balance.toFixed(2) 
      },
      password:
      {
        remote: 'Invalid password' 
      }
    }
  });
  $('input.dateISO').datepicker({dateFormat: 'yy-mm-dd'});
  $('form#date-form').validate();
});
