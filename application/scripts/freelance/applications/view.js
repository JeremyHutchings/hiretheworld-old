$(function()
{
  $('a.withdraw').click(function(ev){
    if( !confirm('Are you sure you want to withdraw your application?') )
      ev.preventDefault();
  });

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
  }).keyup();

  $('input[name="upfront_percent"]').keyup(function(ev)
  {
    var amount = ( $(this).val() / 100 ) * $('input[name="bid"]').val().replace(/,/g, '');

    $('div#upfront-amount').html('$'+amount.toFixed(2));
    $('input[name="upfront_payment"]').val(amount);
  }).keyup();
  
  var originalHeight = $('div#coverletter-content').height()-20;
  var allowedHeight = $('div#left-col').parent().height() - $('div#application-header').height() - 60;
  var currentHeight = 0;
  if( $('div#coverletter-content').height() > allowedHeight ) 
  {
    $('div#coverletter-content').height(allowedHeight);
    $('a#read-more').show();
  }

  $("a#read-more").live('click', function(ev){
    ev.preventDefault();
    if(currentHeight > allowedHeight){
      currentHeight = allowedHeight;
      $('a#read-more').html('Read More');
    }
    else {
      currentHeight = originalHeight;
      $('a#read-more').html('Close');
    }
    $('div#coverletter-content').height(currentHeight);
  });

  $('a.btn-submit').click(function(ev)
  {
    ev.preventDefault();
    var form = $(this).parents('form#message-box');
    form.ajaxSubmit({
      success: function(data) {
        form.parent().find('div.interview').html(data).change();
        form.find('.body').val('');
      }
    });
  });

  $('div.interview').change(function(ev){
    $(this).scrollTop($(this).find('div.interview-thread').height());
  }).change();
});
