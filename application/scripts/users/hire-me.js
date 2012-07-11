function addEmailtoPaymentForm(email) {
  var email_input = $('<input type="hidden" name="email" value="'+email+'" />');
  $('#payment-form').append( email_input );
  $('div.user-form').remove();
}

function registerUserAJAX()
{

  if($('input[name=existing_user]:checked').val() == 'login') {
    $('div.login-form form').submit();
  }
  else {
    var registration_url = $('#base_url').val() + 'ajax/autoRegister/';
    $('#registration-form').ajaxSubmit(
    {
      url: registration_url,
      dataType: 'json',
      success: function(data)
      {
        if( data.response === true )
        {
          var email = $('input[name="email"]', '#registration-form').val();
          $('div.user-form').trigger('reg-success', [email]);
        }
        else
        {
          $.modal.close();
          if(data.message)
          {
            $.fallr('show', {
              content: data.message
            });
          }
        }
      },
      error: function()
      {
        $.modal.close();
      }
    });
  }
}

function saveProjectAJAX()
{
  $('#ajax-loader').modal({close:false, maxHeight:70, maxWidth:120});
  //register/save user if login form is there or registration form is there and it is a free job or it is a paid job and the different account checkbox is checked
  if($('div.login-form').length > 0 || ($('div.registration-form').children().length > 0 && ($(":radio[value=7]").is(':checked') || $('#different_billing').is(':checked'))))
  {
    registerUserAJAX();
    return;
  }
  
  $('form#job-form').append($('<input type="hidden" name="jscheck" />').val('something'));
  $('#job-form').ajaxSubmit(
  {
    dataType: 'json',
    success: function(data)
    {
      $('input[name="jscheck"]').remove();
      if( data.response === true )
      {
        payForProjectAJAX(data.id);
      }
      else
      {
        $.modal.close();
      }
    },
    error: function()
    {
      $.modal.close();
      $('input[name="jscheck"]').remove();
    }
  });
}

function payForProjectAJAX(id)
{
  // Make sure the phone number is built properly
  $('#payment-form input[name="area_code"').change();
  var url = $('#base_url').val() + 'freelance/jobs/pay/' + id + '/true';
  $('#payment-form').ajaxSubmit(
  {
    dataType: 'json',
    url: url,
    success: function(data)
    {
      if( data.response === true  && data.rejected === false)
      {
        inviteContractorAJAX(id);
      }
      else if(data.rejected === true)
      {
        $.modal.close();
        $.fallr('show', {
          icon    : 'error',
          position: 'center',
          width   : '350px',
          content : 'Sorry, your card was not accepted. You may try again. If you encounter an error again, please contact us via phone (1-888-771-9675) or email (support@hiretheworld.com).',
          buttons : { 'close' : { text : 'Close' } }
        });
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

function inviteContractorAJAX(id)
{
  var candidate_id = $('input[name="user_id"]').val();
  var url = $('#base_url').val() + 'freelance/jobs/invite/' + candidate_id + '/' + id + '/';
  $.getJSON(url, function(data) {
    if( data === true ) {
      window.location = $('#base_url').val()+'freelance/jobs/applicants/'+id;
    }
  });
}

$(function()
{

  // Set up success events for registration and login
  $('div.user-form').bind('reg-success', function( ev, email) {
    addEmailtoPaymentForm(email);
    saveProjectAJAX();
  });

  $('div.login-form').bind('login-success', function(ev, email) {
    window.location.reload();
  });

  // Override new credit card getTotalCreditCardCharge function to prevent us from using the one in freelance/create.js
  getTotalCreditCardCharge = null;

  $('div.registration-form .different_billing').hide();

  $('form#registration-form').validate(registrationValidator);
  hideDifferentBilling = true;
  validateNewCreditCardForm($('form#payment-form'));

  $('input[name=existing_user]').live('change', function() {
    if($(this).val() == 'login')
    {
      $('div.login-form').parent().slideDown();
      $('form#registration-form').parent().slideUp();
      $('#job-info').slideUp();
    }
    else
    {
      $('div.login-form').parent().slideUp();
      $('form#registration-form').parent().slideDown();
      $('#job-info').slideDown();
    }
  })

  $('input[name=budget_type]').live('change', function()
  {
    $('input[name=budget_type_id]').val($(this).val());

    if($(this).val() == '7') // ID = 7 means free job
    {
      $('div#payment-methods').slideUp();
      $('div#total').slideUp();
      $('div.registration-form .add-credit-card-info').slideDown();
      $('div.different_billing').slideUp();
    }
    else // Paid jobs
    {
      $('div#payment-methods').slideDown();
      $('div#total').slideDown();
      if($('input[name=different_billing]:checked').length == 0)
      {
        $('div.registration-form .add-credit-card-info').slideUp();
      }
      $('div.different_billing').slideDown();
    }
  });

  $('#hire-me-submit').click( function(ev)
  {
    ev.preventDefault();

    var valid = true;
    if($('form#payment-form').length > 0)
    {
      valid = valid && $('form#payment-form').valid()
    }

    if($('div.login-form form').length > 0)
    {
      valid = valid && $('div.login-form form').valid()
    }

    if($('form#registration-form').length > 0)
    {
      valid = valid && $('form#registration-form').valid()
    }

    if( $('#job-form').valid() && valid)
    {
      $('#ajax-loader').modal({close:false, maxHeight:70, maxWidth:120});
      saveProjectAJAX();
    }
  });

  $('select[name=job_id]').live('change', function()
  {
    if($(this).val() == '0') // Start a new project option
    {
      $('#invite-box').slideUp();
      $('#post-a-job').slideDown();
    }
    else
    {
      $('#invite-box').slideDown();
      $('#post-a-job').slideUp();
    }
  });

  if($('select[name=job_id]').val() == '0') // Start a new project option
  {
    $('#invite-box').slideUp();
    $('#post-a-job').slideDown();
  }
})
