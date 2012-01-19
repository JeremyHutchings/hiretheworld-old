$(function()
{
  // warn if total_charge > unpaid amount
  function warn_unpaid(amount)
  {
    var unpaid_amount = $('#unpaid-warning-amount').html();
    unpaid_amount = unpaid_amount.replace(/[^\d\.]+/g, '');

    amount = parseFloat(Number(amount).toFixed(2));
    unpaid_amount = parseFloat(Number(unpaid_amount).toFixed(2));

    var ctrl = $('input[name="amount"]');

    notsuck(ctrl);
    if (amount > unpaid_amount)
    {
      var clone = $('.unpaid-warning').clone();
      feedbackPlacement(clone, ctrl, 'reminder');
    }

  }

  $('input[name="amount"]').keyup(function(ev) {
    var amount = $(this).val().replace(/,/g, '');
    amount = parseFloat(amount);
    amount = (isNaN(amount)) ? 0 : amount;

    var tax_rate = $('input[name="tax-rate"]').val();
    var fee_rate = $('input[name="fee-rate"]').val();
    var fee = fee_rate * amount;
    var escrow = amount - fee;
    var tax = tax_rate * fee;
    var total_charge = escrow + fee + tax;

    $('span#escrow-amount').html('$' + escrow.toFixed(2));
    $('span#fee-amount').html('$' + fee.toFixed(2));
    $('span#tax-amount').html('$' + tax.toFixed(2));

    var ctrl = $('input[name="total"]');
    ctrl.val(total_charge.toFixed(2));
    ctrl.data('previousValue', null).valid();
    notsuck(ctrl);

    warn_unpaid(amount);
  });

  $('input[name="total"]').keyup(function(ev) {
    var total_charge = $(this).val().replace(/,/g, '');
    total_charge = parseFloat(total_charge);
    total_charge = (isNaN(total_charge)) ? 0 : total_charge;

    var tax_rate = $('input[name="tax-rate"]').val();
    var fee_rate = $('input[name="fee-rate"]').val();
    var amount = total_charge / (1 + (tax_rate * fee_rate));
    var fee = fee_rate * amount;
    var escrow = amount - fee;
    var tax = tax_rate * fee;

    $('span#escrow-amount').html('$' + escrow.toFixed(2));
    $('span#fee-amount').html('$' + fee.toFixed(2));
    $('span#tax-amount').html('$' + tax.toFixed(2));

    var ctrl = $('input[name="amount"]');
    ctrl.val(amount.toFixed(2));
    ctrl.data('previousValue', null).valid();
    notsuck(ctrl);

    warn_unpaid(amount);
  });

  if ($('.unpaid-warning:visible').length)
  {
    feedbackPlacement($('.unpaid-warning'), $('#total-charge'), 'reminder');
  }

  $('textarea.payment-memo').keyup(countChars).keyup();

});