function addAddon(el, disable)
{
  if(disable)
  {
    el.addClass('disabled');
  }

  el.addClass('added')
     .addClass('silver')
     .find('.icon').addClass('check')
                   .removeClass('add')
                   .siblings('.text').html('ADDED');
}

function removeAddon(el)
{
  el.removeClass('added')
     .removeClass('silver')
     .removeClass('disabled')
     .find('.icon').removeClass('check')
                   .addClass('add')
                   .siblings('.text').html('ADD');
}

function reCalculate()
{
  $('.add-btn').each(function()
  {
    $(this).siblings('input[type="checkbox"]')
           .prop('checked', $(this).hasClass('added') )
           .prop('disabled', $(this).hasClass('disabled') );
  });

  var previous_prize = $('input[name="previous_prize"]').val();
  var new_prize = 0;
  $('input[type="text"]','div.prize').each(function(index,element)
  {
    new_prize = parseFloat( $(element).val() )  + parseFloat( new_prize );
  })
  if( $('input[type="checkbox"]:checked','form#addons-form').length > 0  || new_prize > previous_prize )
    $('input[type="hidden"][name="feature_selected"]').val('1');

  $('form#addons-form').ajaxSubmit(
  {
    url: $('#base_url').val() + 'designtourney/projects/calculateAddonsPrice/' + $('input[name="project_id"]').val() + '/',
    type: 'post',
    dataType: 'json',
    beforeSubmit: function()
    {
      return $('#addons-form').valid();
    },
    success: function(data)
    {
      if( data.success )
      {
        var balance = parseFloat(data.balance_credit);
        var total   = parseFloat(data.total);
        var tax     = parseFloat(data.tax);
        var amount  = parseFloat(data.amount);

        $('#subtotal').html(moneyFormat(amount));
        $('#tax').html(moneyFormat(tax));
        $('#total').html(moneyFormat(total));

        // Update the paypal form
        $('#paypal-container').html(data.paypal_form);

        if( balance > 0 )
        {
          $('#credits').html('- ' + moneyFormat(balance));
          $('#credits-div').show();
        }
        else
        {
          $('#credits-div').hide();
        }

        if( total > 0 )
        {
          $('#payment-choice').show();
          $('#no-payment-container').hide();
          $('.cancel-btn').hide();

          var payment_container = $('#payment-box');
          payment_container.find('input[name="amount"]').val(amount + tax);
          payment_container.find('input[name="addOns"]').val(data.custom);

          $('span.tax').html(moneyFormat(tax));
          $('span.total').html(moneyFormat(total));
        }
        else if( amount != 0 && balance > 0 )
        {
          $('#payment-choice').hide();
          $('#payment-box').hide();
          $('.cancel-btn').hide();

          var payment_container = $('#no-payment-container');
          payment_container.find('input[name="amount"]').val(amount + tax);
          payment_container.find('input[name="addOns"]').val(data.custom);

          $('#no-payment-container').show();
        }
        else
        {
          $('#payment-choice').hide();
          $('#payment-box').hide();

          $('.cancel-btn').show();
        }
      }

      // Revalidate the payment form
      validateNewCreditCardForm('#payment-form');
    }
  });
}


function addSlider(el)
{
  var min = parseInt($(el).attr('minval'));
  var val = parseInt($(el).attr('value'));

  $(el).slider(
  {
    range: 'min',
    value: val,
    step: 25,
    min: min,
    max: 5000,
    slide: function(event, ui)
    {
      var value = ui.value;
      $(this).siblings('.prize-value').html(moneyFormat(value, true));
      $(this).siblings('input').val(value);

    },
    change: function()
    {
      reCalculate();
    }
  });
}

