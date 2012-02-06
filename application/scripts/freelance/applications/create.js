$(function(){
  /* Form validation rules should inherit from the registration widget validator if it exists on the page */
  var formValidator = (typeof registrationValidator === 'object') ? registrationValidator : {rules:{}, messages:{}};
  formValidator.rules.bid = {currencyMin: 0};
  formValidator.rules.upfront_percent = {min: 0, max: 100};
  formValidator.messages.bid = {currencyMin: 'Amount paid must be greater than 0'};
  formValidator.messages.upfront_percent = {min: 'Please enter a valid percentage', max: 'Please enter a valid percentage'};

  $('form#application').validate(formValidator);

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
      $('input[name="upfront_percent"]').val(0).keyup();
    }
  });

  $('input.help').tooltip({position:"center right", offset: [0,10]});
  $('textarea.help').tooltip({position:"center right", offset: [0,10]});

  $('input.char-count , textarea.char-count').keyup(countChars).keyup();

  $('a.btn-submit').click(function(ev){
    ev.preventDefault();
    var value = '';
    $('input.currency').each(function(index, element) {
      value = $(element).val().replace(/\,/g,'');
      $(element).val( value );
    });
    $('input[name="draft"]').val(0);
    $('form#application').submit();
  });

  $('a#save-for-later').click(function(ev){
    ev.preventDefault();
    $('input[name="draft"]').val(1);
    $('form#application').ajaxSubmit({
      url: baseURL+'freelance/applications/ajaxSave',
      dataType: 'json',
      success: function(data) {
        showMessage(data.message);
      }
    });
  });

  $('a.file-remover').live('click', fileRemover);

  $('input[name="attachment"]').live('change', function(ev){
    ev.preventDefault();
    $('input[name="draft"]').val(1);
    $('form#application').ajaxSubmit({
      url: baseURL+'freelance/applications/ajaxSave',
      dataType: 'json',
      success: function(data) {
        if(data.success) fileAdder(data);
        else showMessage(data.message);
      }
    });
  });

  //Expander code

  $('.expander-content').hide();

  $('.expander li#brief-button').removeClass('current');

  $('.expander').removeClass('frame light-grey');
  $('.expander').toggleClass('closed');

  $('.expander li#brief-button a').click(function(ev) {
    ev.preventDefault();
    $('.expander').toggleClass('closed');
    $('.expander-content').slideToggle();

    if ($('.expander').hasClass('closed')) {
      // We just changed it to closed, change classes, etc to match
      $('.expander li#brief-button a').html('View Job Posting');
      $('.expander li#brief-button').removeClass('current');
      $('.expander, .expander-content').removeClass('frame light-grey');
    }
    else {
      // We just changed it to open, change classes, etc to match
      $('.expander li#brief-button a').html('Hide Job Posting');
      $('.expander li#brief-button').addClass('current');
      $('.expander, .expander-content').addClass('frame light-grey');
    }
  })
});
