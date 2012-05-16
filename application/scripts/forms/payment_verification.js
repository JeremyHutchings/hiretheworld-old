$(function()
{
  var base_url = $('#base_url').val();
  var current_payment_id = null;
  var current_payment_info = null;
  var current_payment_method_number = null;

  var submit_verification = function(lock_page)
  {
    var payment_info = current_payment_info;
    var payment_method_number = current_payment_method_number;

    var fallr = $('#fallr');

    var amt1 = fallr.find('input[name="amt1"]').val();
    var amt2 = fallr.find('input[name="amt2"]').val();

    $.ajax(
    {
      url: base_url + 'users/processVerifyPaymentMethod/' + current_payment_id + '/true/',
      data: {amt1: amt1.replace(/[^\d\.]+/g, ''), amt2: amt2.replace(/[^\d\.]+/g, '')},
      type: 'post',
      dataType: 'json',
      beforeSend: function()
      {
        return fallr.find('form').valid();
      },
      success: function(data)
      {
        var msg = 'Payment method verified.';

        if(data.success === false)
        {
          if( data.tries_left > 0 )
          {
            var try_text = (parseInt(data.tries_left) > 1) ? 'tries' : 'try';
            msg = 'You have provided incorrect verification amounts.  You have ' + data.tries_left + ' ' + try_text + ' left.';

            console.log('test');

            // Failed
            fallr.find('.pmi-fallr-error-container').fadeOut(0, function()
            {
              $(this).html('Verification Failed: ' + msg).fadeIn('fast');
              fallr.find('.pmi-fallr-success-container').fadeOut('fast');
            });
          }
          else
          {
            msg = "Your payment method has been locked because you've entered the wrong amount 3 times.<br />To resolve the problem, please contact the HiretheWorld team at 1-888-771-9675 or by sending a message to support@hiretheworld.com.";

            // Disable the radio button
            if( payment_method_number !== null )
            {
              $('#payment_method_id' + payment_method_number)
                .prop('checked', false)
                .prop('disabled', true)
                .addClass('disabled')
              .siblings('label')
                .html(payment_info.card_type + ' ending in ' + payment_info.card_identifier + ' (locked)')
              .siblings('.zenhelp')
                .qtip('option', 'content.text', 'This payment method has been locked for security reasons. Please contact the HiretheWorld team at 1-888-771-9675 or by sending a message to support@hiretheworld.com.');
            }

            fallr.find('.pmi-fallr-error-container').fadeOut('fast');
            fallr.find('.pmi-fallr-success-container').fadeOut('fast');
            fallr.find('.pmi-fallr-amount-fields').hide();
            fallr.find('.pmi-fallr-submit-btn').hide();
            fallr.find('.pmi-fallr-close-btn').html('Close');
            fallr.find('.pmi-fallr-card-locked').fadeIn('fast');
          }
        }
        else
        {
          if( payment_method_number !== null )
          {
            $('#payment_method_id' + payment_method_number)
              .attr('checked', 'checked')
            .siblings('label')
              .html('Pay using ' + payment_info.card_type + ' ending in ' + payment_info.card_identifier + ' <img src="' + base_url + 'application/images/icon/check-success.png" title="payment verified" alt="this payment is verified" width="15" />');

            fallr.find('.pmi-fallr-error-container').hide();
            $.fallr('hide');

            setRequired();
          }

          // Remove the card from the dropdown
          if( $('.pmi-fallr-payment-methods').length )
          {
            var dropdown = $('.pmi-fallr-payment-methods');
            dropdown.find('option[value="' + payment_info.payment_id + '"]').remove();
            if( dropdown.find('option').length > 0)
            {
              fallr.find('.pmi-fallr-success-container').html('You have successfuly verified ' + payment_info.card_type + ' ending in ' + payment_info.card_identifier).fadeIn('fast');
              fallr.find('.pmi-fallr-error-container').fadeOut('fast');

              dropdown.find('option').first().attr('checked', true);
              dropdown.change();

              fallr.find('input[name="amt1"]').val('');
              fallr.find('input[name="amt2"]').val('');
            }
            else
            {
              $.fallr('hide');
            }
          }
        }
      }
    });
  }

  var verify = function(payment_id, payment_method_number, lock_page)
  {
    $.ajax(
    {
      url: base_url + 'users/pullPaymentMethod/' + payment_id + '/',
      dataType: 'json',
      type: 'post',
      success: function(payment_info)
      {
        if(payment_info.success === true)
        {
          current_payment_id = payment_info.payment_id;
          current_payment_info = payment_info;
          current_payment_method_number = payment_method_number;

          var content = $('#pmi-verify-form');
          content.find('.pmi-fallr-card-type').html(payment_info.card_type);
          content.find('.pmi-fallr-card-identifier').html(payment_info.card_identifier);

          if( payment_info.ratio_1.length && payment_info.ratio_2.length )
          {
            content.find('.pmi-fallr-ratio-1').html(payment_info.ratio_1);
            content.find('.pmi-fallr-ratio-2').html(payment_info.ratio_2);
          }

          if( parseInt(payment_info.card_tries) <= 0 )
          {
            content.find('.pmi-fallr-amount-fields').hide();
            content.find('.pmi-fallr-submit-btn').hide();
            content.find('.pmi-fallr-card-locked').show();
          }
          else
          {
            content.find('.pmi-fallr-card-locked').hide();
            content.find('.pmi-fallr-submit-btn').show();
            content.find('.pmi-fallr-amount-fields').show();
          }

          // Wrap the input into a form so we can run validation on it
          var form = $('<form>').append(content.html());
          form.validate(
          {
            onkeyup: true,
            rules:
            {
              amt1:
              {
                number: true,
                min: 0,
                max: 50000
              },
              amt2:
              {
                number: true,
                min: 0,
                max: 50000
              }
            }
          });

          var fallr_active = !!($('#fallr-wrapper').length > 0);
          if( fallr_active )
          {
            $('#fallr').find('.pmi-fallr-card-type').html(payment_info.card_type);
            $('#fallr').find('.pmi-fallr-card-identifier').html(payment_info.card_identifier);

            if( payment_info.ratio_1.length && payment_info.ratio_2.length )
            {
              $('#fallr').find('.pmi-fallr-ratio-1').html(payment_info.ratio_1);
              $('#fallr').find('.pmi-fallr-ratio-2').html(payment_info.ratio_2);
            }


            if( parseInt(payment_info.card_tries) <= 0 )
            {
              $('#fallr').find('.pmi-fallr-amount-fields').hide();
              $('#fallr').find('.pmi-fallr-submit-btn').hide();
              $('#fallr').find('.pmi-fallr-card-locked').show();
            }
            else
            {
              $('#fallr').find('.pmi-fallr-card-locked').hide();
              $('#fallr').find('.pmi-fallr-submit-btn').show();
              $('#fallr').find('.pmi-fallr-amount-fields').show();
            }
          }
          else
          {

            // Bind buttons
            $('.pmi-fallr-submit-btn').live('click', function(ev)
            {
              ev.preventDefault();
              submit_verification(lock_page);
            });

            $('.pmi-fallr-close-btn').live('click', function(ev)
            {
              ev.preventDefault();
              $.fallr('hide');
            });

            var zIndex = (lock_page) ? 90 : 100;

            $.fallr('show',
            {
              icon: null,
              position: 'center',
              width: '485px',
              content: $('<div>').append(form).html(),
              zIndex: zIndex,
              buttons: null
            },function()
            {
              if( lock_page )
              {
                $('.nav-footer').css(
                {
                  zIndex: 91,
                  position: 'relative'
                });
              }
            });
          }
        }
        else
        {
          // Trying to verify a bad payment method
        }
      }
    });
  }

  $('.verify-btn').live('click',function(ev)
  {
    ev.preventDefault();

    var link_parts = $(this).attr('href').split('/');
    var payment_id = link_parts[link_parts.length - 2];
    var payment_method_number = $(this).parent().siblings('input[name="pmi-verify-payment-number"]').val();

    verify(payment_id, payment_method_number, false);
  });

  if( $('.pmi-fallr-payment-methods').length )
  {
    $('.pmi-fallr-payment-methods').live('change', function()
    {
      verify($(this).val(), null, true);
    }).change();
  }
});