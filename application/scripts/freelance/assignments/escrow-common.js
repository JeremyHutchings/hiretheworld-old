$(function()
{
  $('input[name="amount"]').keyup(function(ev) {
    var amount = $(this).val().replace(/,/g, '');
    var tax_rate = $('input[name="tax-rate"]').val();
    var fee_rate = $('input[name="fee-rate"]').val();
    var fee = fee_rate * amount;
    var escrow = amount - fee;
    var tax = tax_rate * fee;
    var total_charge = escrow + fee + tax;

    $('span#escrow-amount').html('$' + escrow.toFixed(2));
    $('span#fee-amount').html('$' + fee.toFixed(2));
    $('span#tax-amount').html('$' + tax.toFixed(2));
    $('span#total-charge').html('$' + total_charge.toFixed(2));

    // warn if total_charge > unpaid amount
    var unpaid_amount = $('#unpaid-warning-amount').html();
    unpaid_amount = unpaid_amount.replace(/[^\d\.]+/g, '');

    amount = parseFloat(Number(amount).toFixed(2));
    unpaid_amount = parseFloat(Number(unpaid_amount).toFixed(2));

    notsuck(this);
    if (amount > unpaid_amount)
    {
      var clone = $('.unpaid-warning').clone();
      feedbackPlacement(clone, this, 'reminder');
    }

  });

  if ($('.unpaid-warning:visible').length)
  {
    feedbackPlacement($('.unpaid-warning'), $('#total-charge'), 'reminder');
  }

  $('textarea.payment-memo').keyup(countChars).keyup();

});