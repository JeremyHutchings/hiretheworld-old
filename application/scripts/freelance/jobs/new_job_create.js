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
    $('input[name="id"]').val(data.id);
  }
  if( data.user ) {
    $('.existing-credits').html('Existing Credits: ' + data.user.existing_credits );
  }
  if(data.job.skills)
  {
    $('input[name="job_skills"]').val(JSON.stringify(data.job.skills));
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

    $('form#job-form').append($('<input type="hidden" name="jscheck" />').val('something'));
    $('#job-form').ajaxSubmit({
      url : url,
      dataType: 'json',
      success: function( data ){
        if( data.response === true ) {
          updateView( data );

          // only one file input per page
          $('input[type="file"').replaceWith( $('input[type="file"]').clone(true) );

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
            content: 'Uh uh. Something went wrong. If you refresh this page, things may start working again. Sorry!'
          });
        }

        if( showLoader ) $.modal.close();
        ajax_running = false;
        $('input[name="jscheck"]').remove();

        if (onSuccess && data.response === true)
        {
          onSuccess(data.id);
        }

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

function updateBudgetSlider (amount) {
  var is_flexible = false;
  if (amount != 'NULL') {
    if ($('#choose_job_type').val() === 'h') {
      $('#job-amount').html('up to <span>$</span>' + amount.formatMoney(0, ',', '.') + ' /hr');
    } else {
      $('#job-amount').html('up to <span>$</span>' + amount.formatMoney(0, ',', '.'));
    }
  } else {
    $('#job-amount').html('I\'m flexible');
    is_flexible = true;
  };

  if( is_flexible )
    $('input[name="flexible"]').val('y');
  else
    $('input[name="flexible"]').val('n');

  $('input[name=budget]').val(amount);
}

$(function() {
  setRequired();

  // Don't use the placeholder plugin on password inputs since it will cause issues with validation messages
  $('input[type!="password"], textarea').placeholder();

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
  var hourlySliderVal = ($('input[name="budget"]').val().length > 0 ? valMap.indexOf(Number($('input[name="budget"]').val())) : valMapHourly.length -1);
  var fixedSliderVal = ($('input[name="budget"]').val().length > 0 ? valMap.indexOf(Number($('input[name="budget"]').val())) : valMapFixed.length -1);
  var first_load = true;

  $("#slider").slider({
    max: valMap.length - 1,
    value: ($('input[name="budget"]').val().length > 0 ? valMap.indexOf(Number($('input[name="budget"]').val())) : valMap.length),
    min: 0,
    range: 'min',
    slide: function(event, ui) {
      updateBudgetSlider(valMap[ui.value]);
    },
    change: function() {
      saveJob();
      if(!first_load) {
        if(typeof _kmq != "undefined") {
          _kmq.push(['record', 'New P2H moved budget slider']);
        }
      }
      first_load = false;
    }
  });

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
    updateBudgetSlider(valMap[$('#slider').slider('value')]);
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
        case 'skills[]':
          feedbackPlacement(error, $('#skills_chzn'), undefined, {original_element: element});
          break;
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
    $('#skills').valid();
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

    if (category_id) {
      url = $('#base_url').val()+'freelance/jobs/categorySkills/'+category_id+'/';
      $.getJSON(url,function(data) {
        if(data.length)
        {
          // Rebuild the skills list
          var added = new Array();
          var job_skills = JSON.parse($('input[name="job_skills"]').val());

          $('#skills').html('');
          $.each(data, function(index, skill)
          {
            if( $.inArray(skill.name, added) <= -1 )
            {
              var is_selected = ($.inArray(skill.name, job_skills) > -1) ? 'selected="selected"' : '';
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

  // checking search engine box autoselects public radio button
  $('#no_search').click(function(ev) {
    if( $(this).is(':checked') ) {
      $('#public').click();
    }
  });

  // selecting private unchecks search engine box
  $('#private').click(function(ev) {
    $('#no_search').removeAttr('checked');
    if($('#private').attr('checked'))
    {
      $('#9').addClass('disabled');
      $('#9').attr('disabled', 'disabled');
      $('#private-highlighted-message').slideDown();
    }
    else
    {
      $('#9').removeClass('disabled');
      $('#9').removeAttr('disabled');
      $('#private-highlighted-message').slideUp();
      replaceDummyButtons();
    }
  });

  // setting up the page by initiating a dummy category dropdown change
  $('select[name="category_id"]').change();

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
    if(!$(this).parent().hasClass('search-field')) {
      saveJob();
    }
  });

  $('select[id="choose_job_type"]').change();


  // event handler for picking a budget type for a job posting
  $('div.features a.action').click(function(ev) {
    ev.preventDefault();
    $('input[name="budget_type_id"]').val( $(this).attr('id') );
    if($(this).hasClass("disabled"))
    {
      return;
    }

    if( $('#job-form').valid() ) {
      saveJob({
        onSuccess: function(job_id)
        {
          if($('#logged-in').val() == 'true')
          {
            window.location = $('#base_url').val()+'freelance/jobs/new_job_account_information/'+job_id+'/';
          }
          else
          {
            $("#signup-form").modal(
            {
              onShow: function (dialog)
              {
                $('#signup-form-form').validate(
                {
                  rules:
                  {
                    email_address:
                    {
                      required: true,
                      remote: $('#base_url').val() + 'validate/unique/email_address/current_user'
                    },
                    confirm_password: {
                      equalTo: $('#signup-form-form input[name="password"]')
                    }
                  }
                });
              },
              onClose: function()
              {
                $.modal.close();
                replaceDummyButtons();
              }
            });
          }
        },
        showLoader: true,
        forced: true
      });
    }
  });

  // event handler for post My Job button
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

  $("a.login-link").live("click", function(ev)
  {
    $.modal.close();
    $("#login-form").modal(
    {
      onShow: function()
      {
        $('#login-form-form').validate();
      }
    });
    ev.preventDefault();
  });

  $("a.signup-link").live("click", function(ev)
  {
    $.modal.close();
    $("#signup-form").modal( {
      onShow: function()
      {

        $('#signup-form-form').validate(
        {
          rules:
          {
            email_address:
            {
              required: true,
              remote: $('#base_url').val() + 'validate/unique/email_address/current_user'
            },
            confirm_password: {
              equalTo: $('#signup-form-form input[name="password"]')
            }
          }
        });
      }
    });

    ev.preventDefault();
  });

  $('#signup-form-form').live('submit', function(ev)
  {
    ev.preventDefault();
    $('#ajax-loader').show();
    if(!$('#signup-form-form').valid())
    {
      $('#ajax-loader').hide();
      return;
    }

    if($('#signup-form-form input[name=email_address]').val().length > 0 && $('#signup-form-form input[name=password]').val().length > 0 && $('#signup-form-form input[name=confirm_password]').val().length > 0)
    {
      $('#signup-form-form').ajaxSubmit({
        dataType: 'json',
        type: 'POST',
        success: function(data)
        {
          if(data.response)
          {
            window.location = $('#base_url').val() + 'freelance/jobs/new_job_account_information/' + $('input[name="id"]').val();
          }
          else
          {
            $('#signup-error').addClass('error').html(data.message).slideDown(100);
          }
          $('#ajax-loader').hide();
        },
        error: function(data)
        {
          $('#signup-error').addClass('error').html(data.message).slideDown(100);
          $('#ajax-loader').hide();
        }
      });
    }
  });

  $('#login-form-form').live('submit', function(ev)
  {
    ev.preventDefault();
    if(!$('#login-form-form').valid())
    {
      return;
    }

    if($('#login-form-form input[name=user_name]').val().length > 0 && $('#login-form-form input[name=password]').val().length > 0 )
    {
      $('#login-error').slideUp(100);
      $('#login-form-form').ajaxSubmit({
        dataType: 'json',
        url: $('#base_url').val() + 'users/processLogin/false/true/',
        type: 'POST',
        success: function(data)
        {
          if(data.success)
          {
            window.location = $('#base_url').val() + 'freelance/jobs/new_job_account_information/' + $('input[name="id"]').val();
          }
          else
          {
            $('#login-error').addClass('error').html("Invalid Username or Password").slideDown(100);
          }

        },
        error: function(data)
        {
          $('#login-error').addClass('error').html("Invalid Username or Password").slideDown(100);
        },
      });
    }
  });

  // Focus the first field
  $("input:visible:first").focus();

  // Do we have placeholders on inputs If not, add labels to the forms with password fields
  var inputSupported = 'placeholder' in document.createElement('input');
  if(!inputSupported)
  {
    $('.placeholder-labels').slideDown();
  }

  //kissmetrics events
  if(typeof _kmq != "undefined") {
    _kmq.push(['record', 'New P2H first page']);

    $('#title').change(function (ev) {
      _kmq.push(['record', 'New P2H changed title']);
    });

    $('#description').change(function (ev) {
      _kmq.push(['record', 'New P2H changed description']);
    });

    $('#private').change(function (ev) {
      _kmq.push(['record', 'New P2H changed private']);
    });

    $('#skills').change(function (ev) {
      _kmq.push(['record', 'New P2H changed skills']);
    });

    $('#7').click(function (ev) {
      _kmq.push(['record', 'New P2H clicked basic project']);
    });

    $('#8').click(function (ev) {
      _kmq.push(['record', 'New P2H clicked verified project']);
    });

    $('#9').click(function (ev) {
      _kmq.push(['record', 'New P2H clicked highlighted project']);
    });

    if($('#fallr-overlay').is(':visible')) {
      if($('#fallr strong').text() == "We've saved the last project description you were working on. Would you like to continue editing it?") {
        _kmq.push(['record', 'New P2H save fallr shown']);
      }
    }

    $('#fallr-button-yes').on('click', function (ev) {
      if($(this).text() == 'YES, that\'s awesome!') {
        _kmq.push(['record', 'New P2H save fallr yes']);
      }
    });

    $('#fallr-button-no').on('click', function (ev) {
      if($(this).text() == 'No thanks!') {
        _kmq.push(['record', 'New P2H save fallr no']);
      }
    });

    $('#choose_job_type').change(function(ev) {
      _kmq.push(['record', 'New P2H changed job type']);
    });

    $('select[name="category_id"]').change(function(ev) {
      _kmq.push(['record', 'New P2H changed category']);
    });
  }

});
