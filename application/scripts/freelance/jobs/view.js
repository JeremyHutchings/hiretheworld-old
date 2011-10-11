$(function(){
  
  $('a.withdraw').click(function(ev){
    if( !confirm('Are you sure you want to withdraw your application?') )
      ev.preventDefault();
  });

  $('a.reject').click(function(ev){
    if( !confirm('Are you sure you want to reject this invitation?') )
      ev.preventDefault();
  });

  $('a.rejectApplication').click(function(ev){
    if( !confirm('Are you sure you want to reject this application?') )
      ev.preventDefault();
  });

  $('a.close').click(function(ev){
    if( !confirm('Are you sure you want to close this job?') )
      ev.preventDefault();
  });

  $('a.delete').click(function(ev){
    if( !confirm('Are you sure you want to delete this job?') )
      ev.preventDefault();
  });

  $('input[name="upfront_percent"]','form#apply-form').change(function(ev){
    var dollar_amount = parseInt( $(this).val() ) * $('input[name="bid"]','form#apply-form').val() / 100;
    dollar_amount = dollar_amount.toFixed(2);
    if( $.trim( $(this).val() ) != '' )
    {
      $('div#upfront_amount').html('<strong>You will get $'+dollar_amount+'</strong>');
      $('input[name="upfront_payment"]','form#apply-form').val(dollar_amount);
    }
    else
    {
      $('div#upfront_amount').html('');
      $('input[name="upfront_payment"]','form#apply-form').val('');
    }
  });

  $('input[name="bid"]','form#apply-form').change(function(ev) {
    $('input[name="upfront_percent"]','form#apply-form').change();
  })

  $('form#bid-change').validate(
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
        min: 'Please enter a valid bid'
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
    if($('input[name="bid"]').val() != null)
      $('input[name="bid"]').val($('input[name="bid"]').val().replace(/,/g, ''));
    $('form#bid-change').submit();
  });

  $('input[name="bid"]').keyup(function(ev)
  {
    var bid = $(this).val().replace(/,/g, '');
    var fee_rate = $('input[name="htw-fee-percent"]').val() * 1;
    var paid = bid * ( 1 - fee_rate );
    var htw_fee = bid *  fee_rate;
    $('div#htw-fee').html('$'+htw_fee.toFixed(2));
    $('div#paid-to-contractor').html('$'+paid.toFixed(2));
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
});

// allows the freelancer to close the box on the freelance/jobs/view page if the employer included an invite message 
$('.notification-message-x').live('click',function(ev)
{
  ev.preventDefault();
  $(this).parent().hide();
});
