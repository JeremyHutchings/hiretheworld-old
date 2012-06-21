$(function()
{
  var total_balance = parseFloat( $('input[name="sub_amount"]').val() );
  $('form#withdraw-form').validate(
  {
    onkeyup: false,
    rules:
    {
      sub_amount:
      {
        number: true,
        max: total_balance,
        min: function() 
        {
          return parseFloat($('input[name="fee"]').val()) || 0;
        }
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
