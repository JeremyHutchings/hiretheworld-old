var ajax_running = false;

function updateView( data ) {
  if( data.file ) {
    fileAdder(data);
  }
  if( data.job ) {
    $('h2.total').html('Total: ' + data.job.total);
    $('.tax').html('Tax: ' + data.job.tax + '<br />');

    if(getTotalCreditCardCharge)
    {
      $('label[for="agree"] span.total').html(data.job.total);
    }
  }
  if( data.user ) {
    $('.existing-credits').html('Existing Credits: ' + data.user.existing_credits );
  }
}

// Set getTotalCreditCardCharge to true since we handle the update in updateView
function getTotalCreditCardCharge()
{
  saveJob();
}

// This function saves the job posting
// if we are past the first step or
// if there exists text for at least one required field
function saveJob( params ) {
  var url = $('#job-form').attr('action');
  var save = false;

  if( $('input[name="step"]').val() > 1 )
  {
    save = true;
  }
  else if( ($('input[name="step"]').val() == 1 || $('input[name="step"]').length == 0) && $.trim( $('input[name="title"]').val() ) == '')
  {
    if(typeof params != 'undefined' && typeof params.showLoader != 'undefined' && params.showLoader)
    {
      $('input[name="title"]').valid();
      // setTimeout(0) is needed to delay it just enough for the $() selector to not return null
      setTimeout(function()
      {
        var top = $(':input.notok:first').offset().top;
        $('html,body').animate({scrollTop:top-20}, 'fast');
      }, 0);
    }
    save = false
  }
  else
  {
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

    if( $('#workload_unlimited').attr('checked') )
    {
      $('input[name="workload"]').val(0);
    }

    // save disabled attribute
    ($(':input[disabled]')).each(function() {
      $(this).data('old-disabled', $(this).attr('disabled'));
    });

    $('form#job-form').append($('<input type="hidden" name="jscheck" />').val('something'));
    $('#job-form').ajaxSubmit({
      url : url,
      dataType: 'json',
      success: function( data ){
        if( data.response === true ) {
          updateView( data );

          // only one file input per page
          $('input[type="file"').replaceWith( $('input[type="file"]').clone(true) );

          if (onSuccess) {
            onSuccess();
          }

          // restore disabled
          ($(':input')).each(function() {
            var old_disabled = $(this).data('old-disabled');
            if (old_disabled)
            {
              $(this).attr('disabled', old_disabled);
            }
          });

        }
        else {
          $.fallr('show', {
            content: 'Uh uh. Something went wrong. If you refresh this page, things may start working again. Sorry !'
          });
        }

        if( showLoader ) $.modal.close();
        ajax_running = false;
        $('input[name="jscheck"]').remove();
      },
      error: function(er) {
        if( showLoader ) $.modal.close();
        ajax_running = false;
        $('input[name="jscheck"]').remove();
      }
    });
  }
}

Number.prototype.formatMoney = function(decPlaces, thouSeparator, decSeparator) {
  var n = this,
  decPlaces = isNaN(decPlaces = Math.abs(decPlaces)) ? 2 : decPlaces,
  decSeparator = decSeparator == undefined ? "." : decSeparator,
  thouSeparator = thouSeparator == undefined ? "" : thouSeparator,
  sign = n < 0 ? "-" : "",
  i = parseInt(n = Math.abs(+n || 0).toFixed(decPlaces)) + "",
  j = (j = i.length) > 3 ? j % 3 : 0;
  return sign + (j ? i.substr(0, j) + thouSeparator : "") + i.substr(j).replace(/(\d{3})(?=\d)/g, "$1" + thouSeparator) + (decPlaces ? decSeparator + Math.abs(n - i).toFixed(decPlaces).slice(2) : "");
};

function setBudgetSliderText (amount) {
  if (amount != 'NULL') {
    // console.log($('#choose_job_type').val());
    if ($('#choose_job_type').val() === 'h') {
      $('#job-amount').html('up to <span>$</span>' + amount.formatMoney(0, ',', '.') + ' /hr');
    } else {
      $('#job-amount').html('up to <span>$</span>' + amount.formatMoney(0, ',', '.'));
    }
  } else {
    $('#job-amount').html('I\'m flexible');
  };
}

