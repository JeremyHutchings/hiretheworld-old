var popup = null,
  closedTimer = null
  statusTimer = null,
  import_id = null,
  importer = null,
  abort = false,
  state = null,
  processing = false,
  emailInfo = $('.email-info').parent().html();

//called by cloudsponge api after applet imports contacts from outlook/address book
function afterImport() {}

//cleans up variables and popups after a contact import/emails sent
function cleanUp() {
  $.fallr('hide');
  if (popup && !popup.closed) {
    popup.close();
  }
  clearInterval(closedTimer);
  clearInterval(statusTimer);
  popup = null;
  closedTimer = null;
  statusTimer = null;
  import_id = null;
  importer = null;
  state = null;
  processing = false;
}

//aborts an import from cloudsponge
function abortImport() {
  abort = true;
  if (importer) {
    importer.abort();
  }
  $('.share .right-side').html(emailInfo);
  cleanUp();
}

/**
* checks if the oauth popup is still open, if closed, attempts to detect if it was closed automatically or by the user
* if closed by the user, aborts the import
**/
function checkPopup() {
  if (!popup || popup.closed) {
    popup = null;
    clearInterval(closedTimer);
    closedTimer = null;
    statusTimer = setInterval(checkStatus, 3000);
  }
}

//Checks status of cloudsponge import and aborts if still initializing
function checkStatus() {
  if (state === null || state === 'initializing') {
    abortImport();
  }
}

//attempts to get contacts from cloudsponge, repeatedly polls their server until contacts are retrieved or an error happens
function getContacts() {
  if (!abort) {
    $.getJSON($('#base_url').val() + 'referrals/getImportStatus/' + import_id + '/', function (data) {
      if (data.state !== 'no import id' && data.state !== 'no update') {
        state = data.state;
      }
      if (data.state === 'complete' || data.state === 'error') {
        importer = $.ajax({url: $('#base_url').val() + 'referrals/getContacts/' + import_id + '/', success: function (data) {
          $('.share .right-side').html(data);
          cleanUp();
          checkSelected();
        }
                    });
      } else {
        setTimeout(getContacts, 2000);
      }
    });
  }
}

//checks the if emails are selected and enables/disables the send email button
function checkSelected() {
  var checked = false;
  if($('.send-emails').hasClass('over-limit')) {
    checked = false;
  } else {
    $('input[name = "email\\[\\]"]').each(function () {
      if ($(this).is(':checked')) {
        checked = true;
        return false;
      }
    });
  }
  if (checked) {
    $('.send-emails').removeClass('disabled');
  } else {
    $('.send-emails').addClass('disabled');
  }
}

//processes a manual email list and removes ones that are invalid
function processEmails(input) {
  for (var i in input) {
    if (input[i].length > 0) {
      $('.manual-email-list .email-loader').show();
      $.getJSON($('#base_url').val() + 'referrals/validateReferralEmail/?email='+input[i], function (data) {
        $('.manual-email-list .email-loader').hide();
        if (data.success !== true) {
          $('.error-box').html(data.message);
        } else {
          var emailFound = false;
          $('input[name = "email\\[\\]"]').each(function(e) {
            if($(this).val().toLowerCase() === data.email.toLowerCase()){
              emailFound = true;
              return false;
            }
          });
          if(emailFound) {
            $('.error-box').html('You have already entered '+data.email+'!');
          } else {
            $('.error-box').html('&nbsp;');
            $('.manual-email-list .email-loader').before('<a href="#" class="manual-email action silver tiny"><input type="checkbox" name="email[]" value="'+data.email+'" checked="checked" id="'+data.email+'"><span class="icon-delete-small"><label for="'+data.email+'">'+data.email+'</label></span></a>');
            checkSelected();
          }
        }
      });
    }
  }
}

