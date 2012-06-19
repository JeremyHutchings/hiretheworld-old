$(function(){
  var max_bid = 50000;
  var min_percent = 10;
  var min_payment= 10;

  function getMinBid()
  {
    var job_type = $('select[name="job_type"]');
    job_type = (job_type.length) ? job_type.val() : false;

    if(job_type == 'h')
    {
      return 1;
    }

    return 10;
  }

  function getPaymentTail()
  {
    var job_type = $('select[name="job_type"]');
    job_type = (job_type.length) ? job_type.val() : false;

    if(job_type == 'h')
    {
      return ' / hour';
    }
    else if(job_type == 'f')
    {
      return '';
    }
    else
    {
      return ' / ' + $('input[name="unit_name"]').val();
    }
  }

  /* Form validation rules should inherit from the registration widget validator if it exists on the page */
  var formValidator = (typeof registrationValidator === 'object') ? registrationValidator : {rules:{}, messages:{}};
  formValidator.rules.bid = {
    currencyMin: function(element)
    {
      return getMinBid();
    },
    currencyMax: max_bid
  };
  formValidator.rules.upfront_percent = {
    min: min_percent,
    max: 100
  };
  formValidator.rules.upfront_payment = {
    currencyMin: min_payment,
    currencyMax: function(element) {

      var job_type = $('select[name="job_type"]');
      job_type = (job_type.length) ? job_type.val() : false;
      if (job_type == 'f')
      {
        var val = parseFloat($('input[name="bid"]').val().replace(/,/g, ''));
        val = (isNaN(val)) ? $('input[name="initial_bid"]').val() : val;
        val = (val > min_payment) ? val : min_payment;
        return val;
      }

      return max_bid;
    }
  };
  formValidator.messages.upfront_percent = {
    min: 'Please enter a valid percentage (at least 10%)',
    max: 'Please enter a valid percentage'
  };

  formValidator.rules.interval = {
    min: 10,
    max: 1000
  };

  formValidator.rules.deadline = {
    date: true,
    dpDate: true
  };

  $('#deadline').datepicker(
  {
    minDate: $('input[name="min_date"]').val(),
    maxDate: '+5Y',
    dateFormat: 'M dd,yy',
    defaultDate : $('input[name="current_date"]').val()
  });

  $('form#application').validate(formValidator);

  function calculate_upfront()
  {
    var bid = parseFloat($('input[name="bid"]').val().replace(/,/g, ''));
    var percent = parseFloat($('input[name="upfront_percent"]').val().replace(/,/g, ''));
    var payment = parseFloat($('input[name="upfront_payment"]').val().replace(/,/g, ''));

    bid = (isNaN(bid) || (bid < getMinBid())) ? getMinBid() : bid;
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

    var fee_html = ( !isNaN(htw_fee) ) ? '$'+htw_fee.toFixed(2)+getPaymentTail() : '-';
    var paid_html = ( !isNaN(paid) ) ? '$'+paid.toFixed(2)+getPaymentTail() : '-';

    $('div#htw-fee').html(fee_html);
    $('div#paid-to-contractor').html(paid_html);
  }).change(function(ev) {
    var bid = parseFloat($('input[name="bid"]').val().replace(/,/g, ''));
    $('input[name="bid"]').val(bid.toFixed(2));

    if (bid >= getMinBid())
    {
      calculate_upfront();
      $(this).keyup();
    }

  }).keyup();

  $('input[name="unit_name"]').live('keyup', function()
  {
    $('input[name="bid"]').keyup();
  });

  $('input[name="upfront_percent"]').change(function(ev) {
    var bid = parseFloat($('input[name="bid"]').val().replace(/,/g, ''));
    var percent = parseFloat($('input[name="upfront_percent"]').val().replace(/,/g, ''));

    if ((bid >= getMinBid()) && (percent >= min_percent) && (percent <= 100))
    {
      calculate_upfront();
    }

  });

  $('input[name="upfront_payment"]').keyup(function(ev) {
    var bid = parseFloat($('input[name="bid"]').val().replace(/,/g, ''));
    var payment = parseFloat($('input[name="upfront_payment"]').val().replace(/,/g, ''));

    bid = (isNaN(bid) || (bid < getMinBid())) ? getMinBid() : bid;
    payment = (isNaN(payment)) ? min_payment : payment;

    if ((bid >= getMinBid()) && (payment >= min_payment) && (payment <= bid))
    {
      var percent = (payment / bid) * 100;
      $('input[name="upfront_percent"]').val(Math.round(percent));
    }

  }).change(function(ev) {
    var payment = parseFloat($('input[name="upfront_payment"]').val().replace(/,/g, ''));
    $('input[name="upfront_payment"]').val(payment.toFixed(2));
  });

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

  $('#timeline_2').click(function()
  {
    $('#interval').val(60);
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
      url: baseURL+'freelance/applications/ajaxSave/',
      dataType: 'json',
      success: function(data) {

        if( data.message )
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
      url: baseURL+'freelance/applications/ajaxSave/',
      dataType: 'json',
      success: function(data) {
        if(data.success)
        {
          fileAdder(data);
        }
        else
        {
          if( data.message )
            showMessage(data.message);
        }
      }
    });
  });

