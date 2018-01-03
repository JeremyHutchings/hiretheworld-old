$(function() {

  // Show coming soon modal
  $('#coming-soon-announcement').modal('show');
  $('.project-type-choice a[href="#"]').click(function(ev) {
    ev.preventDefault();
    $('#coming-soon-announcement').modal('show');
  });

  // Don't cache any ajax calls
  $.ajaxSetup({ cache: false });

  // Toggle the HTW sign up form on click
  $('#signup').on('click', '#signup-link', function(ev) {
    ev.preventDefault();
    $('#login-form').slideToggle('fast');
    $('#signup-form').slideToggle('fast');

    $(".signup-title").text("Sign up to Complete your Project!");
    $("#signup-link").hide();
    $("#login-link").show();
    setTimeout( function() { $(window).resize(); }, 0 );

    // Kill validation messages on the login form
    $('#login-form input').each( function(index, element) {
      notsuck(element);
    });
  });

  // Toggle the HTW login form
  $('#signup').on('click', '#login-link', function(ev) {
    ev.preventDefault();
    $('#signup-form').slideToggle('fast');
    $('#login-form').slideToggle('fast');

    $(".signup-title").text("Sign in to Complete your Project!");
    $("#login-link").hide();
    $("#signup-link").show();

    setTimeout( function() { $(window).resize(); }, 0 );

    // Kill validation messages on the signup form
    $('#signup-form input').each( function(index, element) {
      notsuck(element);
    });
  });

  // Popover for privacy checkbox
  $('#privacy-checkbox').popover({trigger: 'hover'});

  // Popover for privacy link
  $('.edit-privacy-link.make-private').popover({trigger: 'hover'});

  // The session fields will save info to session on change
  $('#step-one-form').on('change', '.session', function(ev) {
    var url = '/designtourney/projects/saveToSession';
    var organization_name = $('#organization_name').val();

    if( $('#private').is(':checked') ) {
      $.post(url, {organization_name: organization_name, is_private: true});
    } else {
      $.post(url, {organization_name: organization_name});
    }
  });

  // Simple spam repeller
  $('#signup-form').on('click', 'button[type="submit"]', function(ev) {
    ev.preventDefault();
    $('#signup-form').append($('<input type="hidden" name="jscheck" />').val($('#email_address').val()));
    $('#signup-form').submit();
  });

  // Validation for registration form
  $('#signup-form').validate(
  {
    rules:
    {
      email_address:
      {
        remote: $('#base_url').val()+'validate/unique/email_address/'
      }
    },
    messages:
    {
      email_address:
      {
        remote: 'This email address is already registered.'
      }
    }
  });

  $('#signup-form').submit(function(ev) {
    var form = $(this);
    setTimeout( function() {
      if( form.valid() ) {
        $('#working-modal').modal('show');
      }
    }, 1000);
  });

  // Validation for the login form
  $('#login-form').validate();

  // Set up chose for industries
  $('#industries').chosen({add_new_options: true, required: true, default_text: ''});

  // Adjust the chosen's width, based on the size of the textarea above it
  $('#industries_chzn').css( 'width', $('textarea:first').outerWidth() - 4);
  $(window).resize( function(ev) {
    $('#industries_chzn').css( 'width', $('textarea:first').outerWidth() - 4);
  });

  // Set up sliders
  $('.value-slider').each( function(){
      var id = $(this).attr('id');
      $(this).slider({
        min: 0,
        max: 100,
        step: 1,
        slide: function(event, ui) {
          $('input[name="'+id+'"]').val(ui.value);
          active_element = undefined;
        },
        change: function(event, ui) {
          if( ui.value < 50 ) {
            $(event.target).closest('.slider-questions').children('.slider-label:first').css('color', '#39AEF1');
            $(event.target).closest('.slider-questions').children('.slider-label:last').css('color', '');
          } else if( ui.value > 50 ) {
            $(event.target).closest('.slider-questions').children('.slider-label').css('color', '');
            $(event.target).closest('.slider-questions').children('.slider-label:last').css('color', '#39AEF1');
          } else {
            // We're back in the middle, reset label colours.
            $(event.target).closest('.slider-questions').children('.slider-label').css('color', '');
          }
        },
        stop: function(event, ui) {
          saveBrief();
        }
      }).slider("value", $('input[name="'+id+'"]').val());
    });

  // Any input, select, textarea with the .save class
  // will update the project in the backend on change

  // Clicking any save and continue buttons should save the project
  $('#start-new-contest').on('click', '.save-and-continue', function(ev) {
    ev.preventDefault();
    var next_step = $(this).data('step');
    var next_url = $(this).attr('href');
    if
    (
      ( $('#step-one-form').length && $('#step-one-form').valid() )
      ||
      ( $('#step-two-form').length && $('#step-two-form').valid() )
    ) {
        saveBrief( next_url , next_step );
    } else {
    // Scroll to the first element with error
      $('html, body').animate({
        scrollTop: $('.notok:first').offset().top - 70
      }, 1000);
    }
  });

  // Clicking on the final pay and start project
  $('#start-new-contest').on('click', '#pay-and-start, #continue-to-paypal', function(ev) {
    ev.preventDefault();
    if
    (
      ( $('#payment-form-paypal:visible').length && $('#payment-form-paypal').valid()  )
      ||
      ( $('#payment-form-cc:visible').length && $('#payment-form-cc').valid() )
    ) {
      if( $(this).attr('id') == 'continue-to-paypal' ) {
        saveAddress(null, true);
      } else {
        saveAddress( $('#payment-form-cc'), false );
      }
    } else {
      // Scroll to the first element with error
      $('html, body').animate({
        scrollTop: $('.notok:first').offset().top - 70
      }, 1000);
    }
  });

  // File Drag and Drop with regular upload fallback
  if( !( $.browser.msie || $.browser.sfari ) ) {
    $('#upload-file-box').filedrop({
      fallback_id : 'upload_button',
      url: '/designtourney/projects/uploadFile',
      paramname : 'file',
      refresh: 100,
      data: {
        project_id : $('input[name="project_id"][type="hidden"]').val()
      },
      drop : function() {
        $('#progress-modal').modal('show');
      },
      uploadStarted: function(index, file, len) {
        $('.status', '#progress-modal').data('orig-text',$('.status', '#progress-modal').text()).text('Uploading '+file.name);
      },
      progressUpdated: function(index, file, progress) {
        $('.bar', '#progress-modal').css('width', progress+'%');
      },
      uploadFinished: function(index, file, response, time) {
        setTimeout(
          function() {
            $('#progress-modal').modal('hide');
            $('.bar', '#progress-modal').css('width', '0');
            $('.status', '#progress-modal').text( $('.status', '#progress-modal').data('orig-text'));
          }, 1000);
        if( response.success === true ) {
          $('#file-list').append('<p><a href="'+response.file.link+'" target="_blank">'+response.file.name+'</a> [ <a href="/files/delete/'+response.file.id+'/" class="delete-file">delete</a> ]');
        }
      },
      maxfiles: 10,
      maxfilesize: 50
    });
  // If we're using IE < 9
  } else {
    $('#upload_button').show();
    $('#file-open-link').hide();
    $('#upload_button').live('click', function(ev){
      var file_field = $(this);
      setTimeout(function() {
        if( file_field.val() !== '' ) {
          $('#working-modal').modal('show');
          $('#step-two-form').ajaxSubmit({
            dataType: 'json',
            success: function(data) {
              if( data.success === true ){
                $('#file-list').append('<p><a href="'+data.file.link+'" target="_blank">'+data.file.name+'</a> [ <a href="/files/delete/'+data.file.id+'/" class="delete-file">delete</a> ]');
                $('#working-modal').modal('hide');
              }
              else
              {
                $('#working-modal').modal('hide');
              }
            },
            error: function(err) {
              $('#working-modal').modal('hide');

            }
          });
        }
      }, 0 );
    });
  }

  // Manually select from a folder
  $('#upload-file-box').on('click', '#file-open-link', function(ev) {
    ev.preventDefault();
    $('#upload_button').click();
  });

  // Delete files
  $('#file-list').on('click', '.delete-file', function(ev) {
    ev.preventDefault();
    var file_container = $(this).parent();
    var url = $(this).attr('href');
    $.getJSON( url, function(data) {
      if( data.success === true ) {
        file_container.remove();
      }
    });
  });

  // When fields change, save the results
  $('#step-two-form').on('change', '.save-field', function(ev) {
    saveBrief();
  });

  // Clicking the close button on optional fields
  $('#step-two-form').on('click', '.close-button', function(ev) {
    ev.preventDefault();
    var target = $(this).data('target');
    if( $.browser.msie && jQuery.browser.version < 9) {
      $(target).change();
    }
    $(target).click();
  });

  // Toggle file upload
  $('#more-project-details').on('change', '#upload-files', function(ev) {
    $('#upload-file-box').toggle();
    $('#upload-file-box').prev().toggle();

    // scroll to this section
    if( $('#upload-file-box:visible').length ) {
      $('html, body').animate({
        scrollTop: $('#upload-file-box').prev().offset().top - 50
      }, 1000);
    }
  });

  // Toggle example links
  $('#more-project-details').on('change', '#example-links', function(ev) {
    $('#example-links-box').toggle();

    // scroll to this section
    if( $('#example-links-box:visible').length ) {
      $('html, body').animate({
        scrollTop: $('#example-links-box').offset().top - 50
      }, 1000);

      //Focus on the box
      setTimeout(
        function() {
          $('#example-links-box:visible textarea').focus();
        }, 0
      );
    }
  });

  // Toggle additional comments
  $('#more-project-details').on('change', '#additional-comments', function(ev) {
    $('#additional-comments-box').toggle();

    // scroll to this section
    if( $('#additional-comments-box:visible').length ) {
      $('html, body').animate({
        scrollTop: $('#additional-comments-box').offset().top - 50
      }, 1000);

      // Focus on the box
      setTimeout(
        function() {
          $('#additional-comments-box:visible textarea').focus();
        }, 0
      );
    }
  });

  // Toggle tagline
  $('#more-project-details').on('change', '#tagline', function(ev) {
    $('#tagline-box').toggle();

    // scroll to this section
    if( $('#tagline-box:visible').length ) {
      $('html, body').animate({
        scrollTop: $('#tagline-box').offset().top - 50
      }, 1000);

      // Focus on the box
      setTimeout(
        function() {
          $('#tagline-box:visible textarea').focus();
        }, 0
      );
    }
  });

  // Toggle customer experience
  $('#more-project-details').on('change', '#customer-experience', function(ev) {
    $('#customer-experience-box').toggle();

    // scroll to this section
    if( $('#customer-experience-box:visible').length ) {
      $('html, body').animate({
        scrollTop: $('#customer-experience-box').offset().top - 50
      }, 1000);

      // Focus on the box
      setTimeout(
        function() {
          $('#customer-experience-box:visible textarea').focus();
        }, 0
      );
    }
  });

  // Toggle must haves
  $('#more-project-details').on('change', '#must-haves', function(ev) {
    $('#must-haves-box').toggle();

    // scroll to this section
    if( $('#must-haves-box:visible').length ) {
      $('html, body').animate({
        scrollTop: $('#must-haves-box').offset().top - 70
      }, 1000);

      // Focus on the box
      setTimeout(
        function() {
          $('#must-haves-box:visible textarea').focus();
        }, 0
      );
    }
  });

  // Toggle logo styles
  $('#more-project-details').on('change', '#logo-styles', function(ev) {
    $('#logo-style-box').toggle();

    // scroll to this section
    if( $('#logo-style-box:visible').length ) {
      $('html, body').animate({
        scrollTop: $('#logo-style-box').offset().top - 70
      }, 1000);

      // Focus on the box
      setTimeout(
        function() {
          $('#additional-comments-box:visible textarea').focus();
        }, 0
      );
    }
    else {
      // Check all logo styles
      $('#logo-style-box input[name="style_id[]"]').attr('checked', true);
    }
  });

  // Package Selection
  $('#pricing-packages').on('click', '.select-package', function(ev) {
    ev.preventDefault();
    var package_type = $(this).data('package-type');
    var price = $(this).data('price');
    var budget_type_id = $(this).data('budget-type-id');
    $('input[name="budget_type_id"][type="hidden"]').val( budget_type_id );
    $('.package-type').text(package_type + ' ( ' + price + ' )').parent('h4').slideDown();
    $('#pricing-packages').slideUp();
    $('#payment-methods').slideDown();
    saveBrief();
  });

  // Editing the currently selected package
  $('#project-summary').on('click', '#edit-package', function(ev) {
    ev.preventDefault();
    $('#pricing-packages').slideDown();
    $('.package-type').parent('h4').slideUp();
  });

  // Editing the contest name
  $('#project-summary').on('click', '#edit-name', function(ev) {
    ev.preventDefault();
    $('#name').parent().show();
    $('#project-name').hide();
    $('#edit-name').hide();
  });

  // Saving the project name
  $('#project-summary').on('click', '#save-name', function(ev) {
    ev.preventDefault();
    if( $('#name').valid() ) {
      saveBrief();
      $('#project-name').text( $('#name').val() ).show();
      $('#name').parent().hide();
      $('#edit-name').show();
    }
  });

  // On blur, save the name
  $('#project-summary #name').on('blur', function(ev) {
    $('#save-name').click();
  });

  // Editing privacy
  $('#project-summary').on('click', '.edit-privacy-link', function(ev) {
    ev.preventDefault();
    var url = '/designtourney/projects/togglePrivacy/';
    var privacy_link = $(this);
    $.getJSON(
      url,
      { project_id : $('input[name="project_id"][type="hidden"]').val() },
      function(data) {
        if( data.success === true ) {
          $('#privacy-text').text( data.msg );
          var current_text = privacy_link.text();
          privacy_link.text(privacy_link.data('alternate-text')).data('alternate-text', current_text);
          if( privacy_link.hasClass('make-private') ) {
            privacy_link.removeClass('make-private');
            privacy_link.popover('destroy');
          }
          else {
            privacy_link.addClass('make-private');
            privacy_link.popover({trigger: 'hover'});
          }

          saveBrief();
        }
      }
    );
  });

  // Selecting a payment method
  $('#payment-methods').on('click', '.select-pm', function(ev) {
    ev.preventDefault();
    $('#payment-methods .selection-box.highlight').removeClass('highlight');
    $(this).children('.selection-box:first').addClass('highlight').css('opacity', 1);

    $('#payment-methods .selection-box:not(.highlight)').css('opacity', 0.5);
    if( $(this).attr('id') == 'pay-with-paypal' ) {
      $('#payment-form-cc').hide();
      $('#payment-form-paypal').show();
      $('input, select, textarea', '#payment-form-cc').each( function(index, element) {
        notsuck( element );
      });
      $('#price-information').show();
      $('html, body').animate({
        scrollTop: $('#payment-box-paypal').offset().top - 10
      }, 1000, function() { $(window).resize();});
    }
    else {
      $('#payment-form-cc').show();
      $('#payment-form-paypal').hide();
      $('input, select, textarea', '#payment-form-paypal').each( function(index, element) {
          notsuck( element );
        });
      $('#price-information').show();
      // If they already have a pm on file, then first
      // show the selection of adding a new pm or
      // using an existing one
      if( $('#existing-pm').length ) {

        $('#existing-pm').show();
        $('#payment-form-cc').on('click', 'input[name="payment_method_id"]', function(ev) {
          if( $(this).attr('id') == 'new-pm' ) {
            $('#new-card').show();
            $('#pay-and-start').css('margin-top', '');
          }
          else {
            $('#new-card').hide();
            $('#pay-and-start').css('margin-top', 200);
            $('input, select, textarea', '#payment-form-cc').each( function(index, element) {
              notsuck( element );
            });
          }
        });

        // Trigger the click event to fix the css on the pay button
        $('#payment-form-cc input[name="payment_method_id"]:checked').click();
      }
      else {
        $('#payment-form-paypal').hide();
        $('#payment-form-cc').show();
      }
      $('html, body').animate({
        scrollTop: $('#payment-box-cc').offset().top - 10
      }, 1000, function() { $(window).resize();});
    }

    // To get the labels showing
  });

  // Getting provinces when country changes
  $('#payment-box-cc, #payment-box-paypal').on('change', 'select[name="countryCode"]', function(ev) {
    var url = '/ajax/provinces/'+$(this).val()+'/';

    // Make both paypal and credit card countries have the same value
    $('select[name="countryCode"]').val( $(this).val() );

    // Check to see if there are provinces
    // and put them in the dropdowns, if there are
    if( $(this).val() !== '' ) {
      $.getJSON (
        url,
        function(data) {

          var select = $('select[name="provinceCode-select"]');
          // Remove all older options
          select.html('<option value="">Province/State</option>');

          if( data.length ) {
            for( var i = 0; i < data.length; i++ ) {
              select.append( $('<option value="'+data[i].code+'">'+data[i].name+'</option>') );
            }
            select.show();
            $('input[name="provinceCode-input"]').hide();
          }
          else {
            select.hide();
            $('input[name="provinceCode-input"]').show();

            // Required for beanstream for non US or CA cards
            $('input[name="provinceCode"][type="hidden"]').val( '--' );
            saveBrief();
          }

          // Auto fill the province and the city
          $('#provinceCode-select-cc').autoFill( { type: 'province', callChange : true } );
          $('#provinceCode-input-cc').autoFill( { type: 'province', callChange : true } );
          $('#city').autoFill( { type: 'city', callChange : true } );
        }
      );
    }
  });

  // If the province dropdown changes, stick the value in a hidden input
  $('#payment-box-cc, #payment-box-paypal').on('change', 'select[name="provinceCode-select"]', function(ev) {

    // Make both paypal and credit card coutnries the same
    $('select[name="provinceCode-select"]').val( $(this).val() );
    if( $(this).val() !== '' ) {
      $('input[name="provinceCode"][type="hidden"]').val( $(this).val() );
    }
    saveBrief();
  });

  // Adding a promo code
  $('#price-information').on('click', '#promo-link', function(ev) {
    ev.preventDefault();
    $(this).hide();
    $('#promo-box').show();
    setTimeout( function() {
      $('#promo_code').focus();
    }, 0);
  });

  // Show tooltip to not include country code
  $('input[name="phone"]').qtip({
    show: {
      event: 'focusin'
    },
    hide: {
      event: 'focusout'
    },
    style: {
      classes : 'ui-tooltip-dark ui-tooltip-tipsy'
    },
    position: {
      my: 'top center',
      at: 'bottom center'
    }
  });

  // If any of the phone number fields are
  // filled in, make both of them the same
  $('#payment-box-cc, #payment-box-paypal').on('change', 'input[name="phone"]', function(ev) {
    $('input[name="phone"]').val( $(this).val() );
  });

  // Validation for promo codes
  $('#promo-code-form').validate({
    rules:
    {
      promo_code:
      {
        remote: '/designtourney/validate/promoCode/'
      }
    },
    messages:
    {
      promo_code:
      {
        remote: 'Sorry, invalid promo code'
      }
    }
  });
  // Save project and promo on blur
  $('#price-information').on('blur', '#promo_code', function(ev) {
    if( $(this).valid() ) {
      saveBrief();
      setTimeout(function() {
        $('#promo-box').hide();
        $('#promo-link').show();
      },0);
    }
  });

  $('#price-information').on('click', '#save-promo', function(ev) {
    ev.preventDefault();
    $('#promo_code').blur();
  });

  // Auto fill the country and province
  // using the ip address
  if( $('#countryCode-cc').length ) {
    $('#countryCode-cc').autoFill({callChange: true});
  }
});

