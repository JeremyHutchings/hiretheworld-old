$(function(){
  $('form#application').validate(
  {
    rules:
    {
      bid:
      {
        min: 0
      },
      upfront_percent:
      {
        min: 0,
        max: 100
      }
    },
    messages:
    {
      bid:
      {
        min: 'Amount paid must be greater than 0'
      },
      upfront_percent:
      {
        min: 'Please enter a valid percentage',
        max: 'Please enter a valid percentage'
      }
    }
  });

  $('a.btn-submit').click(function(ev)
  {
    ev.preventDefault();
    $('input[name="bid"]').val($('input[name="bid"]').val().replace(/,/g, ''));
    $('form#application').submit();
  });

  $('input[name="bid"]').keyup(function(ev)
  {
    var bid = $(this).val().replace(/,/g, '');
    var fee_rate = $('input[name="htw-fee-percent"]').val() * 1;
    var total_charge = bid / ( 1 - fee_rate );
    var htw_fee = total_charge *  fee_rate;
    $('div#htw-fee').html('$'+htw_fee.toFixed(2));
    $('div#total-charge').html('$'+total_charge.toFixed(2));
    $('input[name="upfront_percent"]').keyup();
  });

  $('input[name="upfront_percent"]').keyup(function(ev)
  {
    var amount = ( $(this).val() / 100 ) * $('input[name="bid"]').val().replace(/,/g, '');

    $('div#upfront-amount').html('$'+amount.toFixed(2));
    $('input[name="upfront_payment"]').val(amount);
  });

  $('input[name="bid"]').keyup();
  $('input[name="upfront_percent"]').keyup();
  
  $('input.help').tooltip({position:"center right", offset: [0,10]});
  $('textarea.help').tooltip({position:"center right", offset: [0,10]});
});
