var project_type_id;
var validator;
var active_element;

function ordinal(n) {
  var rem = n % 10, str = "";
  if (rem === 1 && n !== 11) {
    str = n + "st";
  } else if (rem === 2 && n !== 12) {
    str = n + "nd";
  } else if (rem === 3 && n !== 13) {
    str = n + "rd";
  } else {
    str = n + "th";
  }
  return str;
}

function setRequired() {
  $('input.required, select.required, textarea.required, input.needed, select.needed, textarea.needed').each(function() {
    $(this).prev('label').append('<span style="color: red;"> *</span>');
    // TODO fix this to be a css rule later, once the style is finalised by michelle/dunc
  });
}

function unsetRequired() {
  $('input.required, select.required, textarea.required, input.needed, select.needed, textarea.needed').each(function() {
    $('span', $(this).prev('label')).remove();
    // TODO fix this to be a css rule later, once the style is finalised by michelle/dunc
  });
}

function fillCountryCode(oSel)
{
  var url = $('#base_url').val() + 'ajax/countryCode/' + oSel;
  $.getJSON(url, function(country){
	$('#country_code').val(country.country_code);
  });
}

function registerUser( new_location ) {
  if( $.trim( $('input[name="email_address"]').val() ) != '' ) {
    var reg_url = $('#base_url').val()+'ajax/autoRegister/';
    var type = 'email';
    var registration_form = $('<form id="registration-form" method="post" action="'+reg_url+type+'"></form>');
    var email_address = $('input[name="email_address"]').clone(true);
    email_address.attr('name', 'email_address');

    registration_form.append(email_address);
    var company = $('input[name="organization_name"]','#brief-form').clone(true);
    registration_form.append(company);
    $('body').append($(registration_form).hide());
    registration_form.ajaxSubmit({
      dataType: 'json',
      success: function(data) {
        $.modal.close();
        registration_form.remove();
        if( data.response === true ) {
          window.location.href = new_location;
        }
        else {
          validator.showErrors({'email_address' : data.message});
        }
      },
      error: function(err) {
        $.modal.close();
      }
    });
  }
  else {
    window.location.href = new_location;
  }
}

function saveBrief( onsuccess ) {
  var collection = $('input.required, textarea.required', '#brief-form');
  var save_brief = false;
  for( var i = 0; i < collection.length; i++ ) {
    if( $.trim( $(collection[i]).val() ) !== '' ) {
      $('#brief-form').append('<input type="hidden" name="save-brief" value="1" />');
      save_brief = true;
      break;
    }
  }

  if( save_brief === false && $('input[name="save-brief"]').length > 1 )
    $('input[name="save-brief"]').remove();

  $('#brief-form').ajaxSubmit({
    dataType: 'json',
    success: function(data) {
      updateViews( data );
      if( onsuccess != null ) {
        eval( onsuccess );
      }
    }
  });
}

function updateViews( data ) {
  if( data.file ) {
    $('input[type="file"]:first').before( '<a class="file" href="'+data.file.link+'" name="'+data.file.id+'" target="_blank">'+data.file.name+'</a><a class="file-remover" href="#" name="'+data.file.id+'">(-) Remove file</a><hr />' );
  }
  $('input[type="file"]').each( function()
  {
    $(this).wrap('<div id="file_input_container"></div>');
    $('#file_input_container').html( $('#file_input_container').html());
  });
  if( data.project)
  {
    $('.subtotal-amount').text( data.project.subtotal );
    $('#paypal-form input[name="amount"]').val( data.project.total );
    $('.total-amount').text( data.project.total );
    $('.tax-amount').text( data.project.tax );
    $('.promo-amount').text( data.project.adjustment );
    $('.contest-name').html( data.project.name );
    $('.contest-summary').text( data.project.public_description );
  }
  else {
    $('input[name="organization_name"]').valid();
    // setTimeout(0) is needed to delay it just enough for the $() selector to not return null
    setTimeout(function()
    {
      var top = $(':input.notok:first').offset().top;
      $('html,body').animate({scrollTop:top-20}, 'fast');
    }, 0);

  }
  if( data.user ) {
    $('.balance-amount').text( data.user.balance_credit );
  }

}

