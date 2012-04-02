$(function()
{
  // check job type on load
  var job_type = $('#job-type');
  job_type = (job_type.length) ? job_type.html() : false;

  // round to two decimal places (use this to be consistent with how
  // the application handles fractions internally
  function round2(value)
  {
    value = (typeof(value) === 'number') ? value : parseFloat(Number(value.replace(/[\$,]/g, '')));
    if (isNaN(value))
    {
      return 0;
    }

    return Math.round(value * 100) / 100;
  }

  // warn if total_charge > unpaid amount
  function warn_unpaid(amount)
  {
    // don't need to warn if not fixed
    if (job_type != 'f')
    {
      return;
    }

    var unpaid_amount = $('#unpaid-warning-amount').html();
    unpaid_amount = unpaid_amount.replace(/[^\d\.]+/g, '');

    amount = round2(amount);
    unpaid_amount = round2(unpaid_amount);

    var ctrl = $('input[name="amount"]');

    notsuck(ctrl);
    if (amount > unpaid_amount)
    {
      var clone = $('.unpaid-warning').clone();
      feedbackPlacement(clone, ctrl, 'reminder');
    }

  }

  function updateApprovePayment()
  {
    var escrow_amount = $('#escrow-amount');
    if (escrow_amount.length == 0)
    {
      return;
    }

    var amount = round2(escrow_amount.html());

    var checked = $('#use-escrow').is(':checked');

    var inescrow = $('input[name="inescrow"]').val();
    inescrow = (inescrow < amount) ? inescrow : amount;

    var tax_rate = $('input[name="tax-rate"]').val();
    var fee_rate = $('input[name="fee-rate"]').val();

    var subtotal = (checked) ? amount - inescrow : amount;

    var fee = round2(fee_rate * subtotal);
    var freelancer = round2(subtotal - fee);
    var tax = round2(tax_rate * fee);
    var total_charge = round2(freelancer + fee + tax);

    $('span#escrow-used').html('$' + (amount - subtotal).toFixed(2));
    $('span#subtotal').html('$' + subtotal.toFixed(2));

    $('span#fee-amount').html('$' + fee.toFixed(2));
    $('span#tax-amount').html('$' + tax.toFixed(2));
    $('span#fee-tax-amount').html('$' + (fee + tax).toFixed(2));
    $('span#total-charge').html('$' + total_charge.toFixed(2));
  }

  $('input[name="amount"]').keyup(function(ev) {
    if ($(this).val() == $(this).data('lastAmt'))
    {
      return;
    }
    $(this).data('lastAmt', '');

    var amount = round2($(this).val());

    var checked = $('#use-escrow').is(':checked');

    var inescrow = $('input[name="inescrow"]').val();
    inescrow = (inescrow < amount) ? inescrow : amount;

    var tax_rate = $('input[name="tax-rate"]').val();
    var fee_rate = $('input[name="fee-rate"]').val();

    var subtotal = (checked) ? amount - inescrow : amount;

    var fee = round2(fee_rate * subtotal);
    var freelancer = round2(subtotal - fee);
    var tax = round2(tax_rate * fee);
    var total_charge = round2(freelancer + fee + tax);

    $('span#escrow-used').html('$' + (amount - subtotal).toFixed(2));
    $('span#subtotal').html('$' + subtotal.toFixed(2));

    $('span#fee-amount').html('$' + fee.toFixed(2));
    $('span#tax-amount').html('$' + tax.toFixed(2));
    $('span#fee-tax-amount').html('$' + (fee + tax).toFixed(2));
    $('span#total-charge').html('$' + total_charge.toFixed(2));

    var ctrl = $('input[name="freelancer"]');
    ctrl.val(freelancer.toFixed(2));
    ctrl.data('lastAmt', ctrl.val());
    ctrl.data('previousValue', null).valid();
    notsuck(ctrl);

    warn_unpaid(amount);
  });

  $('input[name="freelancer"]').keyup(function(ev) {
    if ($(this).val() == $(this).data('lastAmt'))
    {
      return;
    }
    $(this).data('lastAmt', '');

    var freelancer = round2($(this).val());

    var tax_rate = $('input[name="tax-rate"]').val();
    var fee_rate = $('input[name="fee-rate"]').val();
    var amount = round2(freelancer / (1 - fee_rate));
    var fee = round2(fee_rate * amount);
    var tax = round2(tax_rate * fee);
    var total_charge = round2(freelancer + fee + tax);

    $('span#fee-amount').html('$' + fee.toFixed(2));
    $('span#tax-amount').html('$' + tax.toFixed(2));
    $('span#fee-tax-amount').html('$' + (fee + tax).toFixed(2));
    $('span#total-charge').html('$' + total_charge.toFixed(2));

    var ctrl = $('input[name="amount"]');
    ctrl.val(amount.toFixed(2));
    ctrl.data('lastAmt', ctrl.val());
    ctrl.data('previousValue', null).valid();
    notsuck(ctrl);

    warn_unpaid(amount);
  });

  // detail link handler
  $('#fee-tax-detail').click(function(ev) {
    $('.fee-tax-detail').hide();

    var fee_rate = $('input[name="fee-rate"]').val();
    if (fee_rate > 0) {
      $('.fee-detail').show();
    }

    var tax_rate = $('input[name="tax-rate"]').val();
    if (tax_rate > 0) {
      $('.tax-detail').show();
    }

    return false;
  });

  // initialize qtip for summary bar
  $('.bar-container .bar-segment').qtip({
    content: function() {
      var classes = $(this).attr('class').split(' ');
      var id = '#summary-detail-' + classes[1];

      return $(id).html();
    },
    position: {
      my: 'bottom middle',
      at: 'top middle'
    }
  });

  $('.bar-summary-container').qtip({
    content: function() {
      var classes = $('.bar-segment', this).attr('class').split(' ');
      var id = '#summary-detail-' + classes[1];

      return $(id).html();
    },
    position: {
      my: 'bottom middle',
      at: 'top middle'
    }
  });

  // handler for manage escrow button
  $('#manage-escrow').click(function() {
    $(this).hide();
    $('.withdraw-escrow-container').show();
  });

  // show unpaid warning if it is available (only happens on approval pages)
  if ($('.unpaid-warning:visible').length)
  {
    feedbackPlacement($('.unpaid-warning'), $('#escrow-amount'), 'reminder');
  }

  // initialize memo counters
  $('textarea.payment-memo').keyup(countChars).keyup();

  // expand and collapse buttons
  $('.workroom .t-expand .expand-button').click(function() {
    var tr = $(this).closest('tr');
    $('.expand-button', tr).hide();
    $('.collapse-button', tr).show();
    $('.t-description .detail-subsection', tr).show();
  });

  $('.workroom .t-expand .collapse-button').click(function() {
    var tr = $(this).closest('tr');
    $('.expand-button', tr).show();
    $('.collapse-button', tr).hide();
    $('.t-description .detail-subsection', tr).hide();
  });

  $('a#btn-submit').live('click',function(ev) {
    ev.preventDefault();
    $(this).closest('form').submit();
  });

  // handle 'use escrow' checkbox
  $('#use-escrow').click(function(ev) {
    var checked = $(this).is(':checked');
    if (checked)
    {
      $('.escrow-inuse').show();
    }
    else
    {
      $('.escrow-inuse').hide();
    }

    // one of the following will run
    $('input[name="amount"]').keyup();
    updateApprovePayment();
  });

});