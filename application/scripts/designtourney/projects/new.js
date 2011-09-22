var project_type_id;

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
function updateViews( data ) {
  if( data.step ) {
    var index = data.step - 1;
    $('#tabs li:gt('+index+')').removeClass('past').addClass('future');
  }
  if( data.file ) {
    $('input[type="file"]:first').before( '<a class="file" href="'+data.file.link+'" name="'+data.file.id+'">'+data.file.name+'</a><a class="file-remover" href="#" name="'+data.file.id+'">(-) Remove file</a><hr />' );
  }
  $('input[type="file"]').each( function(index, element)
  {
    $(element).wrap('<span id="temp-form">');
    $("input", "#temp-form").val("");
    $("#temp-form").replaceWith($("#temp-form").contents());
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
  if( data.user ) {
    $('.balance-amount').text( data.user.balance_credit );
  }
}

function setup()
{ 
  if( $('#no-pref:checked').length )
    $('#no-pref').click();
  $('textarea', '#optional-questions').each( function(index, element) {
    if( $(element).val() !== '' ) {
      $('#optional-questions').show(); 
    }
  });
  if( $('#nda:checked').length === 1 ) {
    $('#see').attr('checked', true).attr('disabled', true);
  }

  
  $('.value-slider:not(#length)').each( function(){
    var id = $(this).attr('id');
    $(this).slider({
      min: 0,
      max: 100,
      step: 1,
      value: $('input[name="'+id+'"]').val(),
      slide: function(event, ui) {
        $('input[name="'+id+'"]').val(ui.value);
      },
      stop: function(event, ui) {
        $('#brief-form').ajaxSubmit({
          dataType: 'json',
          success: function(data) {
            updateViews( data ); 
          }
        });
      }
    });
  });
  
  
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
  
  
  if( $('#length').length >= 1) {

    // Need to do this to make sure we can get the width
    // of the slider element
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
        },
        stop: function(event, ui) {
          $('#brief-form').ajaxSubmit({
            dataType: 'json',
            success: function(data) {
              updateViews( data ); 
            }
          });
        }
      }).sliderLabels();
    }, 0 );
  }
  

  if( $('a.help').length >=1 )
  {
    $('a.help').tooltip();
    $('a.help').live('click',function(ev)
    {
      ev.preventDefault(); 
    }); 
  }
  $('#brief-form').validate({
    invalidHandler: function(form)
    {
      setTimeout(function()
      {
        var top = $(':input.error:first').offset().top;
        $(document).scrollTop(top - 20);
      }, 0);
    }
  });
  var i, collection = $('input, select, radio', '.payment-details');

  if( $('input[name="step"]').val() == 4 ) {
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
      if( $('input[type="text"][name="email"]').length > 0) {
        $('input[type="text"][name="email"]').rules('add', {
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
    $('textarea[name="public_description"]').rules('add', {
      required : true 
    });

    $('input[name="name"]').rules('add', {
      required : true, 
      maxlength : 100
    });
  }
  else {
    if( collection.length > 0 ) {
      for( i = 0; i < collection.length; i++ ) {
        $(collection[i]).rules('remove', 'required');
      } 
      if( $('input[type="text"][name="email"]').length > 0) {
        $('input[type="text"][name="email"]').rules('remove', 'required email remote');
      }
      $('textarea[name="public_description"]').rules('remove', 'required');
      $('input[name="name"]').rules('remove', 'required maxlength'); 
    }
  }
  if( $('input[name="step"]').val() == 3 ) {
    $('#prize_1').rules('add', { 
      required: true,
      min: $('input[name="budget_type_id"]:checked').next('input[name="prize_amount"]').val()
    });
  }
  else if( $('#prize_1').length > 0 )
    $('#prize_1').rules('remove','required min');

  if( $('input[name="step"]').val() == 4 && $('select[name="countryCode"]').length ) {
    $('select[name="countryCode"]').change(); 
  }
}

function initBrief() {
  $.ajax({
    url: $('#base_url').val() + 'designtourney/projects/new/',
    data: {project_type_id : project_type_id, step : 2},
    success: function (data){
      $('#create-brief').html(data);
      $('input[name="project_type_id"]').val( project_type_id );
      $('input[name="step"]').val(2);
      setup();
    }
  });
}

function displayTab ( newTab ){
  showTab( newTab );
}

$(function()
{
  $('.design-item').live('click', function(ev){
    ev.preventDefault();
    project_type_id = $(this).attr('id');
    initBrief();
    displayTab('create-brief');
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


  $('#tabs li').live('click', function(ev){
    if( $(this).hasClass('past') ) {
      $('#tabs li.current').removeClass('current').addClass('past');
      $(this).removeClass('past').addClass('current');   
    }
    else if( $(this).hasClass('future') )
      ev.preventDefault();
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
  
  $('#go-back').live('click', function(ev) {
    ev.preventDefault();
    showTab('project-type');
  });

  $('input, textarea, select').live('change', function(ev){
    $('#brief-form').ajaxSubmit({
      dataType: 'json',
      success: function(data) {
        updateViews( data );
      }
    }); 
  });
      
 $('a.save').live('click', function(ev){
      ev.preventDefault();
      alert('Congratulations! Your contest has been saved.  Remember that without a username you can only retrieve your contest by using the same computer with the same cookies!');
  });
  
  $(".file-remover").live("click", function(ev) {
    ev.preventDefault();
    var link = $(this), url = $("#base_url").val() + "designtourney/ajax/removeFile/" + $(this).attr("name") + "/";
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
    $('#brief-form').valid();
  });

  $('#contest-details a.confirm').live('click', function(ev) {
    ev.preventDefault();
    if( $('#brief-form').valid() ) {
      $.ajax({
        url: $('#base_url').val() + 'designtourney/projects/new/',
        data: {project_type_id : project_type_id, step : 4},
        success: function (data){
          $('#start-contest').html(data);
          displayTab('start-contest');
          $('input[name="step"]').val(4);
          $('html,body').animate({scrollTop:0}, 500);
          setup();
        }
      });
    }
  });

  $('#start-contest a.confirm').live('click', function(ev){
    ev.preventDefault();
    var validator = $('#brief-form').validate();
    if( $('#brief-form').valid() ) {
      $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
      var payment_form, registration_form, collection, i, new_element, email_address, type, company;
      var project_id = $('input[name="project_id"]').val();
      var pay_url = $('#base_url').val()+'designtourney/projects/pay/'+project_id+'/credit%20card/';
      var reg_url = $('#base_url').val()+'ajax/autoRegister/';

      if( $('#pay-with-paypal:checked').length > 0 )
        type = 'paypal';
      else
        type = 'credit-card';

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
        $('select[name="countryCode"]', payment_form).val ( $('select[name="countryCode"]', 'div.payment-details').val() );
        $('select[name="provinceCode"]', payment_form).val ( $('select[name="provinceCode"]', 'div.payment-details').val() );
        $('select[name="expMonth"]', payment_form).val ( $('select[name="expMonth"]', 'div.payment-details').val() );
        $('select[name="expYear"]', payment_form).val ( $('select[name="expYear"]', 'div.payment-details').val() );

        $('select[name="countryCode"]', registration_form ).val ( $('select[name="countryCode"]', 'div.payment-details').val() );
        $('select[name="provinceCode"]', registration_form ).val ( $('select[name="provinceCode"]', 'div.payment-details').val() );

        email_address = $('input[name="email"]').clone(true);
        payment_form.append(email_address);

        email_address = $('input[name="email"]').clone(true);
        registration_form.append(email_address);
        company = $('input[name="organization_name"]','#brief-form').clone(true);
        registration_form.append(company);
      }
      else {
        new_element = $('input[name="payment_method_id"]:checked').clone(true);
        payment_form.append( new_element ); 
      }
      if( type == 'credit-card' ) {
        $('body').append($(registration_form).hide());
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
              validator.showErrors({'email' : 'Invalid email address. Make sure the spelling is correct!'});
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
              validator.showErrors({'email' : 'Invalid email address. Make sure the spelling is correct!'});
            }
          }
        });
      }
    }
  });

  $('input[name="email_address"]').live('change', function(ev) {
    var reg_url = $('#base_url').val()+'ajax/autoRegister/';
    var type = 'email';
    var registration_form = $('<form id="registration-form" method="post" action="'+reg_url+type+'"></form>');
    var email_address = $('input[name="email_address"]').clone(true);
    email_address.attr('name', 'email');

    $(this).rules('add', {
      email: true,
      remote: $('#base_url').val()+'validate/unique/email_address',
      messages : {
        remote: 'This email address is in use. If you own this address, please <a href="'+$('#base_url').val()+'users/login/"><strong>log in</strong></a> to continue' 
      }
    });

    var validator = $('#brief-form').validate();
    registration_form.append(email_address);
    var company = $('input[name="organization_name"]','#brief-form').clone(true);
    registration_form.append(company);
    $('body').append($(registration_form).hide());
    if( $('#brief-form').valid() ) {
      registration_form.ajaxSubmit({
        dataType: 'json',
        success: function(data) {
          registration_form.remove();
          if( data.response === true ) {
            $('#brief-form').ajaxSubmit();
          }
          else {
            validator.showErrors({'email_address' : 'Invalid email address. Make sure the spelling is correct!'});
          }
        }
      });
    }
  });

  $('#add-prizes').live('click', function(ev){
    ev.preventDefault();
    var prize_count = $('input[type="text"]','.prizes').length + 1;
    $('input[type="text"]:last', '.prizes').nextAll('br:first').after('<label for="prize_' + prize_count + '"> ' + ordinal( prize_count ) + ' Place Prize $<input type="text" name="prize['+prize_count+']" id="prize_'+prize_count+'" class="number"><br />'); 
  });

  $('input[name="budget_type_id"]').live('change', function(ev){
    var prize_amount = $(this).next('input[name="prize_amount"]').val();

    if( $(this).attr('id') == 'budget' ) {
      $('label[for="ptd"]:first').html('Email notification to our top designers ($19)');
      $('#ptd').removeAttr('checked');
    }
    else {
      $('label[for="ptd"]:first').html('Email notification to our top designers (FREE)');
      $('#ptd').attr('checked', 'checked');
    }

    $('#prize_1').val( prize_amount );
    setup();
  });
  
  $('#create-brief a.confirm').live('click', function(ev){
    ev.preventDefault();
    $('form#brief-form').validate();
    if($('form#brief-form').valid()) {
      $.ajax({
        url: $('#base_url').val() + 'designtourney/projects/new/',
        data: {project_type_id : project_type_id, step : 3},
        success: function (data){
          setup();
          $('#contest-details').html(data);
          $('input[name="step"]').val(3);
          if( $('input[name="budget_type_id"]:checked').length === 0 ) {
            $('#standard').attr('checked','checked').change();
          }
          $('input[name="project_type_id"]').val( project_type_id );
          displayTab('contest-details');
          setup();
          $('html,body').animate({scrollTop:0}, 1000);
        }
      });
    }
  }); 

  $('select[name="countryCode"], select[name="paypal-country"]').live('change', function(ev) {
    $('select[name="countryCode"], select[name="paypal-country"]').val( $(this).val() );
    var i, url = $('#base_url').val()+'ajax/provinces/'+$(this).val()+'/';
    $('.province').hide();
    $('select[name="provinceCode"], select[name="paypal-province"]').html('<option value="">Select One ...</option>');
    $.getJSON(url,function(data) {
      if( data.length > 0 ) {
        for( i = 0; i < data.length; i++ ) {
          $('select[name="provinceCode"], select[name="paypal-province"]').append('<option value="'+data[i].code+'">'+data[i].name+'</option>');
        }
        $('.province').show();
      }
      else {
        $('select[name="provinceCode"], select[name="paypal-province"]').html('<option value="--">Select One ...</option>');
      }
    });  
  });

  $('select[name="provinceCode"], select[name="paypal-province"]').live('change', function(ev) {
    $('select[name="provinceCode"], select[name="paypal-province"]').val( $(this).val() ); 
  });
	$('#pay-with-paypal').live('click',function(ev)
	{
		$('#cc-section').hide();
		$('#paypal-section').show();
	});
  $('#pay-with-cc').live('click', function(ev) {
    $('#cc-section').show();
    $('#paypal-section').hide(); 
  });
  $('input[type="radio"][name="payment_method_id"]').live('change',function(ev)
  {
    if( $(this).val() == '' ) {
      $('#new-card').show();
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

  setup();
 
});