function setup()
{
  jQuery.fn.sliderLabels = function() {
    var min = $(this).slider('option', 'min');
    var max = $(this).slider('option', 'max');
    var label_container = $(this).slider('option', 'label_container');

    var width = $(this).width();

    var label_step = $(this).slider('option', 'label_step');

    var num_labels = ( max - min ) / label_step;
    var i, html = '', num = min;

    var margin = ( 100 / num_labels / 2 / 100 ) * width;
    for ( i = 0; i < num_labels; i++ ) {
      html += '<div style="margin-left: -' + margin + 'px; text-align: center; float: left; width: ' +  100 / num_labels + '%">' + num + '</div>';
      margin = 0;
      num += label_step;
    }
    label_container.html(html);
    label_container.append('<div class="right">'+max+'</div>');
  };

  if( $('a.help').length >=1 )
  {
    $('a.help').qtip( { position: { my: 'bottom center', at: 'top center' } } );
    $('a.help').live('click',function(ev)
    {
      ev.preventDefault();
    });
  }

  validator = $('#brief-form').validate({
    rules: {
     number: {
        minlength: 4,
        maxlength: 15
      },
      country_code: {
        maxlength: 6
      },
      area_code: {
        maxlength: 6
      }
   } ,
    messages: {
      country_code: {
        required: 'Please enter a country code',
        maxlength: 'Please enter a valid country code'
      },
      area_code: {
        required: 'Please enter an area code',
        maxlength: 'Please enter a valid area code'
      },
      number: {
        required: 'Please enter a local number',
        minlength: 'This is not a valid phone number',
        maxlength: 'This phone number is too long'
      }
    },
    errorPlacement: function(error, element) {
      // custom error placement only for phone number fields
      switch (element.attr('name'))
      {
        case 'country_code' :
        case 'area_code' :
        case 'number' :
          feedbackPlacement(error, $('input[name=number]'));
        break;
        default :
          feedbackPlacement(error, element);
      }
    },
    invalidHandler: function(form)
    {
      // setTimeout(0) is needed to delay it just enough for the $() selector to not return null
      setTimeout(function()
      {
        var top = $(':input.notok:first').offset().top;
        $('html,body').animate({scrollTop:top-20}, 'fast');
      }, 0);
    }
  });

  if( $('input[name="step"]').val() == 2 ) {

    $('.value-slider').each( function(){
      var id = $(this).attr('id');
      $(this).slider({
        min: 0,
        max: 100,
        step: 1,
        value: $('input[name="'+id+'"]').val(),
        slide: function(event, ui) {
          $('input[name="'+id+'"]').val(ui.value);
          active_element = undefined;
        },
        stop: function(event, ui) {
          saveBrief();
        }
      });
    });
    if( $('#no-pref:checked').length )
      $('#no-pref').click();
    $('textarea', '#optional-questions').each( function(index, element) {
      if( $(element).val() !== '' ) {
        $('#optional-questions').show();
      }
    });
    if( $('input[name="email_address"]').length ) {
      $('input[name="email_address"]').rules('add', {
        email: true,
        remote: $('#base_url').val()+'validate/unique/email_address'
      });
    }
  }

  else if( $('input[name="step"]').val() == 4 ) {
    $('#tab4').closest('li').removeClass('hidden');
    if( $('select[name="countryCode"]').length ) {
      $('select[name="countryCode"]').change();
    }
    var i, collection = $('input, select, radio', '.payment-details');
    if( collection.length > 0 ) {
      for( i = 0; i < collection.length; i++ ) {
        if( $(collection[i]).attr('name') != 'address2' ) {
          $(collection[i]).rules('add', {
            required : function(element) {
              return $(element).is(':visible');
            }
          });
        }
      }
      if( $('input[type="text"][name="email_address"]').length > 0) {
        $('input[type="text"][name="email_address"]').rules('add', {
          required : true,
          email: true,
          remote: $('#base_url').val()+'validate/unique/email_address',
          messages : {
            remote: 'This email address is in use. If you own this address, please <a href="'+$('#base_url').val()+'users/login/"><strong>log in</strong></a> to continue'
          }
        });
      }
      if( $('#payment_method_id1').length > 0 ) {
        $('#payment_method_id1').attr('checked','checked');
        $('#new-card').hide();
      }
    }
  }
  else if( $('input[name="step"]').val() == 3 ) {

    setTimeout( function() {
      $('#length').slider({
        min: 3,
        max: 11,
        step: 1,
        label_step: 2,
        label_container: $('#length-labels'),
        value: $('input[name="length"]').val(),
        slide: function(event, ui) {
          $('input[name="length"]').val(ui.value);

          $('#contest-timeline-length-days').html(ui.value);

          var price = $('#pro').attr('checked') ? 'Included' : '$19';
          $('#contest-timeline-length-value').html((ui.value == 7) ? 'Included' : price);
        },
        stop: function(event, ui) {
          saveBrief();
        }
      }).sliderLabels();
    }, 0 );

    if( $('#nda:checked').length === 1 ) {
      $('#see').attr('checked', true).attr('disabled', true);
    }

    $('#prize_1').rules('add', {
      required: true,
      min: $('input[name="budget_type_id"]:checked').next('input[name="prize_amount"]').val()
    });
    if( $('input[name="budget_type_id"]:checked').length === 0 ) {
      $('#standard').attr('checked','checked').change();
    }

    //Add the warnings too all prize text boxes
    setupPrizes();
  }
}

