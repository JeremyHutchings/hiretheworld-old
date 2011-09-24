$(function(){
  $('input.rating').rating({required:true});
  var validator;
  validator = $('form#form').validate({
      rules:
      {
        'password':
        {
          remote: $('#base_url').val()+'validate/password/'
        },
        'amount_number':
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
        'amount_number':
        {
          // separatedNumber: 'Please enter a valid amount';
          min: 'Amount paid must be at least $0',
          max: 'Amount paid must not exceed $1,000,000'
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
  
  $('input[name="amount"]').keyup(function(ev)
  {
    var tax_rate = $('input[name="tax-rate"]').val();
    var fee_rate = $('input[name="fee-rate"]').val();
    var amount = $(this).val().replace(/[,$]/g, '');
    validator.element($('input[name="amount_number"]').val(amount)); 
    var tax    = amount * fee_rate * tax_rate;
    var total_charge = amount * 1 + tax;
    $('div#tax').html('$' + tax.toFixed(2));
    $('div#total-charge').html('$' + total_charge.toFixed(2));
  });

  // $('input[name="amount"]').blur(function(ev)
  // {
    // $('input[name="amount_number"').validate({
      // onkeyup: false,
      // rules:
      // {
        // 'amount_number':
        // {
          // required: true,
          // number: true,
          // min: 0,
          // max: 1000000
        // }
      // },
      // messages:
      // {
        // 'amount_number':
        // {
          // // separatedNumber: 'Please enter a valid amount';
          // min: 'Amount paid must be at least $0',
          // max: 'Amount paid must not exceed $1,000,000'
        // }
      // }
    // });
  // });

  $('input.rating').rating({required:true});
  $('input[name="amount"]').keyup()
});
