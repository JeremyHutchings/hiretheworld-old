var ajax_running = false;

function updateView( data ) {
  if( data.file ) {
    fileAdder(data);
  }
  if( data.job ) {
    $('.total').html('Total: ' + data.job.total);
    $('.tax').html('Tax: ' + data.job.tax + '<br />');
  }
  if( data.user ) {
    $('.existing-credits').html('Existing Credits: ' + data.user.existing_credits );
  }
}

// This function saves the job posting
// if we are past the first step or
// if there exists text for at least one required field
function saveJob( params ) {
  var url = $('#job-form').attr('action');
  var save = false;

  if( $('input[name="step"]').val() > 1 )
    save = true;
  else {
    $('input.required, textarea.required').each( function() {
      if( $.trim( $(this).val() ) !== '' ) {
        save = true;
      }
    });
  }

  // If we're ready to save:
  if( save ) {
    params = params || {};
    var onSuccess = params.onSuccess || false;
    var showLoader = params.showLoader || false;
    var forced = params.forced || false;

    // If another ajax save is currently running:
    if( ajax_running ) {
      // Wait for the current ajax to finish if we are forcing page to save
      if( forced ) var timeout = setTimeout(function(){saveJob(params);}, 500);

      // Don't do anything if we don't force the page to save
      return;
    }

    ajax_running = true;
    if( showLoader )
      $('#ajax-loader').modal({close:false, maxHeight:70, maxWidth:120});

    var budgetField = $('input[name="budget"]');
    if( budgetField.length > 0 ) {
      var priceField = $('input[name="budget_general"]');
      if( priceField.length > 0 )
        budgetField.val( priceField.val() );
    }

    var unitnameField = $('input[name="unit_name"]');
    var unitnameGeneralField = $('input[name="unit_name_general"]');
    if (unitnameGeneralField.length > 0)
    {
      unitnameField.val(unitnameGeneralField.val());
    }

    $('#job-form').ajaxSubmit({
      url : url,
      dataType: 'json',
      success: function( data ){
        if( data.success === true ) {
          updateView( data );
          if( onSuccess ) onSuccess();
        }
        else {
          $.fallr('show', {
            content: '<p>Uh uh. Something went wrong. If you refresh this page, things may start working again. Sorry !'
          });
        }

        if( showLoader ) $.modal.close();
        ajax_running = false;
      },
      error: function(er) {
        if( show_loader ) $.modal.close();
        ajax_running = false;
      }
    });
  }
}

function setRequired() {
  $('input.required, select.required, textarea.required').each(function() {
    if (!/\*/i.test($(this).siblings('label').children('span').text())) {
      $(this).siblings('label').append('<span style="color: red;"> *</span>');
    }
    // TODO fix this to be a css rule later, once the style is finalised by michelle/dunc
  });
}