$('select[name="job_type"]').change(function()
  {
    if( $(this).val() == 'f' )
    {
      $('.bid-row').find('.term-title').html('Budget:');
      $('.bid-row').find('#unit-div').remove();
      $('.workload-row').slideUp('fast');

      $('input[name="project_timeline"]').val(0);

      $('.billing-btn').hide();
      $('#autobilling-container').slideUp('fast');

      $('.fixed-escrow-hint').show();
      $('.non-fixed-escrow-hint').hide();

      $('.escrow-row').show();
      $('.escrow-hint').show();
      $('.upfront-percent-container').show();
      calculate_upfront();
    }
    else if( $(this).val() == 'h' )
    {
      $('.bid-row').find('.term-title').html('Rate:');

      $('.bid-row').find('#unit-div').remove();
      $('.bid-row').find("#bid").after('<span id="unit-div"> /hr</span>');

      $('.workload-row').slideDown('fast');
      $('.billing-btn').show();

      $('.escrow-row').hide();
      $('.escrow-hint').hide();
      $('input[name="upfront_payment"]').val(0);

      $('.fixed-escrow-hint').hide();
      $('.non-fixed-escrow-hint').show();

      $('.upfront-percent-container').hide();
      $('.upfront_percent').val(0);

      if( $('input[name="project_timeline"]').val() == 0 )
      {
        $('#timeline_0').attr('checked', false);
        $('#timeline_1').attr('checked', true);
        $('input[name="interval"]').val(10);
      }
    }
    else
    {
      $('.bid-row').find('.term-title').html('Rate:');
      $('.workload-row').slideUp('fast');

      $('input[name="project_timeline"]').val(0);

      $('.billing-btn').hide();
      $('#autobilling-container').slideUp('fast');

      $('.fixed-escrow-hint').hide();
      $('.non-fixed-escrow-hint').show();

      var unit_div = $('.bid-row').find('#unit-div');
      if( unit_div.length <= 0 )
      {
        $('.bid-row').find('.term-value').append('<span id="unit-div"> / <input id="unit_name" class="required" type="text" name="unit_name" value="unit"></span>');
      }
      else
      {
        unit_div.html('<span id="unit-div"> / <input id="unit_name" class="required" type="text" name="unit_name" value="unit"></span>');
      }

      $('.escrow-row').show();
      $('.escrow-hint').show();

      $('.upfront-percent-container').hide();
      $('.upfront_percent').val(0);

      calculate_upfront();
    }

    // reset fees
    $('input[name="bid"]').keyup();
  });

  $('input[name="auto-billing"]').click(function(ev)
  {
    if( $(this).val() == 's' )
    {
      // Default Settings
      $('#autobilling-container').hide();
      $('#timeline_0').attr('checked', false);
      $('#timeline_1').attr('checked', true);
      $('input[name="interval"]').val(10);
    }
    else
    {
      $('#autobilling-container').show();
    }
  });

  //Expander code
  $('.expander-content').hide();

  $('.expander li#brief-button').removeClass('current');

  $('.expander').removeClass('frame light-grey');
  $('.expander').toggleClass('closed');

  var handler = expanderHandler('Hide Project Details', 'View Project Details');
  $('.expander li#brief-button a').click(handler);
});
