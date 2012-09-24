var project_type_id;
var validator;
var active_element;
var queuedSave = false;
var queuedSaveModal = false;
var queuedSaveCallbacks = new Array();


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
          if(typeof new_location !== 'undefined') {
            window.location.href = new_location;
          }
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
    if(typeof new_location !== 'undefined') {
      window.location.href = new_location;
    }
  }
}

function saveBrief( closeModal, onsuccess ) {
  if($('#brief-form #ajax-saving').length > 0)
  {
    queuedSave = true;
    if(closeModal)
    {
      queuedSaveModal = true;
    }
    queuedSaveCallbacks.concat(onsuccess);
    return;
  }
  else
  {
    $('#brief-form') .append('<div id="ajax-saving"></div>');
  }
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

  // save disabled attribute
  ($(':input[disabled]')).each(function() {
    $(this).data('old-disabled', $(this).attr('disabled'));
  });

  // Set the check-mark on all added features
  $('.add-btn').each(function()
  {
    $(this).siblings('input[type="checkbox"]')
           .prop('checked', $(this).hasClass('added') )
           .prop('disabled', $(this).hasClass('disabled') );
  });

  $('#brief-form').ajaxSubmit({
    dataType: 'json',
    beforeSubmit: function() {
      if ($('input[name="step"]').val() == 3 )
      {
        if (!$('#brief-form').valid())
        {
          $('#brief-form #ajax-saving').remove();
        }
        return $('#brief-form').valid();
      }
    },
    success: function(data)
    {
      // escape out of draft if contest is live
      if (data.live_contest)
      {
        window.location.replace(data.live_contest);
        return;
      }

      updateViews( data );

      // restore disabled
      ($(':input')).each(function() {
        var old_disabled = $(this).data('old-disabled');
        if (old_disabled && !$(this).attr('data-disabled') )
        {
          $(this).attr('disabled', old_disabled);
        }

      });
      $('#brief-form #ajax-saving').remove();

      if(closeModal)
      {
        $.modal.close();
      }

      if(typeof onsuccess == "function")
      {
        onsuccess();
      }
      else if(typeof onsuccess == "array")
      {
        for(c in onsuccess)
        {
          if(typeof c == "function")
          {
            c();
          }
        }
      }

      if(queuedSave)
      {
        queuedSave = false;
        saveBrief( queuedSaveModal, queuedSaveCallbacks );
      }
    },
    error: function()
    {
      $('#brief-form #ajax-saving').remove();
      if(closeModal)
      {
        $.modal.close();
      }

      if(queuedSave)
      {
        queuedSave = false;
        saveBrief( queuedSaveModal, queuedSaveCallbacks );
      }
    }
  });
}

