$(function()
{
  $('a.btn-submit').live('click',function(ev)
  {
    $('form#form').validate(
        {
          onkeyup: false,
          rules:
          {
            'password':
            {
              remote: $('#base_url').val()+'freelance/validate/password/'
            },
            'amount':
            {
              required: true,
              number: true,
              min: 0.01,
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
              min: 'Amount paid must be greater than $0',
              max: 'Amount paid must not exceed $1,000,000'
            }
          }
        }
      );
    ev.preventDefault();
    $('form#form').submit();
  });

  $('input[name="amount"]').keyup(function(ev)
  {
    var amount = $(this).val().replace(/,/g, '');
    var tax_rate = $('input[name="tax-rate"]').val();
    var fee_rate = $('input[name="fee-rate"]').val();
    var tax = tax_rate * fee_rate * amount;
    var total_charge = amount * 1 + tax;
    $('div#tax').html('$' + tax.toFixed(2));
    $('div#total-charge').html('$' + total_charge.toFixed(2));
  });

});