$(function() {

  setRequired();

  $(".has_counter").each( function() {
      $(this).charCount({
        allowed: $(this).attr('maxlength'),
        warning: $(this).attr('maxlength') * 0.2,
        counterText: ''
      });
    }
  );

  var valMapFixed  = [10,20,50,100,200,300,400,500,750,1000,2000,3000,4000,5000,6000,7000,8000,9000,10000,'NULL'];
  var valMapHourly = [5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,25,30,35,40,45,50,55,60,65,70,75,80,85,90,95,100,'NULL'];
  var valMap = valMapFixed;
  // initial values for each slider
  var hourlySliderVal = valMapHourly.length - 1;
  var fixedSliderVal = valMapFixed.length - 1;

  $("#slider").slider({
    max: valMap.length - 1,
    value: valMap.length,
    min: 0,
    range: 'min',
    slide: function(event, ui) {
      setBudgetSliderText(valMap[ui.value]);
    }
  });
  // setBudgetSliderText(valMap[$('#slider').slider('value')]);
  // $('#slider').slider('option', 'value', hourlySliderVal);

  $('#choose_job_type').change(function(ev) {
    switch ($('#choose_job_type').val()) {
      case 'f': // Change to Fixed
        // console.log('setting fixed');
        hourlySliderVal = $('#slider').slider('value');

        valMap = valMapFixed;
        $('#slider').slider('option', 'min', 0);
        $('#slider').slider('option', 'max', valMap.length - 1);
        $('#slider').slider('option', 'value', fixedSliderVal);

        $('#fixed_budget_hint').show();
        $('#hourly_budget_hint').hide();
        break;
      case 'h': // Change to Hourly
      default:
        // console.log('setting hourly');
        fixedSliderVal = $('#slider').slider('value');

        valMap = valMapHourly;
        $('#slider').slider('option', 'min', 0);
        $('#slider').slider('option', 'max', valMap.length - 1);
        $('#slider').slider('option', 'value', hourlySliderVal);

        $('#fixed_budget_hint').hide();
        $('#hourly_budget_hint').show();
        break;
    }
    // console.log(valMap);
    // console.log(hourlySliderVal);
    // console.log(fixedSliderVal);
    // console.log(valMap[$('#slider').slider('value')]);
    setBudgetSliderText(valMap[$('#slider').slider('value')]);
  });

  $('form#job-form').validate({
    rules: {
      budget_general: {
        currencyMin: function(element) {
          var job_type = $('#choose_job_type').val();
          return (job_type == 'f') ? 10 : 5;
        },
        currencyMax: 50000
      },
      interval: {
        min: 1,
        max: 1000
      },
      workload: {
        min: 1,
        max: 168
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
      },
      hourly_rate: {
        min: 5,
        max: 1000
      },
      fixed_budget: {
        min: 10,
        max: 50000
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
      },
      hourly_rate: {
        min: 'Hourly projects must start from at least $5/hour - however, our freelance community <em>may</em> bid lower when they apply for your project.',
        max: 'Too High!'
      },
      fixed_budget: {
        min: 'Fixed budget projects must start from at least $10 - however, our freelance community <em>may</em> bid lower when they apply for your project.',
        max: 'Whoah! 50K max, or call us.'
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
        case 'expMonth' :
        case 'expYear' :
        {
          feedbackPlacement(error, $('select[name=expYear]'));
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

  // set up validation on the job form
  $('#job-form').validate();

  $('#skills').chosen({add_new_options: true}).change( function()
  {
    saveJob();
  });

  // Select "limtited" workload if not selected
  $('input[name="workload"]').keyup(function()
  {
    $(this).siblings('#workload_limited').attr('checked', true);
  });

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

      url = $('#base_url').val()+'freelance/jobs/categorySkills/'+category_id+'/';
      $.getJSON(url,function(data) {
        if(data.length)
        {
          // Rebuild the skills list
          var added = new Array();
          var selected = $('#skills').val() || new Array();
          var job_skills = JSON.parse($('input[name="job_skills"]').val());

          $('#skills').html('');
          $.each(data, function(index, skill)
          {
            if( $.inArray(skill.name, added) <= -1 )
            {
              var is_selected = ($.inArray(skill.name, selected) > -1) ? 'selected="selected"' : '';
              $('#skills').append('<option ' + is_selected + '>' + skill.name + '</option>');
              added.push(skill.name);
            }
          });

          // add any new skills we have
          $.each(job_skills, function(index, skill)
          {
            if( $.inArray(skill, added) <= -1 )
            {
              $('#skills').append('<option selected="selected" >' + skill + '</option>');
            }
          });

          // Notify chosen we have updated
          $('#skills').trigger('liszt:updated');
        }
      });
    } else {
    }
  });

  $('select[name="category_id"]').change();

  // hiding advanced options and making it toggle on click
  $('#advanced_options_toggle').click(function(ev) {
    ev.preventDefault();
    $('#advanced_options').toggle();
    $('#advanced_options').parent().next('hr').toggle();
    // TODO add triangle, animate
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

  // $('#choose_job_type').change(function(ev) {
  //   if ( $('#budget_general').is(':visible') ) {
  //     $('#budget_general').valid();
  //   }
  // });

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
  $('input:not(.nosave, :hidden), textarea:not(.nosave, :hidden), select:not(.nosave, :hidden)', '#job-form').live('change', function(ev) {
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
        $('#autobilling-container').show();
        break;
      case 'f':
        element = $('div.fixed');
        list_element = $('li.fixed');
        pricing_text = 'total budget?';
        $('#autobilling-container').hide();
        break;
      case 'p':
        element = $('div.per_unit');
        list_element = $('li.per_unit');
        pricing_text = 'per-unit price?';
        $('#autobilling-container').hide();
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

    setRequired();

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

    $('#ajax-loader').modal({close:false, maxHeight:70, maxWidth:120});
    if( $('#job-form').valid() )
    {
      $('#job-form').ajaxSubmit(
      {
        url: registration_url,
        dataType: 'json',
        success: function(data)
        {
          if( data.response === true )
          {
            $('#job-form').get(0).setAttribute('action', payment_url);
            $('#job-form').submit();
          }
          else
          {
            $.modal.close();
          }
        },
        error: function()
        {
          $.modal.close();
        }
      });
    }
    else {
      $.modal.close();
    }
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

  // Event handler for clicking on the save function
  $('a.save').click(function(ev){
    ev.preventDefault();
    saveJob({
      onSuccess: function(){
        $.fallr('show', { content: "Your project posting has been saved. You can continue editing it, at any time, by accessing your HiretheWorld account." } );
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

  // Click handler for closing the consider design contest box
  $('#consider-contest #close').click(function(ev) {
    ev.preventDefault();
    $('#consider-contest').hide('fast');
  });

  $('textarea').autoResize();

});
