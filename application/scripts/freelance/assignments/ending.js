$(function(){
  $('input.rating').rating({required:true});
  $('a.btn-submit').live('click',function(ev)
  {
    $('form#form').validate({
      onkeyup: false,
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
      }
    });
    if ($('form#form').valid()){
      ev.preventDefault();
      $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
      $('form#form').submit();
    }
  });

  $('input[name="amount"]').keyup(function(ev)
  {
    var tax_rate = $('input[name="tax-rate"]').val();
    var fee_rate = $('input[name="fee-rate"]').val();
    var amount = $(this).val().replace(/,$/g, '');
    var tax    = amount * fee_rate * tax_rate;
    var total_charge = amount * 1 + tax;
    $('div#tax').html('$' + tax.toFixed(2));
    $('div#total-charge').html('$' + total_charge.toFixed(2));
  });

  $('input.rating').rating({required:true});
  $('input[name="amount"]').keyup()
});
