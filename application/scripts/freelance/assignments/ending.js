$(function(){
  // check job type on load
  var job_type = $('#job-type');
  job_type = (job_type.length) ? job_type.html() : false;

  $('input.rating').rating({
    required: true,
    callback: function(value, link) {
      var lastStarRating = $('.star-rating', $(this).siblings('.star-rating-control')).last();
      notsuck(lastStarRating);
    }
  });

  var validator = $('form#form').validate({
    ignore: "",
    rules:
    {
      'answer':
      {
        remote: $('#base_url').val()+'validate/securityAnswer/'
      },
      'amount_number':
      {
        required: true,
        currencyMin: 0,
        currencyMax: 50000
      }
    },
    messages:
    {
      'answer':
      {
        remote: 'Wrong answer'
      },
      'amount_number':
      {
        currencyMin: 'Amount paid must be at least $0',
        currencyMax: 'Amount paid must not exceed $50,000'
      }
    },
    errorPlacement: function(error, element) {
      // custom error placement for star rating fields
      if (element.hasClass('star-rating-applied'))
      {
        var lastStarRating = $('.star-rating', element.siblings('.star-rating-control')).last();
        feedbackPlacement(error, lastStarRating);
      }
      else if (element.attr('name') == 'amount')
      {
        feedbackPlacement(error, $('input[name=amount_number]'));
      }
      else
      {
        feedbackPlacement(error, element);
      }
    },
    invalidHandler: function(form) {
      setTimeout(function() {
        if($('input.error:first').length < 1)
        {
          return;
        }
        var top = $('input.error:first').offset().top;
        $(document).scrollTop(top - 20);
      }, 0);
    }
  });

  $('input[name="reason_id"]').change(function(ev)
  {
    var t = $('input[name="amount_number"]');
    if ($(this).val() != 1) //Assignment not completed or cancelled
    {
      t.val(0.00).keyup();
    }
    else
    {
      t.val($('input[name=initial-remaining]').val()).keyup();
    }
  });

  if($('input[name="amount_number"]').val() == 0)
  {
    $('#account-charged-message').hide();
  }

  $('input[name="amount_number"]').keyup(function(ev) {
    var initial_unpaid = parseFloat($('input[name="initial-unpaid"]').val());

    var tax_rate = parseFloat($('input[name="tax-rate"]').val());
    var fee_rate = parseFloat($('input[name="fee-rate"]').val());
    var inescrow = parseFloat($('input[name="amount_inescrow"]').val());
    var amount = parseFloat($(this).val().replace(/[,$]/g, ''));
    amount = (isNaN(amount)) ? 0 : amount;

    var reason_id = $('input[name="reason_id"]:checked').val();

    validator.element($('input[name="amount"]').val(amount));
    var subtotal = amount - inescrow;
    subtotal = (subtotal < 0) ? 0 : subtotal;

    var tax = subtotal * fee_rate * tax_rate;
    var total_charge = subtotal + tax;

    $('#subtotal').html('$' + subtotal.toFixed(2));
    $('#tax').html('$' + tax.toFixed(2));
    $('#total-charge').html('$' + total_charge.toFixed(2));

    if(amount > 0)
    {
      $('#account-charged-message').find('input').addClass("required");
      $('#account-charged-message').slideDown();
    }
    else
    {
      $('#account-charged-message').slideUp();
      $('#account-charged-message').find('input').removeClass("required");
    }

    // don't need to warn if not fixed
    if (job_type != 'f')
    {
      return;
    }

    // warn if total_charge > unpaid amount
    var unpaid_amount = $('input[name="amount-unpaid-warn"]').val();
    var overpaid_amount = amount - initial_unpaid;
    if (unpaid_amount >= 0)
    {
      overpaid_amount = overpaid_amount.toFixed(2);
      $('#overpaid-warning-amount').html('$' + overpaid_amount);
    }

    amount = parseFloat(Number(amount).toFixed(2));
    unpaid_amount = parseFloat(Number(unpaid_amount).toFixed(2));

    var ctrl = $('input[name="amount_number"]');
    notsuck(ctrl);
    if ((amount > unpaid_amount) && (unpaid_amount >= 0))
    {
      var clone = $('.unpaid-warning').clone();
      feedbackPlacement(clone.html(), ctrl, 'reminder');
    }

    var ctrl = $('#total-charge');
    notsuck(ctrl);
    if ((unpaid_amount > 0) && (overpaid_amount > 0))
    {
      var clone = $('#overpaid-warning-amount').closest('div').clone();
      feedbackPlacement(clone.html(), ctrl, 'reminder');
    }

  }).keyup();

  $('a#btn-submit').live('click',function(ev) {
    ev.preventDefault();
    $(this).closest('form').submit();
  });

});