function updateViews( data ) {
  // only one file input per page
  $('input[type="file"').replaceWith( $('input[type="file"]').clone(true) );

  if (data.file) {
    $('input[type="file"]:first').before( '<a class="file" href="'+data.file.link+'" name="'+data.file.id+'" target="_blank">'+data.file.name+'</a><a class="file-remover" href="#" name="'+data.file.id+'">(-) Remove file</a><hr />' );
    $('input[type="file"]').val('');
  }

  if( data.project)
  {
    $('.subtotal-amount').text( data.project.subtotal );
    $('#paypal-form input[name="amount"]').val( data.project.total );
    $('.total-amount').text( data.project.total );
    $('label[for="agree"] span.total').text(data.project.total);
    $('.tax-amount').text( data.project.tax );
    $('.promo-amount').text( data.project.adjustment );
    $('.contest-name').html( data.project.name );
    $('.contest-summary').text( data.project.public_description );
  }
  else
  {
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

  if (data.features)
  {
    $('#new-project-features').html($(data.features).filter('#new-project-features'));
  }

}

// Set getTotalCreditCardCharge to true since we handle the update in updateViews
var getTotalCreditCardCharge = true;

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

  validator = validateNewCreditCardForm($('#brief-form'));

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
  else if ($('input[name="step"]').val() == 4)
  {
    $('#tab4').closest('li').removeClass('hidden');

    if( $('input[type="text"][name="email_address"]').length > 0)
    {
      $('input[type="text"][name="email_address"]').rules('add', {
        required : true,
        email: true,
        remote: $('#base_url').val()+'validate/unique/email_address',
        messages : {
          remote: 'This email address is in use. If you own this address, please <a href="'+$('#base_url').val()+'users/login/"><strong>log in</strong></a> to continue'
        }
      });
    }

    // show new card info if there are no existing payment methods
    $(':radio[id^=payment_method_id]').each(function() {
      var element = $(this);
      if (element.attr('id').match(/^payment_method_id\d+/) && element.attr('checked'))
      {
        $('#new-card').hide();
      }

    });

    // Not required any more?
    /*var i, collection = $('input, select, radio', '.payment-details');
    if( collection.length > 0 ) {
      for( i = 0; i < collection.length; i++ ) {
        if( $(collection[i]).attr('name') != 'address2' && $(collection[i]).attr('name') != 'state') {
          $(collection[i]).rules('add', {
            required : function(element) {
              return $(element).is(':visible');
            }
          });
        }
      }
    }*/
  }
  else if( $('input[name="step"]').val() == 3 )
  {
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

    if( $('input[name="budget_type_id"]:checked').length === 0 ) {
      $('#standard').attr('checked','checked').change();
    }
  }
}


function changeBudgetType(type)
{
  var element = $('#' + type);
  element.attr('checked', true).change();

  $('a[class^="continue-"]').removeClass('current');
  $('.continue-' + type).addClass('current');

  $('#contest-budget-type-label').html(type);

  // also uncheck relevant options
  removeAddon($('#nda-box').find('.add-btn'));
  removeAddon($('#see-box').find('.add-btn'));
  removeAddon($('#ps-box').find('.add-btn'));

  // reset length back to 7 or 11, depending on type.

  if (type == 'pro')
  {
    var length = 11;
  }
  else
  {
    var length = 7;
  }

  $('#length').slider('value', length);
  $('input[name="length"]').val(length);
  $('#contest-timeline-length-days').html(length);
  $('#contest-timeline-length-value').html((length == 7) ? 'Included' : '$19');
  $('#contest-timeline-length-value').html('Included');

  // reset prize amounts
  var min_prize = parseInt($('input[name=budget_type_id]:checked').next('input[name=prize_amount]').val());
  var prize_slider = $('#prize_1').find('.prize-slider');

  prize_slider.attr('minval',min_prize)
              .slider('option',
              {
                min: min_prize,
                value: min_prize
              });

  $('#prize_1').find('input').val(min_prize);

  $('label[for^=prize_]').not('label[for=prize_1]').remove();
}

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

      var first_prize = $('.prize:first').find('.prize-slider');
      var first_prize_val = first_prize.slider('value');

      if( $(this).siblings('input').attr('name') == first_prize.siblings('input').attr('name') )
      {
        $('.prize-slider').each(function()
        {
          if( $(this).slider('value') > first_prize_val )
          {
            $(this).slider('value', first_prize_val - 25);
          }
        });
      }
      else
      {
        if( value > first_prize_val )
          first_prize.slider('value', value + 25);
      }
    },
    stop: function(event, ui)
    {
      var first_prize = $('.prize:first').find('.prize-slider');
      var first_prize_val = first_prize.slider('value');

      if( $(this).siblings('input').attr('name') == first_prize.siblings('input').attr('name') )
      {
        $('.prize-slider').each(function()
        {
          if( $(this).slider('value') > first_prize_val )
          {
            $(this).slider('value', first_prize_val - 25);
          }
        });
      }
    },
    change: function(event, ui)
    {
      // Make sure we are updated
      var value = ui.value;
      $(this).siblings('.prize-value').html(moneyFormat(value, true));
      $(this).siblings('input').val(value);

      var min_prize_amount = parseFloat($('input[name="budget_type_id"]:checked').next('input[name="prize_amount"]').val());
      var prize_value = $(this).siblings('.prize-value');

      if(value < min_prize_amount && value > 0 && value != '' )
      {
        if(typeof prize_value.data('qtip') == 'undefined')
        {
          var amount = moneyFormat(min_prize_amount, true);
          feedbackPlacement(
            $('<p><strong>Reminder:</strong> Only prizes of ' + amount + ' and above will confer ownership of secondary designs.</p>'),
            prize_value,
            'reminder',
            {
              position:
              {
                my: 'left center',
                at: 'right center'
              }
            });
        }
      }
      else
      {
        prize_value.qtip('destroy');
      }

      saveBrief();
    }
  });

  // Add the remove button qtip
  $(el).siblings('.remove-prize-btn').qtip(
  {
    content: 'Click to remove Prize',
    style:
    {
      classes: 'ui-tooltip-rounded ui-tooltip-htw-red'
    },
    position:
    {
      my: 'left center',
      at: 'right center'
    }
  });
}

