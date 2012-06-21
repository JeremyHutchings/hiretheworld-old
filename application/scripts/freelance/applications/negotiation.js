function changeTerm(el)
{
	var row = el.parents('.term-row');

	if( row.hasClass('their-change') )
	{
		row.removeClass('their-change');
	}

	if( !row.hasClass('my-change') )
	{
		row.addClass('my-change');
	}

	if( row.find('.changed-by').length )
	{
		row.find('.changed-by').html('Your change');
	}
	else
	{
		row.append('<div class="changed-by">Your change</div>');
	}
}

function getTotalCreditCardCharge(){
  var url = $('#base_url').val() + 'ajax/estimateTax/0/'+ $('input[name=total]').val()+'/';
    $('div.add-credit-card-form').parents('form').ajaxSubmit(
    {
      url: url,
      dataType: 'json',
      success: function(data)
      {
        if( data.success === true && data.total)
        {
          $('span.total').html(data.total);
          $('div#total span.total').html(data.total);
        }
      }
    });
}

$(function()
{

	$('.contract-body input,.contract-body textarea').each(function()
	{
		$(this).keydown(function()
		{
			changeTerm($(this));
		});

    $(this).change(function()
    {
      changeTerm($(this));
    });

    if( !$(this).hasClass('not-required') )
		  $(this).addClass('required');
	});

	$('select').change(function()
	{
		changeTerm($(this));
	});

  $('input.char-count , textarea.char-count').keyup(countChars).keyup();

	$('#deadline').datepicker(
	{
		minDate: $('input[name="min_date"]').val(),
    maxDate: '+5Y',
    dateFormat: 'M dd,yy',
    defaultDate : $('input[name="current_date"]').val(),
    onSelect: function()
    {
      changeTerm($(this));
    }
  });

  $('select[name="job_type"]').change(function()
  {
  	if( $(this).val() == 'f' )
  	{
  		$('.bid-row').find('.term-title').html('Budget:');
  		$('.bid-row').find('#unit-div').remove();
      $('.workload-row').slideUp('fast');

      $('input[name="project_timeline"]').val(0);
      $('.timeline-row').slideUp('fast');
      $('.interval-row').slideUp('fast');

      $('.escrow-row').show();
      $('.upfront-percent-container').show();
      calculate_upfront();
  	}
  	else if( $(this).val() == 'h' )
  	{
  		$('.bid-row').find('.term-title').html('Rate:');

      $('.bid-row').find('#unit-div').remove();
      $('.bid-row').find("#bid").after('<span id="unit-div"> /hr</span>');

      if( $('input[name="project_timeline"]').val() == 0 )
      {
        $('#timeline_0').attr('checked', false);
        $('#timeline_1').attr('checked', true);
        $('input[name="interval"]').val(10);
      }

      $('.timeline-row').slideDown('fast');
      $('.workload-row').slideDown('fast');
      $('.interval-row').slideDown('fast');

      $('.escrow-row').hide();
      $('.upfront-percent-container').hide();
      $('input[name="upfront_payment"]').val(0);
      $('.upfront_percent').val(0);
  	}
  	else
  	{
  		$('.bid-row').find('.term-title').html('Rate:');
      $('.workload-row').slideUp('fast');

      $('input[name="project_timeline"]').val(0);
      $('.timeline-row').slideUp('fast');
      $('.interval-row').slideUp('fast');

  		var unit_div = $('.bid-row').find('#unit-div');
  		if( unit_div.length <= 0 )
  		{
  			$('.bid-row').find('.term-value').append('<span id="unit-div"> / <input id="unit_name" class="required" type="text" name="unit_name" value="unit"></span>');
  		}

      $('.escrow-row').show();
      $('.upfront-percent-container').hide();
      $('.upfront_percent').val(0);

      calculate_upfront();
  	}
  });

  $('input[name="auto-billing"]').change(function(ev)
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

  var max_bid = 50000;
  var min_percent = 10;
  var min_payment= 10;

  /* Form validation rules should inherit from the registration widget validator if it exists on the page */
  var formValidator = (typeof registrationValidator === 'object') ? registrationValidator : {rules:{}, messages:{}};
  formValidator.rules.bid = {
    currencyMin: function(element)
    {
      return getMinBid()
    },
    currencyMax: max_bid
  };
  formValidator.rules.upfront_percent = {
    min: min_percent,
    max: 100
  };
  formValidator.rules.upfront_payment = {
    currencyMin: min_payment,
    currencyMax: function(element)
    {
      var job_type = $('select[name="job_type"]');
      job_type = (job_type.length) ? job_type.val() : false;

      if ($('#job_type').val() == 'f')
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

  formValidator.rules.workload =
  {
    min: 1,
    max: 168
  };

  $('form#contract-form').validate(formValidator);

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
  }).change(function(ev) {
    var bid = parseFloat($('input[name="bid"]').val().replace(/,/g, ''));
    $('input[name="bid"]').val(bid.toFixed(2));

    if (bid >= getMinBid())
    {
      calculate_upfront();
    }

  }).keyup();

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

  $('.send-btn').click(function(ev){
    ev.preventDefault();
    var value = '';
    $('input.currency').each(function(index, element) {
      value = $(element).val().replace(/\,/g,'');
      $(element).val( value );
    });

    $('form#contract-form').submit();
  });

  $('.confirm-btn').click(function(ev)
  {
    ev.preventDefault();
    $('form#payment-form').submit();
  });

  $('#timeline_2').click(function()
  {
    $('#interval').val(60);
  });

  $('input[name="project_timeline"]').change(function()
  {
    if( $(this).val() != 0 )
    {
      $('#interval-row').show();
    }
    else
    {
      $('#interval-row').hide();
    }
  });

  // Select "limtited" workload if not selected
  $('input[name="workload"]').keyup(function()
  {
    $(this).siblings('#workload_limited').attr('checked', true);
  });

  $('input[type="radio"][name="payment_method_id"]').change(function(ev)
  {
    if( $(this).val() == '' )
      $('div#new-card').show();
    else
      $('div#new-card').hide();
  });

 // event handler for displaying the new cc info
  $('.pmi input[type="radio"]').click(function(ev) {
    unsetRequired();
    if( $(this).attr('id') === 'payment_method_id_new' ) {
      $('#new-card').show();
      $('.needed').addClass('required');
      setRequired();
    }
    else {
      $('#new-card').hide();
      $('.needed').removeClass('required');
      $('#job-form').valid();
    }
  });

  // show new card info if there are no existing payment methods
  var existing_pm = 0;
  $(':radio[id^=payment_method_id]').each(function() {
    var element = $(this);
    if (element.attr('id').match(/^payment_method_id\d+/) && element.attr('checked'))
    {
      existing_pm++;
      $('#new-card').hide();
    }

  });

  if (existing_pm == 0)
  {
    $('#payment_method_id_new').click();
  }

  validateNewCreditCardForm($('form#payment-form'));

  $('a.file-remover').live('click', fileRemover);

  $('input[name="attachment"]').live('change', function(ev){
    ev.preventDefault();
    $('form#contract-form').ajaxSubmit({
      url: baseURL+'freelance/applications/ajaxSaveCoverLetter',
      dataType: 'json',
      success: function(data) {
        if(data.success)
        {
          fileAdder(data, 9);
        }
        else
        {
          if( data.message )
            showMessage(data.message);
        }
      }
    });
  });
});