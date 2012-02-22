$(function(){
  var max_bid = 500000;
  var min_bid = 10;
  var min_percent = 10;
  var min_payment= 10;

  // if we have a payment tail, the job type is not fixed
  var min_bid = ($('input[name="job-payment-tail"]').val() != '') ? 5 : min_bid;

  /* Form validation rules should inherit from the registration widget validator if it exists on the page */
  var formValidator = (typeof registrationValidator === 'object') ? registrationValidator : {rules:{}, messages:{}};
  formValidator.rules.bid = {
    currencyMin: min_bid,
    currencyMax: max_bid
  };
  formValidator.rules.upfront_percent = {
    min: min_percent,
    max: 100
  };
  formValidator.rules.upfront_payment = {
    currencyMin: min_payment,
    currencyMax: function(element) {
      var val = parseFloat($('input[name="bid"]').val().replace(/,/g, ''));
      val = (isNaN(val)) ? $('input[name="initial_bid"]').val() : val;
      val = (val > min_payment) ? val : min_payment;
      return val;
    }
  };
  formValidator.messages.upfront_percent = {
    min: 'Please enter a valid percentage (at least 10%)',
    max: 'Please enter a valid percentage'
  };

  $('form#application').validate(formValidator);

  function calculate_upfront()
  {
    var bid = parseFloat($('input[name="bid"]').val().replace(/,/g, ''));
    var percent = parseFloat($('input[name="upfront_percent"]').val().replace(/,/g, ''));
    var payment = parseFloat($('input[name="upfront_payment"]').val().replace(/,/g, ''));

    bid = (isNaN(bid) || (bid < min_bid)) ? min_bid : bid;
    percent = (isNaN(percent) || (percent < min_percent)) ? min_percent : percent;
    payment = (percent / 100) * bid;

    if (payment < min_payment)
    {
      payment = min_payment;
      percent = (payment / bid) * 100;
    }

    notsuck($('input[name="upfront_percent"]').val(Math.round(percent)));
    notsuck($('input[name="upfront_payment"]').val(payment.toFixed(2)));
  }

  $('input[name="bid"]').keyup(function(ev) {
    var bid = parseFloat($('input[name="bid"]').val().replace(/,/g, ''));
    if (bid <= 0)
    {
      var initial_bid = $('input[name="initial_bid"]').val() * 1;
      $('input[name="bid"]').val(initial_bid).keyup();
      return;
    }

    var fee_rate = $('input[name="htw-fee-percent"]').val() * 1;
    var paid = bid * ( 1 - fee_rate );
    var htw_fee = bid *  fee_rate;
    var paymentTail = $('input[name="job-payment-tail"]').val();
    $('div#htw-fee').html('$'+htw_fee.toFixed(2)+paymentTail);
    $('div#paid-to-contractor').html('$'+paid.toFixed(2)+paymentTail);
  }).change(function(ev) {
    var bid = parseFloat($('input[name="bid"]').val().replace(/,/g, ''));
    $('input[name="bid"]').val(bid.toFixed(2));

    if (bid >= min_bid)
    {
      calculate_upfront();
    }

  }).keyup();

  $('input[name="upfront_percent"]').keyup(function(ev) {
    var bid = parseFloat($('input[name="bid"]').val().replace(/,/g, ''));
    var percent = parseFloat($('input[name="upfront_percent"]').val().replace(/,/g, ''));

    if ((bid >= min_bid) && (percent >= min_percent) && (percent <= 100))
    {
      calculate_upfront();
    }

  });

  $('input[name="upfront_payment"]').keyup(function(ev) {
    var bid = parseFloat($('input[name="bid"]').val().replace(/,/g, ''));
    var payment = parseFloat($('input[name="upfront_payment"]').val().replace(/,/g, ''));

    bid = (isNaN(bid) || (bid < min_bid)) ? min_bid : bid;
    payment = (isNaN(payment)) ? min_payment : payment;

    if ((bid >= min_bid) && (payment >= min_payment) && (payment <= bid))
    {
      var percent = (payment / bid) * 100;
      $('input[name="upfront_percent"]').val(Math.round(percent));
    }

  }).change(function(ev) {
    var payment = parseFloat($('input[name="upfront_payment"]').val().replace(/,/g, ''));
    $('input[name="upfront_payment"]').val(payment.toFixed(2));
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
    var value = '';
    $('input.currency').each(function(index, element) {
      value = $(element).val().replace(/\,/g,'');
      $(element).val( value );
    });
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
    var value = '';
    $('input.currency').each(function(index, element) {
      value = $(element).val().replace(/\,/g,'');
      $(element).val( value );
    });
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