/* Setup Prize warnings on any additional prizes on the page */
function setupPrizes()
{
  
  var prize_count = $('input[type="text"]','.prizes').length + 1;  
    
  //Loop through all the prize boxes except the first one.
  for(var i=1; i<prize_count;i++)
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
  var prize_amount = parseFloat($('input[name="budget_type_id"]:checked').next('input[name="prize_amount"]').val());
  $(elemName).keyup(function(ev)
  {
    var my_val = parseFloat($(this).val());

    if(my_val < prize_amount && my_val > 0 && my_val != '' )
    {
      if(typeof $(this).data('qtip') == 'undefined')
      {
        var amount = moneyFormat(prize_amount);
        feedbackPlacement($('<span for="prize_' + i + '" ><p><strong>Reminder:</strong> Only prizes of ' + amount + ' and above will confer ownership of secondary designs.</p></span>'),$(this), 'ui-tooltip-cream');
      }
    }
    else
    {
      $(this).qtip('destroy');
    }
  });
}

function changeBudgetType(type)
{
  var element = $('#' + type);
  element.attr('checked', true).change();

  $('a[class^="continue-"]').removeClass('current');
  $('.continue-' + type).addClass('current');

  $('#contest-budget-type-label').html(type);

  // also uncheck relevant options
  $('#nda, #see, #ps').attr('checked', false).change();

  // reset length back to 7
  var length = 7;
  $('#length').slider('value', length);
  $('input[name="length"]').val(length);
  $('#contest-timeline-length-days').html(length);
  $('#contest-timeline-length-value').html((length == 7) ? 'Included' : '$19');

  // reset prize amounts
  //var min_prize = $('input[name=budget_type_id]:checked').next('input[name=prize_amount]').val();
  //$('#prize_1').val(min_prize);
  $('label[for^=prize_]').not('label[for=prize_1]').remove();
}