// Collect project data from the form
function projectData()
{
  var obj = this;
  var checked_styles = new Array();
  obj.project_type_id = $('input[name="project_type_id"]').val();

  // Tell th backend which page we're on
  if( $('#step-one-form').length ) {
    this.step = 1;
  }
  else if( $('#step-two-form').length ) {
    this.step = 2;
  }
  else if( $('#step-three-form').length ) {
    this.step = 3;
  }


  if( $('input[name="project_id"][type="hidden"]').length ) {
    obj.project_id = $('input[name="project_id"][type="hidden"]').val();
  }
  if( $('#organization_name').length ) {
    obj.organization_name = $('#organization_name').val();
  }
  if( $('#name').length ) {
    obj.name = $('#name').val();
  }
  if( $('#private').is(':checked') ) {
    obj.is_private = true;
  }
  if( $('#industries').length ) {
    obj.industries = $('#industries').val();
  }
  if( $('input[name="budget_type_id"][type="hidden"]').length ) {
    obj.budget_type_id = $('input[name="budget_type_id"][type="hidden"]').val();
  }

  if( $('input[name="provinceCode"][type="hidden"]').length ) {
    obj.provinceCode = $('input[name="provinceCode"][type="hidden"]').val();
  }
  $('input[name="style_id[]"]:checked').each( function(index, element) {
    checked_styles.push($(element).val());
  });

  if( checked_styles.length )
    this.style_id = checked_styles;

  if( $('#promo_code').length ) {
    obj.promo_code = $('#promo_code').val();
  }

  $('input[name^="question_"], textarea[name^="question_"]').each( function(index, element) {
    var name = $(element).attr('name');

    // only add the data for this question, if it's checked, or required
    if( $(element).hasClass('required') || $('input[type="checkbox"][data-for="'+name+'"]:checked').length ) {
      if( $(element).is('[type="radio"]') )
        obj[name] = $(element+':checked').val();
      else
        obj[name] = $(element).val();
    }
  });

  // Set up help tips for question marks
  $('.icon-question-sign').popover({placement: 'right', trigger: 'hover', html: true, animation: true, delay: 100});
}

