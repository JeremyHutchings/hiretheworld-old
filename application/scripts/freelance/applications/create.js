function save(draft, silent, onSuccess){
  var submitURL = $('#base_url').val() + 'freelance/applications/ajaxSave';
  
  return function(ev){
    if( typeof ev !== 'undefined' ) ev.preventDefault();

    $('input[name="draft"]').val(draft);
    $('input[name="silent"]').val(silent);
    $('input[name="bid"]').val($('input[name="bid"]').val().replace(/,/g, ''));

    if( (draft == 1) || $('form#application').valid() ) $('form#application').ajaxSubmit({
      url : submitURL,
      dataType: 'json',
      success: function(data) {
        if( silent && data.success ) checkUser(onSuccess);
        else document.location.href = $('#base_url').val() + data.redirect;
      }
    });
  }
}

$(function(){
  contactForm.email = $('input[name = "email-confirm"]').val();
  contactForm.contact = $('input[name = "contact-complete"]').val();

  $('form#application').validate(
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
        min: 'Amount paid must be greater than 0'
      },
      upfront_percent:
      {
        min: 'Please enter a valid percentage',
        max: 'Please enter a valid percentage'
      }
    }
  });

  $('a.btn-submit').click(save(0,1,save(0,0)));
  $('a#save-for-later').click(save(1,0));

  $('input[name="bid"]').keyup(function(ev)
  {
    var bid = $(this).val().replace(/,/g, '');
    var fee_rate = $('input[name="htw-fee-percent"]').val() * 1;
    var paid = bid * ( 1 - fee_rate );
    var htw_fee = bid *  fee_rate;
    var paymentTail = $('input[name="job-payment-tail"]').val();
    $('div#htw-fee').html('$'+htw_fee.toFixed(2)+paymentTail);
    $('div#paid-to-contractor').html('$'+paid.toFixed(2)+paymentTail);
    var prc = $('input[name="upfront_percent"]').val();
    if( prc>0 ) 
      $('input[name="upfront_percent"]').keyup();
    else
      $('input[name="upfront_payment"]').keyup();
  }).keyup();

  $('input[name="upfront_percent"]').keyup(function(ev)
  {
    var amount = ( $(this).val() / 100 ) * $('input[name="bid"]').val().replace(/,/g, '');
    $('input[name="upfront_payment"]').val(amount.toFixed(2));
  });

  $('input[name="upfront_payment"]').keyup(function(ev)
  {
    var amount = $('input[name="bid"]').val().replace(/,/g, '');
    if( amount>0 )
    {
      var prc = ( $(this).val() / amount ) * 100;
      if(!isNaN(prc))
        $('input[name="upfront_percent"]').val(Math.ceil(prc).toFixed(0));
    }
    else
    {
      // infinity -> we should always set the upfront payment to 0
      $('input[name="upfront_percent"]').val(0);
      $('input[name="upfront_percent"]').keyup();
    }
  });
  
  $('input.help').tooltip({position:"center right", offset: [0,10]});
  $('textarea.help').tooltip({position:"center right", offset: [0,10]});

  $('input.char-count , textarea.char-count').keyup(function(ev)
  {
    var current_length = $(this).val().length;
    var max_length = $(this).attr('maxlength');
    var length_remaining = max_length - current_length;
    var name = $(this).attr('name');
    var span = $('.char-count', 'label[for="'+name+'"]');
    span.text(max_length - current_length);
    if( length_remaining < 10 && !span.hasClass('error') )
      $(this).val() = field.val().substring(0,maxlen);
    else if( length_remaining > 10 )
      span.removeClass('error');
  }).keyup();
});