$(function()
{

  $('.prize-slider').each(function()
  {
    addSlider($(this));
  });


  $('.add-btn').click(function(ev)
  {
    ev.preventDefault();

    if( $(this).hasClass('added') && !$(this).hasClass('disabled') )
    {
      removeAddon($(this));
      if( $(this).parents('.addon-box').attr('id') == 'nda-box' )
        removeAddon($('#see-box').find('.add-btn'));
    }
    else if( !$(this).hasClass('disabled') )
    {
      addAddon($(this), false);

      if( $(this).parents('.addon-box').attr('id') == 'nda-box' )
        addAddon($('#see-box').find('.add-btn'), true);
    }

    reCalculate();
  });

  $('form#addons-form').validate(
  {
    rules:
    {
      feature_selected: 'required'
    },
    messages:
    {
      feature_selected:
      {
        required: 'You must select at least one feature or add or increase a prize'
      }
    }
  });
  $('a#continue').click(function(ev)
  {
    ev.preventDefault();
    var previous_prize = $('input[name="previous_prize"]').val();
    var new_prize = 0;
    $('input[type="text"]','div.prize').each(function(index,element)
    {
      new_prize = parseFloat( $(element).val() )  + parseFloat( new_prize );
    })
    if( $('input[type="checkbox"]:checked','form#addons-form').length > 0  || new_prize > previous_prize )
      $('input[type="hidden"][name="feature_selected"]').val('1');
    $('form#addons-form').submit();
  });

  $('a#add-prizes').click(function(ev)
  {
    ev.preventDefault();

    var prize_count = parseInt( $('div.prize').length + 1 );
    var new_prize = $(
        '<div id="prize_' + prize_count + '" class="prize">' +
          '<label for="prize_' + prize_count + '" class="span-3 clear bold">' + ordinal( prize_count ) + ' Place Prize</label>' +
          '<div class="prize-slider value-slider span-5" maxval="5000" minval="0" value="0"></div>' +
          '<div class="prize-value">' + moneyFormat(0, true) + '</div>' +
          '<input type="hidden" name="prize['+prize_count+']" id="prize_'+prize_count+'" class="span-2 number">' +
          '<div class="remove-prize-btn"></div>' +
        '</div>');


    $('#prizeList').append(new_prize);

    addSlider($('.prize-slider', new_prize));

    addMinPrizeWarning('#prize_' + number_of_prizes);

    reCalculate();
  });

  $('.remove-prize-btn').live(
  {
    click: function()
    {
      $(this).parent().remove();
      reCalculate();
    }
  });

  $('.prize-box').live(
  {
    change: function()
    {
      reCalculate();
    }
  });


  //Setup Warning messages for prizes
  setupPrizes();

  $('#pay-with-paypal').click(function(ev)
  {
    ev.preventDefault();
    alert('Please note that PayPal payments could take up to 5 minutes to process. If you are told by PayPal that your payment was successfully posted, Your contest may not start right away. Please allow up to 5 minutes for our systems to communicate with PayPal. Please do not pay twice.')
    $('form#paypal-form').submit();
  });
  $('a#pay-with-cc').click(function(ev)
  {
    ev.preventDefault();
    $('form#payment-form').attr('action',$(this).attr('href'));
    $('div#payment-box').show();
  });

  $('input[type="radio"][name="payment_method_id"]').change(function(ev)
  {
    if( $(this).val() == '' )
      $('div#new-card').show();
    else
      $('div#new-card').hide();
  });
  $('a#submit-payment').click(function(ev)
  {
    ev.preventDefault();
    $('form#payment-form').submit();
  });
  $('a#publish-contest').click(function(ev)
  {
    ev.preventDefault();
    $('form#publish-form').submit();
  });
  $('select[name="countryCode"]').change();
  $('a#pay-with-cc').show();
  $('a#pay-with-paypal').show();

  validateNewCreditCardForm('#payment-form');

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
    $('#new-card').show();
    $('#payment_method_id_new').click();
  }
})


/* Setup Prize warnings on any additional prizes on the page */
function setupPrizes()
{
  var prize_count = parseInt( $('div.prize').length + 1 );

  //Loop through all the prize boxes except the first one.
  for(var i=2; i<prize_count;i++)
  {
    //If the input box exists
    if($('#prize_' + i).length)
    {
      addMinPrizeWarning('#prize_' + i);
    }
  }
}

function addMinPrizeWarning(elemName)
{
  $(elemName).keyup(function(ev)
  {
    var my_val = parseFloat($(this).val());
    var prize_amount = parseFloat($('input[name="min_prize_amount"]').val());

    if(my_val < prize_amount && my_val > 0 && my_val != '' )
    {
      if(typeof $(this).data('qtip') == 'undefined')
      {
        var amount = moneyFormat(prize_amount);
        feedbackPlacement($('<span for="prize_' + i + '" ><p><strong>Reminder:</strong> Only prizes of ' + amount + ' and above will confer ownership of secondary designs.</p></span>'),$(this), 'reminder');
      }
    }
    else
    {
      $(this).qtip('destroy');
    }
  });
}