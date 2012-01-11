$(function()
{
  $('form#payment-form').validate({
    onkeyup: false,
    rules: {
      'password': {remote: $('#base_url').val()+'validate/password/'},
      'amount':{
        required: true,
        number: true,
        min: 0.01,
        max: 1000000
      }
    },
    messages: {
      'password': {remote: 'Invalid password'},
      'amount':{
        min: 'Amount paid must be greater than $0',
        max: 'Amount paid must not exceed $1,000,000'
      }
    }
  });

  var inProgress = false;
  $('a#btn-submit').live('click',function(ev){
    ev.preventDefault();
    if( inProgress ) return;
    if( $('form#payment-form').valid() )
    {
      inProgress = true;
      $('form#payment-form').submit();
    }
  });

  $('input[name="amount"]').keyup(function(ev)
  {
    var amount = $(this).val().replace(/,/g, '');
    var tax_rate = $('input[name="tax-rate"]').val();
    var fee_rate = $('input[name="fee-rate"]').val();
    var tax = tax_rate * fee_rate * amount;
    var total_charge = amount * 1 + tax;
    $('span#tax').html('$' + tax.toFixed(2));
    $('span#total-charge').html('$' + total_charge.toFixed(2));
  });
});