// Grab user address data
function addressData() {
  var obj = this;

  obj.street = $('input[name="address1"]').val() + ' ' +$('input[name="address2"]').val();
  obj.city = $('input[name="city"]').val();

  if( $('select[name="provinceCode-select"]:visible').length )
    obj.state = $('select[name="provinceCode-select"]').val();
  else
    obj.state = $('input[name="provinceCode-input"]').val();

  obj.zip_code = $('input[name="postalCode"]').val();
  obj.country_code = $('select[name="countryCode"]:visible').val();
  obj.phone_number = $('input[name="phone"]').val();
}

// Save project data
function saveBrief( next_url, next_step ) {
  var url = '/designtourney/projects/saveNewBrief/';
  var project_data = new projectData();
  if( typeof next_url != 'undefined' && typeof next_step != 'undefined' ) {
    $('#working-modal').modal('show');
  }
  $.ajax({
    type: 'POST',
    url: url,
    data: project_data,
    success: function(data) {
      if( typeof next_url != 'undefined' && typeof next_step != 'undefined' ) {
        if( data.success === true ) {
          next_url += data.project_id+'/?step='+next_step;
         window.location.href = next_url;
        }
      }
      else
        updateDisplay( data );
    },
    error: function(data) {
      $('#working-modal').modal('hide');
    },
    dataType: 'json'
  });
}

