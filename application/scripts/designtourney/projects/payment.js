
// Use getTotalCreditCardCharge to determine the amount of tax and return the total the credit card will be charged
function getTotalCreditCardCharge()
{
    var fee = parseFloat($('#subtotalFee').html());
    var prize = parseFloat($('#prizeAmount').html());
    var credits = parseFloat($('#existingCredit').html());

    var url = $('#base_url').val() + 'ajax/estimateTax/'+fee+'/'+prize+'/';

    $('.add-credit-card-form').parents('form').ajaxSubmit(
    {
      url: url,
      dataType: 'json',
      success: function(data)
      {
        if( data.success === true && data.total)
        {
          $('span.tax').html(data.tax);
          $('span.total').html(moneyFormat(data.raw_total - credits));
        }
      }
    });
}

$(function()
{
  $('form#promo-form').validate(
  {
    rules:
    {
      promo_code:
      {
        remote: $('#base_url').val()+'designtourney/validate/promoCode/'
      }
    },
    messages:
    {
      promo_code:
      {
        remote: 'This promo code is invalid'
      }
    },
    errorPlacement: function(error,element)
    {
      element = element.next('a');
      error.insertAfter(element);
    }
  })
  $('form#payment-form').validate(
  {
    rules:
    {
      cardOwner:
      {
        required: function(element)
        {
          return $(element).is(':visible');
        }
      },
      cardNumber:
      {
        required: function(element)
        {
          return $(element).is(':visible');
        }
      },
      expMonth:
      {
        required: function(element)
        {
          return $(element).is(':visible');
        }
      },
      expYear:
      {
        required: function(element)
        {
          return $(element).is(':visible');
        }
      },
      CVDNumber:
      {
        required: function(element)
        {
          return $(element).is(':visible');
        }
      },
      countryCode:
      {
        required: function(element)
        {
          return $(element).is(':visible');
        }
      },
      address1:
      {
        required: function(element)
        {
          return $(element).is(':visible');
        }
      },
      city:
      {
        required: function(element)
        {
          return $(element).is(':visible');
        }
      },
      provinceCode:
      {
        required: function(element)
        {
          return $(element).is(':visible');
        }
      },
      postalCode:
      {
        required: function(element)
        {
          return $(element).is(':visible');
        }
      },
      phone:
      {
        required: function(element)
        {
          return $(element).is(':visible');
        }
      },
      email:
      {
        required: function(element)
        {
          return $(element).is(':visible');
        }
      }
    }
  });
  $('select[name="countryCode"]').change(function(ev)
  {
    var url = $('#base_url').val()+'ajax/provinces/'+$(this).val()+'/';
    $('#province').hide();
    $('select[name="provinceCode"]').html('<option value="">Select One ...');
    $.getJSON(url,function(data)
    {
      if( data.length > 0 )
      {
        for( var i = 0; i < data.length; i++ )
          $('select[name="provinceCode"]').append('<option value="'+data[i].code+'">'+data[i].name+'</option>');
        $('#province').show();
      }
      else
        $('select[name="provinceCode"]').html('<option value="--">Select One ...');
    });
  });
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
  $('a#publish-contest').click(function(ev)
  {
    ev.preventDefault();
    $('form#publish-form').submit();
  })
  $('a#submit-payment').click(function(ev)
  {
    ev.preventDefault();
    $('form#payment-form').submit();
  })
  $('select[name="countryCode"]').change();
  $('a#pay-with-cc').show();
  $('a#pay-with-paypal').show();

  $('a#add-promo-code').click(function(ev)
  {
    ev.preventDefault();
    var td = $('input[name="promo_code"]').closest('td.hidden');
    if( td.is(':visible') )
    {
      td.hide();
      $(this).text('I have a promo code');
    }
    else
    {
      td.show();
      $(this).text('I don\'t have a promo code');
      $('input[name="promo_code"]',td).focus();
    }
  });
  $('a#apply-code').click(function(ev)
  {
    ev.preventDefault();
    $(this).closest('form').submit();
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
    $('#new-card').show();
    $('#payment_method_id_new').click();
  }

});
