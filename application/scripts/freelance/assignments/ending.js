$(function(){
  $('input.rating').rating({
    required: true,
    callback: function(value, link) {
      var lastStarRating = $('.star-rating', $(this).siblings('.star-rating-control')).last();
      notsuck(lastStarRating);
    }
  });

  var validator;
  validator = $('form#form').validate({
      rules:
      {
        'password':
        {
          remote: $('#base_url').val()+'validate/password/'
        },
        'amount':
        {
          required: true,
          number: true,
          min: 0,
          max: 1000000
        }

      },
      messages:
      {
        'password':
        {
          remote: 'Invalid password'
        },
        'amount':
        {
          min: 'Amount paid must be at least $0',
          max: 'Amount paid must not exceed $1,000,000'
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
          var top = $('input.error:first').offset.top;
          $(document).scrollTop(top - 20);
          }, 0);
        }
      });

  $('a.btn-submit').live('click',function(ev)
  {
    ev.preventDefault();
    $('form#form').submit();
  });

  $('input[name="reason_id"]').change(function(ev)
  {
    if ($(this).val() != 1) //Assignment not completed or cancelled
    {
      $('input[name="amount_number"]').val(0.00).keyup();
    }
    else
    {
      $('input[name="amount_number"]').val($('input[name=initial-remaining]').val()+'.00').keyup();
    }
  });

  $('input[name="amount_number"]').keyup(function(ev)
  {
    var tax_rate = $('input[name="tax-rate"]').val();
    var fee_rate = $('input[name="fee-rate"]').val();
    var amount = $(this).val().replace(/[,$]/g, '');
    validator.element($('input[name="amount"]').val(amount));
    var tax    = amount * fee_rate * tax_rate;
    var total_charge = amount * 1 + tax;
    $('div#tax').html('$' + tax.toFixed(2));
    $('div#total-charge').html('$' + total_charge.toFixed(2));
  });

  $('input.rating').rating({required:true});
  $('input[name="amount_number"]').keyup()
});