// Save user's address
function saveAddress(payment_form, paypal) {
  var address_data = new addressData();
  var url = '/users/saveAddress/';
  $('#working-modal').modal('show');
  $.ajax({
    type: 'POST',
    url: url,
    data: address_data,
    success: function(data) {
      if( data.success === true ) {
        // If we're off to paypal, then
        // get the paypal form first and then
        // submit it
        if( paypal ) {
          goToPaypal();
        } else {
          payment_form.submit();
        }
      }
    },
    dataType: 'json',
    error: function() {
      $('#working-modal').modal('hide');
    }
  });
}

// This function gets the paypal form via ajax
// and then submits it
function goToPaypal() {
  var url = '/ajax/paypalForm/?id='+$('input[type="hidden"][name="project_id"]').val();
  $.ajax({
    type: 'GET',
    url: url,
    success: function(data) {
      if( data.response === true ) {
        $('html, body').append(data.paypal_form);
        $('#paypal-form').hide().submit();
      }
    },
    dataType: 'json',
    error: function() {
      $('#working-modal').modal('hide');
    }
  });
}
// Update the display after each save
function updateDisplay( data ) {
  if( $('#total-amount').length && typeof data.total != 'undefined') {
    $('#total-amount').text( data.total );
  }
  if( $('#package-amount').length && typeof data.subtotal != 'undefined') {
    $('#package-amount').text( data.package_type + ' package: ' + data.subtotal );
  }
  if( $('#discount-amount').length && typeof data.discount != 'undefined') {
    $('#discount-amount').text( 'Discount: ' + data.discount );
  }
  else {
    $('#discount-amount').text('');
  }
  if( $('#tax-amount').length && typeof data.tax != 'undefined') {
    $('#tax-amount').text( 'Tax: ' + data.tax );
  }
  else {
    $('#tax-amount').text('');
  }
  if( $('#privacy-amount').length && typeof data.privacy != 'undefined') {
    $('#privacy-amount').text( 'Privacy option: ' + data.privacy );
  }
  else {
    $('#privacy-amount').text('');
  }
  if( $('#account-balance-amount').length && typeof data.balance_credit != 'undefined') {
    $('#account-balance-amount').text( 'Current balance: ' + data.balance_credit );
  }
  else {
    $('#account-balance-amount').text('');
  }
}