function unsetRequired() {
  $('input.required, select.required, textarea.required').each(function() {
    $('span', $(this).siblings('label')).remove();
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

$(function() {
  $('form#job-form').validate({
    rules: {
      budget_general: {
        currencyMin: function(element) {
          var job_type = $('#choose_job_type').val();
          return (job_type == 'f') ? 10 : 5;
        },
        currencyMax: 50000
      },
      user_name: {
        remote: $('#base_url').val() + 'validate/username'
      },
      email: {
        remote: $('#base_url').val() + 'validate/unique/email_address/current_user'
      },
      confirm_password: {
        equalTo: $('form#job-form input[name="password"]')
      },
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
    },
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
      },
      user_name: {
        remote: 'This username already exists'
      }
    },
    errorPlacement: function(error, element) {
      // custom error placement only for phone number fields
      switch (element.attr('name'))
      {
        case 'country_code' :
        case 'area_code' :
        case 'number' :
        {
          feedbackPlacement(error, $('input[name=number]'));
        }
        break;
        default :
        {
          feedbackPlacement(error, element);
        }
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
  var skills = $('input[name="all_skills"]').val();
  skills = eval('(' + skills + ')');

  // set up validation on the job form
  $('#job-form').validate();

  // setting up the smart dropdowns and skills autocomplete
  $('select[name="category_id"]').change(function(ev) {
    var category_id = $(this).val();

    // If they pick Design ( category_id 25 ), then display the consider contest banner
    if( category_id == 25 )
    {
      $('#consider-contest').show('fast');
    }
    else
    {
      $('#consider-contest').hide();
    }

    var sub_select  = $('select[name="subcategory_id"]');
    sub_select.html('<option value="">Select a category first!</option>');
    if (category_id) {
      var url = $('#base_url').val()+'freelance/jobs/subCategories/'+category_id+'/';
      $.getJSON(url,function(data) {
        sub_select.html('');
        for(var i=0; i< data.length; i++) {
          var selected = '';
          var selected_subcategory_id = $('input[name="selected_subcategory_id"]').val();
          if(data[i].id == selected_subcategory_id)
            selected = 'selected="selected"';
          var option = $('<option value="'+data[i].id+'" '+selected+'>'+data[i].name+'</option>');
          sub_select.append(option);
        }
      });

      $('input[name="skills"]').unautocomplete();
      url = $('#base_url').val()+'freelance/jobs/categorySkills/'+category_id+'/';
      $.getJSON(url,function(data) {
          $('input[name="skills"]').autocomplete(data, {
            multiple:true,
            minChars: 0,
            matchContains:true,
            selectFirst: false,
            multipleSeparator: ', ',
            formatItem: function(row) {
              return row.name;
            },
            formatResult: function(row) {
              return row.name;
            }
          });
      });
    } else {
      $('input[name="skills"]').autocomplete(skills, {
        multiple:true,
        minChars: 0,
        matchContains:true,
        selectFirst: false,
        multipleSeparator: ', ',
        formatItem: function(row) {
          return row.name;
        },
        formatResult: function(row) {
          return row.name;
        }
      });
    }

    // Every time a result is matched, save the brief
    $('input[name="skills"]').result( function() {
      saveJob();
    });
  });

  $('select[name="category_id"]').change();

  // hiding advanced options and making it toggle on click
  $('#advanced_options_toggle').click(function(ev) {
    ev.preventDefault();
    $('#advanced_options').toggle();
    $('#advanced_options').parent().next('hr').toggle();
    // TODO add triangle, animate
  });

  // set the publish_date when the submit button is clicked
  $('a.btn-submit').click(function(ev) {
    // @todo why don't do this on the back-end?
    ev.preventDefault();
    var now = new Date();
    var year = now.getFullYear();
    var month = now.getMonth() + 1;
    if( month < 10 ) month ='0'+month;
    var day = now.getDate();
    if( day < 10 ) day ='0'+day;
    var hour = now.getHours();
    if(hour < 10 ) hour ='0'+hour;
    var minute = now.getMinutes();
    if( minute < 10 ) minute ='0'+minute;
    var second = now.getSeconds();
    if( second < 10 ) second ='0'+second;
    var full_date = year+'-'+month+'-'+day+' '+hour+':'+minute+':'+second;
    $('input[name="publish_date"]').val(full_date);
    $('input[name="draft"]').val('0');
    $('form#job').submit();
  });

  // attach datepicker
  $('input.dateISO').datepicker({dateFormat: 'yy-mm-dd', minDate: new Date()});
  // attach start date box to radio button, attach start date validator
  $('input.dateISO').click(function() {
    $('#choose').attr('checked', true);
  });

  // When the datepicker changes, set the date to the proper
  // hidden field
  $('input.dateISO#chosen_start_date').change(function(ev) {
    $('input[name="estimated_start_date"]').val( $(this).val() );
  });

  // When we choose immediate for start date, then put (NULL)
  // into the hidden field, so that the db field gets reset
  $('#immediate').change(function(ev) {
    if( $(this).is(':checked') )
      $('input[name="estimated_start_date"]').val('(null)');
  });

  $('#choose').change(function(ev) {
    if( $(this).is(':checked') )
      $('input[name="estimated_start_date"]').val( $('#chosen_start_date').val() );
      $('input.dateISO#chosen_start_date').focus();
  });

  // checking search engine box autoselects public radio button
  $('#no_search').click(function(ev) {
    if( $(this).is(':checked') ) {
      $('#public').click();
    }
  });

  // selecting private unchecks search engine box
  $('#private').click(function(ev) {
    $('#no_search').removeAttr('checked');
  });

  // setting up the page by clicking on "checked" radioboxes and initiating a dummy category dropdown change
  $('select[name="category_id"]').change();
  $('input[type="radio"]:checked').click();

  // event handler for the price breakdown link
  $('#price-breakdown-link').click(function(ev) {
    ev.preventDefault();
  });

  // Don't allow clicking on tabs in the future
  $('li.future, li.future a').click(function(ev) {
    ev.preventDefault();
  });

  // Advancing out of the first page into the second page
  $('#job-desc a.confirm').click(function(ev) {
    ev.preventDefault();

    if( $('#step2').length === 1 )
      var url = $('#step2').attr('href');
    else
      var url = $('#base_url').val() + 'freelance/jobs/pay/' + $('input[name="id"]').val() + '/';

    if( $('#job-form').valid() ) {
      saveJob({
        onSuccess: function(){ window.location.href = url;},
        showLoader: true,
        forced: true
      });
    }
  });


  // Every time something inside the job form changes, save the changes
  // unless there is a nosave class on the field
  $('input:not(.nosave), textarea:not(.nosave), select:not(.nosave)', '#job-form').change(function(ev) {
    saveJob();
  });

  // Adding validation for budget fields
  // When the radio button is checked
  $('select[id="choose_job_type"]').change(function(ev) {
    var element = $('ul.job_type');
        $('div.price').show();
    switch ($(this).val()) {
      case 'h':
        element = $('div.hourly');
        list_element = $('li.hourly');
        pricing_text = 'rate per hour?';
        break;
      case 'f':
        element = $('div.fixed');
        list_element = $('li.fixed');
        pricing_text = 'total budget?';
        break;
      case 'p':
        element = $('div.per_unit');
        list_element = $('li.per_unit');
        pricing_text = 'per-unit price?';
        break;
      default:
        $('div.price').hide();
        list_element = $('li.job_type');
        pricing_text = 'budget?';
        break;
    }
    $('.job_type select').removeClass('required').qtip('destroy');
    $('div.job_type').hide();
    element.find('select.job_type').addClass('required');
    $('label[for="budget_general"]').html("What is your " + pricing_text);

    $('li.job_type').children('label').addClass('hint');
    list_element.children('label').removeClass('hint');
    element.show();
  });

  $('select[id="choose_job_type"]').change();

  $('input[type="radio"][name="now_or_later"]').change(function(ev) {
    if ($(this).val() == 1)
      $('input#chosen_start_date').removeClass('required notok').qtip('destroy').prev('label').removeClass('notok');
    else
      $('input#chosen_start_date').addClass('required');
  });

  // Removing a file from the job
  $(".file-remover").live('click', function(ev) {
    ev.preventDefault();
    var link = $(this), url = $("#base_url").val() + "ajax/removeFile/" + $(this).attr("id") + "/";
    $.getJSON(url, function(data) {
      if( data.response === true ) link.parent().remove();
      else showMessage('Unable to remove file');
    });
  });

  // show the modal and start uploading the file when the user chooses one
  $('input[name="attachment"]').live('change', function(ev) {
    saveJob({showLoader: true});
  });

  // event handler for picking a budget type for
  // a job posting
  $('#posting-type .budget_type').click(function(ev) {
    ev.preventDefault();
    var next_url = $(this).attr('href');
    $('input[name="budget_type_id"]').val( $(this).attr('id') );
    saveJob({
      onSuccess: function() {window.location.href = next_url;},
      showLoader: true,
      forced: true
    });
  });

  //event handler for post My Job button
  // This function will register the user
  // and then post the job ( if payment is zero
  // or payment is successfully processed )
  $('#account-info .confirm').click( function(ev) {
    ev.preventDefault();
    var registration_url = $('#base_url').val() + 'ajax/autoRegister/';
    var payment_url = $('#base_url').val() + 'freelance/jobs/pay/' + $('input[name="id"]').val();
    var registration_form = $('<form id="registration-form" method="post" action="' + registration_url + '" />');
    var payment_form = $('<form id="payment-form" method="post" action="' + payment_url + '" />');
    var reg_collection = $('input.account-info, select.account-info, input[name="phone"]');
    var payment_collection = $('input.cc-info, select.cc-info, input[name="phone"], input[name="email"]');
    var i;
    var new_element;

    $('#ajax-loader').modal({close:false, maxHeight:70, maxWidth:120});
    if( $('#job-form').valid() ) {
      for( i = 0; i < reg_collection.length; i++ ) {
        new_element = $( reg_collection[i] ).clone(true);
        registration_form.append( new_element );
      }
      // Add the selected values to the country and province for the registration
      $('select[name="countryCode"]', registration_form ).val ( $('select[name="countryCode"]', '#account-info').val() );
      $('select[name="provinceCode"]', registration_form ).val ( $('select[name="provinceCode"]', '#account-info').val() );

      $('body').append( registration_form.hide() );
      registration_form.ajaxSubmit({
        dataType: 'json',
        success: function(data) {
          if( data.response === true ) {
            // Create the payment form and submit it
            for( i = 0; i < payment_collection.length; i++ ) {
              new_element = $( payment_collection[i] ).clone( true );
              payment_form.append( new_element );
            }
            // Add the selected values to the country and province for the payment
            $('select[name="countryCode"]', payment_form).val ( $('select[name="countryCode"]', '#account-info').val() );
            $('select[name="provinceCode"]', payment_form).val ( $('select[name="provinceCode"]', '#account-info').val() );
            $('select[name="expMonth"]', payment_form).val ( $('select[name="expMonth"]', '#account-info').val() );
            $('select[name="expYear"]', payment_form).val ( $('select[name="expYear"]', '#account-info').val() );
            $('body').append( payment_form.hide() );
            payment_form.submit();
          }
        }
      });
    }
    else {
      $.modal.close();
    }
  });

  // Event handler for getting province / state details
  // if the country is canada or US
  $('select[name="countryCode"]').change(function(ev) {
    var i, url = $('#base_url').val()+'ajax/provinces/'+$(this).val()+'/';
    $('#province').html('');
    $.getJSON(url,function(data) {
      var options = '<option value="">Select One ...</option>';
      if ( data.length > 0 ) {
        for ( i = 0; i < data.length; i++ ) {
          options += '<option value="'+data[i].code+'">'+data[i].name+'</option>';
        }
        var label = '<label for="provinceCode">State / Province</label>';
        var select = $('<select name="provinceCode" class="required cc-info account-info"></select>');
        select.append(options);
        $('#province').append(label);
        $('#province').find('label').append('<span style="color: red;"> *</span>');
        $('#province').append(select);
        $('select[name="provinceCode"]').autoFill( { type : 'province' } );
      } else {
        var label = '<label for="state">State / Province</label>';
        var input = $('<input type="text" name="state" class="account-info" />');
        // If the country is not CA or US, then we need to add a provinceCode
        // With the value of -- for beanstream
        var provinceCode = $('<input type="hidden" name="provinceCode" value="--" class="cc-info" />');
        $('#province').append(label);
        $('#province').append(input);
        $('#province').append(provinceCode);
        $('input[name="state"]').autoFill( { type : 'province' } );
      }
      $('#province').show();
    });
  });

  // Building the phone number from the
  // country code, area code and number
  $('input[name="country_code"], input[name="area_code"], input[name="number"]').change(function(ev) {
    var number = $('input[name="country_code"]').val() + '-' + $('input[name="area_code"]').val() + '-' + $('input[name="number"]').val();
    $('input[name="phone"]').val( number );
  });

  $('select[name="provinceCode"]').live('change', function(ev) {
    saveJob({showLoader: true});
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

  // Event handler for clicking on the save function
  $('a.save').click(function(ev){
    ev.preventDefault();
    saveJob({
      onSuccess: function(){
        var content = $('#save-content').html();
        $.fallr('show', { content: content } );
      },
      showLoader: true,
      forced: true
    });
  });

  // Display help tooltips on hover for controls that have the .help class
  // Fetch tooltip content from the next element with a .help-content class
  $('.help').each(function(index){
    $(this).qtip({
      content: $(this).next('.help-content').html(),
      style: {
        classes: 'ui-tooltip-dark ui-tooltip-tipsy'
      },
      position: {
        my: 'left center',
        at: 'right center'
      },
      show: 'mouseover',
      hide: 'mouseout'
    });
  });

  // This is only to set up validation on budget fields
  $('input[type="radio"][name="type"]:checked').change();

  // make sure all CC fields that have class needed
  // get the class required, if they are visible
  $('.needed:visible').addClass('required');

  // Display the qtip for the satisfaction guarantee image
  $('#consider-contest img').qtip({
    content: "<p>If your contest does not receive at least 25 submissions, we will refund 100% of the prize amount to you. If your contest receives 25+ submissions but you are not satisfied with the results, we will refund 85% of the prize amount to you.</p>",
    style: {
      classes: 'ui-tooltip-rounded ui-tooltip-shadow ui-tooltip-dark ui-tooltip-satisfaction'
    },
    position: {
      my: 'top right',
      at: 'bottom left'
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

  // Click handler for closing the consider design contest box
  $('#consider-contest #close').click(function(ev) {
    ev.preventDefault();
    $('#consider-contest').hide('fast');
  });

  setRequired();

  $('textarea').autoResize();

  $('#countryCode').autoFill( {callChange: true} );
  $('#city').autoFill( {type : 'city'} );
});