$(function () {

  $(".collapse").collapse({
    toggle: false
  });

  //the login function for aol/plaxo
  var login = function () {
      var user = $(this).children('form').children('input[type="text"]').val(),
        pass = $(this).children('form').children('input[type="password"]').val(),
        url = $(this).children('form').attr('action');
      if (user.length < 1 || pass.length < 1) {
        alert('Invalid!\nPlease fill all required forms');
      } else {
        $.post(url, { username: user, password: pass }, function (data) {
          var result = $.parseJSON(data);
          import_id = result['import'];

          $.fallr('hide', function () {
            $.fallr('show', {
              content     : 'Importing Contacts...<br/><br/><img src="' + $('#base_url').val() + 'application/images/invite-your-friends/ajax-loader.gif' + '" alt="" class="invite-loader"/>',
              width       : 300 + 100, // 100 = padding width
              position: 'center',
              icon        : 'chat',
              buttons     : {
                button1 : {text: 'Cancel', onclick: function () {
                  abortImport();
                }
                  }
              }
            });
          });
          abort = false;
          setTimeout("getContacts()", 2000);
        });
      }
    };

  //opens consent/login window when an email provider is clicked and starts the import process
  $('.email-provider').click(function (ev) {
    if(processing) {
      return false;
    }
    ev.preventDefault();
    cleanUp();
    processing = true;
    if ($(this).attr('id') === 'gmail' || $(this).attr('id') === 'yahoo' || $(this).attr('id') === 'windowslive') {
      popup = window.open('', "login", 'height=500,width=900,location=no,menubar=no,resizable=no,status=no,toolbar=no');
      popup.document.body.innerHTML = 'Loading, please wait ...';
    }
    $('.share .right-side').html('<h2>Preparing to import your contacts</h2>');
    if ($(this).attr('id') === 'aol' || $(this).attr('id') === 'plaxo') {
      $.fallr('show', {
        icon        : 'secure',
        width       : '320px',
        position: 'center',
        content     : '<img src="' + $('#base_url').val() + 'application/images/invite-your-friends/' + $(this).attr('id') + '.png" alt="' + $(this).attr('id') + '"/><br/><br/>'
                    + '<form action="' + $('#base_url').val() + 'referrals/requestContacts/' + $(this).attr('id') + '">'
                    +     '<input placeholder="Email" type="text"/' + '>'
                    +     '<input placeholder="Password" type="password"/' + '>'
                    + '</form>'
                    + '*HiretheWorld does not store your password.',
        buttons : {
          button1 : {text: 'Submit', onclick: login},
          button2 : {text: 'Cancel', onclick: function () {
            cleanUp();
            $('.share .right-side').html(emailInfo);
          }
              }
        }
      });
    } else {
      $.fallr('show', {
        content     : 'Importing Contacts...<br/>You may need to disable your pop-up blocker.<br/><br/><img src="' + $('#base_url').val() + 'application/images/invite-your-friends/ajax-loader.gif' + '" alt="" class="invite-loader"/>',
        width       : 300 + 100, // 100 = padding width
        position: 'center',
        icon        : 'chat',
        buttons     : {
          button1 : {text: 'Cancel', onclick: function () {
            abortImport();
          }
              }
        }
      });
      $('#fallr-button-button1').hide();
      $.getJSON($('#base_url').val() + 'referrals/requestContacts/' + $(this).attr('id') + '/', function (data) {
        $('#fallr-button-button1').show();
        import_id = data['import'];
        if (data.applet) {
          var decoded = $("<div/>").html(data.applet).text();
          $('.share .right-side h2').append(decoded);
        } else {
          popup.location = data.url;
          popup.focus();
          closedTimer = setInterval(checkPopup, 500);
        }
        abort = false;
        setTimeout("getContacts()", 2000);
      });
    }
  });

  //opens the manual email invite page
  $('#manual').click(function (ev) {
    ev.preventDefault();
    $('.share .right-side').load($('#base_url').val() + 'referrals/manualReferral/');
  });

  /*
  * detects when a user inputs something into the manual email input and parses it when the users presses space or comma
  * or when there is more than one item.
  */
  $('.manual-email-list .email-list-box').live('keyup', function (ev) {
    var input = $(this).val().substr(0, $(this).val().length).split(/[\s,]+/);
    if (input.length > 1 || ev.which === 32 || ev.which === 188 || ev.which === 13) { //if more than one word entered or space or comma is typed
      processEmails(input);
      $(this).val('');
    }
    checkSelected();
  });

  //Deletes the last item added when the user presses backspace in an empty input
  $('.manual-email-list .email-list-box').live('keydown', function (ev) {
    if ($(this).val().length === 0 && ev.which === 8) { //if the input is empty and backspace is pressed
      $('.manual-email-list .email-loader').prev('.manual-email').remove();
    }
  });

  //detects when a user inputs something into the manual email input and parses it if the user does not end with a space or comma
  $('.manual-email-list .email-list-box').live('change', function (ev) {
    var input = $(this).val().substr(0, $(this).val().length).split(/[\s,]+/);
    if (input.length > 0) {
      processEmails(input);
      $(this).val('');
    }
    checkSelected();
  });

  //attempts to send out referrals to the selected emails, prints a message if it fails
  $('.send-emails').live('click', function (ev) {
    ev.preventDefault();
    if (!$(this).hasClass('disabled')) {
      var form = $(this).parents('form.referral-form');
      $.fallr('show', {
        content     : 'Sending emails...<br/>Do not close this window.<br/><br/><img src="' + $('#base_url').val() + 'application/images/invite-your-friends/ajax-loader.gif' + '" alt="" class="invite-loader"/>',
        width       : 300 + 100, // 100 = padding width
        position: 'center',
        icon        : 'chat',
        buttons : {}
      });
      form.ajaxSubmit({
        dataType: 'json',
        success: function (data) {
          if (data.success === true) {
            $('.share .right-side').html('<h2>Congratulations! Your invitations are being sent. As soon as your friends begin working and hiring, you\'ll begin earning!</h2>');
            cleanUp();
          } else {
            if(data.error) {
              if(data.emailsSent > 0) {
                $('.share .right-side').html('<h2>'+data.emailsSent+' emails were sent.<br/>'+data.error+'</h2>');
              } else {
                $('.share .right-side').html('<h2>'+data.error+'</h2>');
              }
            } else{
              $('.share .right-side').html('<h2>There was an error, please try again.</h2>');
            }
            cleanUp();
          }
        },
        error: function () {
          $('.share .right-side').html('<h2>There was an error, please try again.</h2>');
          cleanUp();
        }
      });
    }
  });

  //enables/disables send email button if emails are selected/unselected, deletes manual emails if they are unselected
  $('input[name = "email\\[\\]"]').live('change', function () {
    checkSelected();
    if (!$(this).is(':checked')) {
      $(this).parent('.manual-email').remove();
    }
  });

  //fix for the above for firefox
  $('a.manual-email').live('click', function (ev) {
    ev.preventDefault();
    checkSelected();
    if (!$(this).children('input[name = "email\\[\\]"]').is(':checked')) {
      $(this).remove();
    }
  });

  //selects the input box if the users clicks anywhere on the manual email box
  $('.manual-email-list').live('click', function () {
    $('.manual-email-list .email-list-box').focus();
  });

  $('.share .btn-back .mail').click(function (ev) {
    ev.preventDefault();
    if($('.share .bottom').is(':hidden')) {
      $('.share .bottom').slideDown();
      $(this).closest('.btn-back').addClass('current');
    } else {
      $('.share .bottom').slideUp('fast', function(){
        $('.share .btn-back .mail').closest('.btn-back').removeClass('current');
      });
    }
  });

  $('.do-later').live('click', function (ev) {
    ev.preventDefault();
    $('.share .right-side').html(emailInfo);
    cleanUp();
  });

  $('.referral-form').live('submit', function (ev) {
    ev.preventDefault();
  });

  $('textarea.char-count').live('keydown', countChars);

  $('textarea.char-count').live('change', countChars);

  $('.facebook-share').click(function (ev){
    ev.preventDefault();
    var url = encodeURIComponent($('#referral_link').val());
    window.open('http://www.facebook.com/sharer.php?u='+url, "Share", 'height=500,width=900,location=no,scrollbars=no,menubar=no,resizable=no,status=no,toolbar=no');
    var param = { 'href' : url, 'state' : 'on'};
    captureClicks(param, 'fb');
  });

  $('.twitter-share').click(function (ev){
    ev.preventDefault();
    window.open('http://twitter.com/share?via=hiretheworld&url='+encodeURIComponent($('#short-link').val())+'&text='+encodeURIComponent('I\'m on HiretheWorld, and you should be too!'), "Share", 'height=500,width=900,location=no,scrollbars=no,menubar=no,resizable=no,status=no,toolbar=no');
    var param = { 'href' : encodeURIComponent($('#referral_link').val()), 'state' : 'on'};
    captureClicks(param, 'tw');
  });

// Selecting the type of ad banner.

  $('#ec-choose').click(function (ev){
    ev.preventDefault();
    ev.stopPropagation();
    $('#line').show();
    $('#empl-project').hide();
    $('#freelance').hide();
    $('#empl-contest').fadeIn('slow');
  });

  $('#ep-choose').click(function (ev){
    ev.preventDefault();
    ev.stopPropagation();
    $('#line').show();
    $('#empl-contest').hide();
    $('#freelance').hide();
    $('#empl-project').fadeIn('slow');
  });

  $('#fl-choose').click(function (ev){
    ev.preventDefault();
    ev.stopPropagation();
    $('#line').show();
    $('#empl-project').hide();
    $('#empl-contest').hide();
    $('#freelance').fadeIn('slow');
  });

  $('#title-1').click(function (ev){
    if ($('#pgraph-1').hasClass('in'))
    {
      $('#line').hide('slow');
      $('#empl-project').hide('slow');
      $('#empl-contest').hide('slow');
      $('#freelance').hide('slow');
    }
  });
});