$(function()
{
  $('form').find('input, select, textarea').blur(function() {
    $(this).prev('label').removeClass('focused');
    // force 'eager' validation by calling validate element programmatically when:
    validator.element(this);
  });

  $('form').find('input, select, textarea').focus(function() {
    $(this).prev('label').addClass('focused');
  });

  // optionally, LE AUTOMAGICALLY AUTORESIZING TEXTAREA for everyone except IE
  if( !$.browser.msie )
    $('textarea').autoResize();

  $('input, textarea, select').live('focus', function(ev) {
    active_element = $(this);
  });

  $('#tab1').click(function(ev) {
    if( $(this).parent().hasClass('future') ) {
      ev.preventDefault();
      ev.stopImmediatePropagation();
    }
    else {
      $('input[name="step"]').val(1);
      setup();
    }
  });

  $('#tab2').click(function(ev) {
    if( $(this).parent().hasClass('future') ) {
      ev.preventDefault();
      ev.stopImmediatePropagation();
    }
    else {
      $('input[name="step"]').val(2);
      setup();
    }
  });
  $('#tab3').click(function(ev) {
    if( $(this).parent().hasClass('future') ) {
      ev.preventDefault();
      ev.stopImmediatePropagation();
    }
    else {
      $('input[name="step"]').val(3);
      setup();
    }
  });
  $('#tab4').click(function(ev) {
    if( $(this).parent().hasClass('future') ) {
      ev.preventDefault();
      ev.stopImmediatePropagation();
    }
    else {
      $('input[name="step"]').val(4);
      setup();
    }
  });


  $('input#pref').live('click', function(ev) {
    $('#all-styles').removeClass('hidden');
  });

  $('input#no-pref').live ('click', function(ev) {
    $('input[name="style_id[]"]').attr('checked', true);
    $('#all-styles').addClass('hidden');
  });

  $('a#show-more').live('click', function(ev) {
    ev.preventDefault();
    $('#optional-questions').toggle();
  });

 $('a.save').live('click', function(ev){
    ev.preventDefault();
    var content = $('#save-content').html();
    $.fallr('show', { content: content } );
    saveBrief();
  });

 $('input[name="file_1"], input[name="promo_code"], input[name="name"], textarea[name="public_description"]').live('change', function(ev) {
    $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
    saveBrief( "$.modal.close();" );

 });

  $(".file-remover").live("click", function(ev) {
    ev.preventDefault();
    var link = $(this), url = $("#base_url").val() + "ajax/removeFile/" + $(this).attr("name") + "/";
    $.getJSON(url, function(data) {
      if (data.response === true) {
        link.next("br").remove();
        $('a[name="' + link.attr("name") + '"]', ".files").remove();
      }
      else {
        alert( 'unable to remove file' );
      }
    });
  });

  $('#edit-contest-name').live('click', function(ev){
    ev.preventDefault();
    $(this).nextAll('input[type="text"]').show();
  });

  $('#edit-contest-summary').live('click', function(ev){
    ev.preventDefault();
    $(this).nextAll('textarea').show();
  });

  $('#nda').live('click', function(ev){
    $('#see').attr("checked", $(this).attr("checked"));
    $('#see').attr("disabled", $(this).attr("checked"));
  });

  $('input[name="name"]').live('blur', function(ev) {
    $(this).valid();
  });

  $('#contest-details a.confirm').live('click', function(ev) {
    ev.preventDefault();
    if( $('#brief-form').valid() ) {
      $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
      saveBrief( "window.location.href = $('#tab4').attr('href')" );
    }
  });

  $('#start-contest a.confirm').live('click', function(ev){
    ev.preventDefault();
    if( $('#brief-form').valid() ) {
      $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
      var payment_form, registration_form, collection, i, new_element, email_address, type, company, payment_method_id;
      var project_id = $('input[name="project_id"]').val();
      var pay_url = $('#base_url').val()+'designtourney/projects/pay/'+project_id+'/credit%20card/';
      var reg_url = $('#base_url').val()+'ajax/autoRegister/';
      var state;

      if( $('#pay-with-paypal:checked').length > 0 )
        type = 'paypal';
      else
        type = 'credit-card';

      // If the state is populated for either beanstream or paypal
      // make sure the other state also gets the value
      if( type == 'credit-card' ) {
        state = $('input[name="state"]', '#new-card');
        if( state.length > 0 )
          $('input[name="state"]', '#paypal-section').val( state.val() );
      } else {
        state = $('input[name="state"]', '#paypal-section');
        if( state.length > 0 )
          $('input[name="state"]', '#new-card').val( state.val() );
      }
      registration_form = $('<form id="registration-form" method="post" action="'+reg_url+type+'"></form>')
      payment_form = $('<form id="payment-form" method="post" action="'+pay_url+'"></form>');

      if( $('input[name="payment_method_id"]:checked').val() == '' ) {
        collection = $('input, select','div.payment-details');
        for( i = 0; i < collection.length; i++ ) {
          new_element = $(collection[i]).clone(true, true);
          payment_form.append(new_element);
          new_element = $(collection[i]).clone(true, true);
          registration_form.append(new_element);
        }
        // Make sure the phone number for passing to payment is all digits only
        $('input[name="phone"]', payment_form).val( $('input[name="phone"]', payment_form ).val().replace('-','') );
        $('select[name="countryCode"]', payment_form).val ( $('select[name="countryCode"]', 'div.payment-details').val() );
        $('select[name="provinceCode"]', payment_form).val ( $('select[name="provinceCode"]', 'div.payment-details').val() );
        $('select[name="expMonth"]', payment_form).val ( $('select[name="expMonth"]', 'div.payment-details').val() );
        $('select[name="expYear"]', payment_form).val ( $('select[name="expYear"]', 'div.payment-details').val() );

        $('select[name="countryCode"]', registration_form ).val ( $('select[name="countryCode"]', 'div.payment-details').val() );
        $('select[name="provinceCode"]', registration_form ).val ( $('select[name="provinceCode"]', 'div.payment-details').val() );

        email_address = $('input[name="email_address"]').clone(true);
        email_address.attr('name', 'email');
        payment_form.append(email_address);

        email_address = $('input[name="email_address"]').clone(true);
        registration_form.append(email_address);
        company = $('input[name="organization_name"]','#brief-form').clone(true);
        registration_form.append(company);
      }
      else {
        payment_method_id = $('input[name="payment_method_id"]:checked').val();
        new_element = $('<input type="hidden" name="payment_method_id" value="'+payment_method_id+'" />');
        payment_form.append( new_element );
      }
      $('body').append($(registration_form).hide());
      if( type == 'credit-card' ) {
        registration_form.ajaxSubmit({
          dataType: 'json',
          success: function(data) {
            registration_form.remove();
            if( data.response === true ) {
              $('body').append($(payment_form).hide());
              payment_form.submit();
            }
            else {
              $.modal.close();
              validator.showErrors({'email_address' : 'Invalid email address. Make sure the spelling is correct!'});
            }
          }
        });
      }
      else
      {
        registration_form.ajaxSubmit({
          dataType: 'json',
          success: function(data) {
            registration_form.remove();
            if( data.response === true ) {
              $('#brief-form').ajaxSubmit({
                dataType: 'json',
                success: function(data) {
                  $.getJSON( $('#base_url').val()+'ajax/paypalForm/',{ id : $('input[name="project_id"]').val() }, function(data) {
                    if( data.response === true ) {
                      $('body').append( $(data.paypal_form).hide() );
                      $('#paypal-form').submit();
                    }
                  });
                }
              });
            }
            else {
              $.modal.close();
              validator.showErrors({'email_address' : 'Invalid email address. Make sure the spelling is correct!'});
            }
          }
        });
      }
    }
  });

  $('#add-prizes').live('click', function(ev){
    ev.preventDefault();
    var prize_count = $('input[type="text"]','.prizes').length + 1;
    $('label[for^=prize_]:last', '.prizes').after('<label for="prize_' + prize_count + '"> ' + ordinal( prize_count ) + ' Place Prize $<input type="text" name="prize['+prize_count+']" id="prize_'+prize_count+'" class="number"><br />');
     
    addMinPrizeWarning('#prize_' + prize_count);

  });

  $('a[class^="continue-"]').click(function() {
    var id = $(this).attr('class');
    var type = id.replace(/^continue-/, '').replace(/\s+.*$/, '');
    changeBudgetType(type);

    // wait for changeBudgetType to complete, then click the 'continue'
    // button
    $('#ajax-loader').modal({
      close: false,
      maxHeight: 70,
      maxWidth: 120
    });

    setTimeout(function() {
      $('#from-contest-details').click();
    }, 1000);

    return false;
  });

  $('a[id^=features-]').click(function() {
    var id = $(this).attr('id');
    var type = id.replace(/^features-/, '');
    changeBudgetType(type);

    $('.contest-additional-features').show();
    $('html,body').animate({scrollTop:$('.contest-additional-features:first').offset().top}, 'fast');

    return false;
  });

  $('input[name="budget_type_id"]').live('change', function(ev){
    var prize_amount = $(this).next('input[name="prize_amount"]').val();
    var budget_type = $(this).siblings('label').html();
    var project_type = $('input[name="project_type"]').val();
    var page_count = ''; //For web page contests only
    if (project_type == "Web Page")
      var page_count = $('input[name="page_count"]').val() + ' page '

    if( $(this).attr('id') == 'budget' ) {
      $('label[for="ptd"]:first').html('Email notification to our top designers ($19)');
      $('#ptd').removeAttr('checked');
    }
    else {
      $('label[for="ptd"]:first').html('Email notification to our top designers (Included)');
      $('#ptd').attr('checked', 'checked');
    }

    $('#prize_1').val(prize_amount);
    $('#prize-note').html('Ownership: For your ' + budget_type + ' ' + page_count + project_type + ' Design Contest, you will automatically obtain ownership of a second design if you offer a secondary prize equal to or greater than $' + prize_amount + '.');
    setup();
  });

  $('#create-brief a.confirm').live('click', function(ev){
    ev.preventDefault();
    if( $('#brief-form').valid() ) {
      //save the brief, and then execute the code inside
      $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
      saveBrief( "registerUser( $('#tab3').attr('href') )" );
    }
  });


  // Event handler for getting province / state details
  // if the country is canada or US
  $('select[name="countryCode"], select[name="paypal-country"]').change(function(ev) {
    $('select[name="countryCode"], select[name="paypal-country"]').val( $(this).val() );
    var i, url = $('#base_url').val()+'ajax/provinces/'+$(this).val()+'/';
    $('.province').html('');
    $.getJSON(url,function(data) {
      var options = '<option value="">Select One ...</option>';
      if ( data.length > 0 ) {
        for ( i = 0; i < data.length; i++ ) {
          options += '<option value="'+data[i].code+'">'+data[i].name+'</option>';
        }
        var label = '<label for="provinceCode">State / Province</label>';
        var select = $('<select name="provinceCode" class="required cc-info account-info"></select>');
        var select_paypal = $('<select name="paypal-province" class="required account-info"></select>');
        select.append(options);
        select_paypal.append(options);
        $('.province').append(label);
        $('.province').find('label').append('<span style="color: red;"> *</span>');
        $('.province', '#cc-section').append(select);
        $('.province', '#paypal-section').append(select_paypal);
        $('.province').show();
      } else {
        var label = '<label for="state">State / Province</label>';
        var input = $('<input type="text" name="state" class="account-info" />');
        // If the country is not CA or US, then we need to add a provinceCode
        // With the value of -- for beanstream
        var provinceCode = $('<input type="hidden" name="provinceCode" value="--" class="cc-info" />');
        $('.province').append(label);
        $('.province').append(input);
        $('.province').append(provinceCode);
      }
      $('.province').show();
    });
  });

  $('select[name="countryCode"], select[name="paypal-country"], select[name="provinceCode"], select[name="paypal-province"]').live('change', function(ev) {
    $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
    saveBrief( "$.modal.close();" );
    $('select[name="provinceCode"], select[name="paypal-province"]').val( $(this).val() );
  });
  $('#pay-with-paypal').live('click',function(ev)
  {
    $('#cc-section').hide().find('input, select').qtip('destroy');
    $('#paypal-section').show();
  });
  $('#pay-with-cc').live('click', function(ev) {
    $('#cc-section').show();
    $('#paypal-section').hide().find('input, select').qtip('destroy');
  });
  $('input[type="radio"][name="payment_method_id"]').live('change',function(ev)
  {
    unsetRequired();
    if( $(this).val() == '' ) {
      $('#new-card').show();
      setRequired();
    }
    else {
      $('#new-card').hide();
    }
  });
  $('a#publish-contest').live('click',function(ev)
  {
    ev.preventDefault();
    $('form#publish-form').submit();
  });
  $('a#submit-payment').live('change',function(ev)
  {
    ev.preventDefault();
    $('form#payment-form').submit();
  });

  $('#add-promo-code').live('click',function(ev)
  {
    ev.preventDefault();

    var ok_link = '<a href="#" id="ok-promo">ok</a> &nbsp;&nbsp;';
    var cancel_link = '<a href="#" id="cancel-promo">cancel</a>';
    var input_field = '<input type="text" name="promo_code" class="span-2" />';

    var promo_field = $('<span id="promo-field">'+input_field+ok_link+cancel_link+'</span>');

    $(this).after( promo_field );
    $(this).hide();
    $('input[name="promo_code"]').focus();

    $('input[name="promo_code"]').rules('add',{
      remote : $('#base_url').val()+'designtourney/validate/promoCode',
      messages : {
        remote: 'Invalid promo code'
      }
    });
  });

  $('#cancel-promo, #ok-promo').live('click', function(ev) {
    ev.preventDefault();
    $('#promo-field').remove();
    $('#add-promo-code').show();
  });

  $('a#apply-code').click(function(ev)
  {
    ev.preventDefault();
    $(this).closest('form').submit();
  });

  $('#contest-details input:not(.nosave), #create-brief input[type="text"]:not(.nosave), #create-brief textarea:not(.nosave), #create-brief input[type="checkbox"]:not(.nosave)').live('change', function(ev) {
    saveBrief();
  });

  // Building the phone number from the
  // country code, area code and number
  $('input[name="country_code"], input[name="area_code"], input[name="number"]').change(function(ev) {
    var number = $('input[name="country_code"]').val() + '-' + $('input[name="area_code"]').val() + '-' + $('input[name="number"]').val();
    $('input[name="phone"]').val( number );
  });

  setup();
  setRequired();

  // show feature options if any are not in the default state
  // - checkboxes should not be checked
  // - length == 7
  // - prize_1 is the minimum amount
  // - prize_2 does not exist
  if ($('.contest-additional-features').length)
  {
    var min_prize = $('input[name=budget_type_id]:checked').next('input[name=prize_amount]').val();
    if ($('#nda:checked').length ||
        $('#see:checked').length ||
        $('#ps:checked').length ||
        ($('input[name=length]').val() != 7) ||
        ($('#prize_1').val() != min_prize) ||
        $('#prize_2').length)
    {
      $('.contest-additional-features').show();
      $('html,body').animate({scrollTop:$('.contest-additional-features:first').offset().top}, 'fast');
    }

  }

  // initialize qtip
  $('span.tip[title]').qtip({
    style: {
      classes: 'ui-tooltip-rounded ui-tooltip-shadow ui-tooltip-dark ui-tooltip-budget-level'
    },
    position: {
      my: 'bottom left',
      at: 'right top',
      adjust: {
        x: 12,
        y: 18
      }
    },
    hide: {
      fixed: true,
      delay: 100
    }
  });

  $('#countryCode').change(function(ev) {
    ev.preventDefault();
    fillCountryCode($('#countryCode').val());
  });

  $('.satisfaction-guarantee-ribbon').qtip({
    content: "If your contest does not receive at least 25 submissions, we will refund 100% of the prize amount to you. If your contest receives 25+ submissions but you are not satisfied with the results, we will refund 85% of the prize amount to you.",
    style: {
      classes: 'ui-tooltip-rounded ui-tooltip-shadow ui-tooltip-dark ui-tooltip-satisfaction'
    },
    position: {
      my: 'bottom left',
      at: 'top right',
      adjust: {
        x: -14,
        y: -1
      }
    },
    hide: {
      fixed: true,
      delay: 100
    }
  });

  $('.satisfaction-guaranteed-banner img').qtip({
    content: "If your contest does not receive at least 25 submissions, we will refund 100% of the prize amount to you. If your contest receives 25+ submissions but you are not satisfied with the results, we will refund 85% of the prize amount to you.",
    style: {
      classes: 'ui-tooltip-rounded ui-tooltip-shadow ui-tooltip-dark ui-tooltip-satisfaction'
    },
    position: {
      my: 'bottom left',
      at: 'top right',
      adjust: {
        x: 0,
        y: -1
      }
    },
    hide: {
      fixed: true,
      delay: 100
    }
  });

});