$(function()
{

  $('.add-btn').live('click', function(ev)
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

    saveBrief();
  });

  $('#industries').chosen({add_new_options: true}).change(function (ev) {
    saveBrief();
  });

  $('form').find('input, select, textarea').blur(function() {
    $(this).prevAll('label:first').removeClass('focused');
    // force 'eager' validation by calling validate element programmatically when:
    validator.element(this);
  });

  $('form').find('input, select, textarea').focus(function() {
    $(this).prevAll('label:first').addClass('focused');
  });

  // optionally, LE AUTOMAGICALLY AUTORESIZING TEXTAREA for everyone except IE
  if( !$.browser.msie )
    $('textarea').autoResize();

  $('input, textarea, select').live('focus', function(ev) {
    active_element = $(this);
  });

  if( $('input[name="step"]').val() == 1 ) {
    pushEvent('Path to Payment');
  }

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
    saveBrief( true, new function() { registerUser() } );
  });

 $('input[name="attachment"], input[name="promo_code"], input[name="name"], textarea[name="public_description"]').live('change', function(ev) {
    $('#ajax-loader').modal({
      close: false
     ,containerCss: {
        maxHeight: 50
       ,maxWidth: 50
      }
    });

    saveBrief( true );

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
    var inputText = $(this).nextAll('input[type="text"]').val();

    $('input[type="text"]').focusout(function(ev){
        if ($(this).val() == '') {
          (this).value = inputText;
        }
    });
  });

  $('#edit-contest-summary').live('click', function(ev){
    ev.preventDefault();
    $(this).nextAll('textarea').show();
    var inputTextArea = $(this).nextAll('textarea').val();

    $('textarea').focusout(function(ev){
        if ($(this).val() == '') {
          (this).value = inputTextArea;
        }
    });
  });

  $('#nda').live('click', function(ev){
    $('#see').attr("checked", $(this).is(":checked"));
    $('#see').attr("disabled", $(this).is(":checked")).attr('data-disabled', $(this).is(":checked"));
  });

  $('input[name="name"]').live('blur', function(ev) {
    $(this).valid();
  });

  $('#contest-details a.confirm').live('click', function(ev) {
    ev.preventDefault();
    if( $('#brief-form').valid() ) {
      $('#ajax-loader').modal({close: false ,containerCss: { maxHeight: 50, maxWidth: 50}});
      saveBrief( true, new function() { window.location.href = $('#tab4').attr('href') } );
    }
  });

  $('#start-contest a.confirm').live('click', function(ev){
    ev.preventDefault();
    if( $('#brief-form').valid() ) {
      $('#ajax-loader').modal({close: false ,containerCss: { maxHeight: 50, maxWidth: 50}});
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

      var checked_payment_method_id = $('input[name="payment_method_id"]:checked');
      if ((checked_payment_method_id.length == 0) || (checked_payment_method_id.val() == '')) {
        collection = $('input, select','div.payment-details');
        for( i = 0; i < collection.length; i++ ) {
          new_element = $(collection[i]).clone(true, true);
          payment_form.append(new_element);
          new_element = $(collection[i]).clone(true, true);
          registration_form.append(new_element);
        }
        registration_form.append($('<input name="registration_countryCode" />'));
        registration_form.append($('<input name="registration_provinceCode" />'));
        $('select[name="countryCode"]', payment_form).val ( $('select[name="countryCode"]', 'div.payment-details').val() );
        $('select[name="provinceCode"]', payment_form).val ( $('select[name="provinceCode"]', 'div.payment-details').val() );
        $('select[name="expMonth"]', payment_form).val ( $('select[name="expMonth"]', 'div.payment-details').val() );
        $('select[name="expYear"]', payment_form).val ( $('select[name="expYear"]', 'div.payment-details').val() );

        $('input[name="registration_countryCode"]', registration_form ).val ( $('select[name="countryCode"]', 'div.payment-details').val() );
        $('input[name="registration_provinceCode"]', registration_form ).val ( $('select[name="provinceCode"]', 'div.payment-details').val() );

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

  $('.prize-slider').each(function()
  {
    addSlider($(this));
  });

  $('#add-prizes').live('click', function(ev)
  {
    ev.preventDefault();
    var prize_count = $('.prize','.prizes').length + 1;

    var new_prize = $(
        '<div id="prize_' + prize_count + '" class="prize">' +
          '<label for="prize_' + prize_count + '" class="span-3 clear bold">' + ordinal( prize_count ) + ' Place Prize</label>' +
          '<div class="prize-slider value-slider span-5" maxval="5000" minval="0" value="0"></div>' +
          '<div class="prize-value flipIt">' + moneyFormat(0, true) + '</div>' +
          '<input type="hidden" name="prize['+prize_count+']" id="prize_'+prize_count+'" class="span-2 number">' +
          '<div class="remove-prize-btn"></div>' +
        '</div>');


    $('#prizeList').append(new_prize);
    addSlider($('.prize-slider', new_prize));
  });

  $('.remove-prize-btn').live(
  {
    click: function()
    {
      $(this).parent().remove();

      var prize_num = 1;
      $('.prize').each(function()
      {
        $('label', this).html( ordinal(prize_num) + ' Place Prize' );
        prize_num++;
      });

      saveBrief();
    }
  });

  $('a[class^="continue-"]').click(function() {
    var id = $(this).attr('class');
    var type = id.replace(/^continue-/, '').replace(/\s+.*$/, '');
    changeBudgetType(type);

    // wait for changeBudgetType to complete, then click the 'continue'
    // button
    $('#ajax-loader').modal({close: false, containerCss: { maxHeight: 50, maxWidth: 50}});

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
      $('#ajax-loader').modal({close: false ,containerCss: { maxHeight: 50, maxWidth: 50}});
      saveBrief( true, new function() { registerUser($('#tab3').attr('href')) } );
    }
  });

  // Event handler for getting province / state details
  $('select[name="countryCode"], select[name="paypal-country"], select[name="provinceCode"], select[name="paypal-province"]').live('change', function(ev) {
    $('#ajax-loader').modal({close: false ,containerCss: { maxHeight: 50, maxWidth: 50}});
    saveBrief( true );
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
        ($('#prize_1').find('input').val() != min_prize) ||
        $('#prize_2').length)
    {
      $('.contest-additional-features').show();
      $('html,body').animate({scrollTop:$('.contest-additional-features:first').offset().top}, 'fast');
    }

  }


  $('#countryCode').change(function(ev) {
    ev.preventDefault();
    fillCountryCode($('#countryCode').val());
  });

  $('.satisfaction-guarantee-ribbon').qtip({
    content: "We guarantee you will receive a design that you love! If you are not happy with any of your designs from your contest we will refund 100% of your prize amount. You only pay the posting fee and any optional features.",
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
    content: "We guarantee you will receive a design that you love! If you are not happy with any of your designs from your contest we will refund 100% of your prize amount. You only pay the posting fee and any optional features.",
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
