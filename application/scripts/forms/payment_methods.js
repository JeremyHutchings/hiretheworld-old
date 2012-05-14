$(function()
{
  var base_url = $('#base_url').val();

  $('.verify-btn').live('click',function(ev)
  {
    ev.preventDefault();

    var link_parts = $(this).attr('href').split('/');
    var payment_id = link_parts[link_parts.length - 2];
    var payment_method_number = $(this).siblings('input[name="pmi-verify-payment-number"]').val();

    $.ajax(
    {
      url: base_url + 'users/pullPaymentMethod/' + payment_id + '/',
      dataType: 'json',
      type: 'post',
      success: function(payment_info)
      {
        if(payment_info.success === true)
        {
          if(parseInt(payment_info.card_tries) <= 0)
            return false;

          var content = $('#pmi-verify-form');
          content.find('.pmi-fallr-card-type').html(payment_info.card_type);
          content.find('.pmi-fallr-card-identifier').html(payment_info.card_identifier);

          if( payment_info.ratio_1.length && payment_info.ratio_2.length )
          {
            content.find('.pmi-fallr-ratio-1').html(payment_info.ratio_1);
            content.find('.pmi-fallr-ratio-2').html(payment_info.ratio_2);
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

          $.fallr('show',
          {
            icon: 'help',
            position: 'center',
            width: '485px',
            content: $('<div>').append(form).html(),
            buttons:
            {
              button1:
              {
                text: 'Submit',
                onclick: function()
                {
                  var fallr = $(this);

                  var amt1 = fallr.find('input[name="amt1"]').val();
                  var amt2 = fallr.find('input[name="amt2"]').val();

                  $.ajax(
                  {
                    url: base_url + 'users/processVerifyPaymentMethod/' + payment_id + '/true/',
                    data: {amt1: amt1, amt2: amt2},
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
                        }
                        else
                        {
                          msg = "Your payment method has been locked because you've entered the wrong amount 3 times. To resolve the problem, please contact the HiretheWorld team at 1-888-771-9675 or by sending a message to support@hiretheworld.com.";

                          // Disable the radio button
                          $('#payment_method_id' + payment_method_number)
                            .prop('checked', false)
                            .prop('disabled', true)
                            .addClass('disabled')
                          .siblings('label')
                            .html(payment_info.card_type + ' ending in ' + payment_info.card_identifier + ' (locked)')
                          .siblings('.zenhelp')
                            .qtip('option', 'content.text', 'This payment method has been locked for security reasons. Please contact the HiretheWorld team at 1-888-771-9675 or by sending a message to support@hiretheworld.com.');

                          fallr.find('.pmi-fallr-verification-container').html('');

                          $('#fallr-button-button1').hide();
                          $('#fallr-button-button2').html('Close');
                        }

                        fallr.find('.pmi-fallr-error-container').fadeOut(0, function()
                        {
                          $(this).html('Verification Failed: ' + msg).fadeIn('fast');
                        });
                      }
                      else
                      {
                        $('#payment_method_id' + payment_method_number)
                          .attr('checked', 'checked')
                        .siblings('label')
                          .html('Pay using ' + payment_info.card_type + ' ending in ' + payment_info.card_identifier)
                        .siblings('.zenhelp')
                          .remove();

                        fallr.find('.pmi-fallr-error-container').hide();
                        $.fallr('hide');
                      }

                      setRequired();
                    }
                  });
                }
              },
              button2:
              {
                text: 'Cancel'
              }
            }
          });

        }
        else
        {
          // Trying to verify a bad payment method
        }
      }
    });
  });
});