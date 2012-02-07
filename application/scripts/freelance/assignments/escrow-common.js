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
    if ($(this).val() == $(this).data('lastAmt'))
    {
      return;
    }
    $(this).data('lastAmt', '');

    var amount = $(this).val().replace(/,/g, '');
    amount = parseFloat(amount);
    amount = (isNaN(amount)) ? 0 : amount;

    var tax_rate = $('input[name="tax-rate"]').val();
    var fee_rate = $('input[name="fee-rate"]').val();
    var fee = fee_rate * amount;
    var freelancer = amount - fee;
    var tax = tax_rate * fee;
    var total_charge = freelancer + fee + tax;

    $('span#fee-amount').html('$' + fee.toFixed(2));
    $('span#tax-amount').html('$' + tax.toFixed(2));
    $('span#fee-tax-amount').html('$' + (fee + tax).toFixed(2));
    $('span#total-amount').html('$' + total_charge.toFixed(2));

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

    var freelancer = $(this).val().replace(/,/g, '');
    freelancer = parseFloat(freelancer);
    freelancer = (isNaN(freelancer)) ? 0 : freelancer;

    var tax_rate = $('input[name="tax-rate"]').val();
    var fee_rate = $('input[name="fee-rate"]').val();
    var amount = freelancer / (1 - fee_rate);
    var fee = fee_rate * amount;
    var tax = tax_rate * fee;
    var total_charge = freelancer + fee + tax;

    $('span#fee-amount').html('$' + fee.toFixed(2));
    $('span#tax-amount').html('$' + tax.toFixed(2));
    $('span#fee-tax-amount').html('$' + (fee + tax).toFixed(2));
    $('span#total-amount').html('$' + total_charge.toFixed(2));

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

  // show unpaid warning if it is available (only happens on approval pages)
  if ($('.unpaid-warning:visible').length)
  {
    feedbackPlacement($('.unpaid-warning'), $('#total-charge'), 'reminder');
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

});