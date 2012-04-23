var popup = null,
    timer = null,
    import_id = null,
    importer = null;

//cleans up variables and popups after a contact import/emails sent
function cleanUp() {
    $.fallr('hide');
    if (popup && !popup.closed) {
        popup.close();
    }
    clearInterval(timer);
    popup = null;
    timer = null;
    import_id = null;
    importer = null;
}

//aborts an import from cloudsponge
function abortImport() {
    if (importer) {
        importer.abort();
    }
    $('.share .right-side').html('<hr class="space" /><h2>Select your email provider</h2>');
    cleanUp();
}

/**
* checks if the oauth popup is still open, if closed, attempts to detect if it was closed automatically or by the user
* if closed by the user, aborts the import
**/
function checkPopup() {
    if (!popup || popup.closed) {
        popup = null;
        clearInterval(timer);
        timer = null;
        $.getJSON($('#base_url').val() + 'referrals/getImportStatus/' + import_id + '/', function (data) {
            if (data === null || data.state === 'initializing') {
                abortImport();
            }
        });
    }
}

//checks the if emails are selected and enables/disables the send email button
function checkSelected() {
    var checked = false;
    $('input[name = "email\\[\\]"]').each(function(e) {
          if ($(this).is(':checked')) {
                checked = true;
                return false;
          }
    });
    if (checked) {
        $('.send-emails').removeClass('disabled');
    } else {
        $('.send-emails').addClass('disabled');
    }
}

//processes a manual email list and removes ones that are invalid
function processEmails(input) {
    for(var i in input) {
        if(input[i].length > 0) {
            $('.manual-email-list .email-loader').show();
            $.getJSON($('#base_url').val() + 'referrals/validateReferralEmail/?email='+input[i], function (data) {
                $('.manual-email-list .email-loader').hide();
                if (data.success != true) {
                    $('.error-box').html(data.message);
                } else {
                    var emailFound = false;
                    $('input[name = "email\\[\\]"]').each(function(e) {
                      if($(this).val().toLowerCase() == data.email.toLowerCase()){
                        emailFound = true;
                        return false;
                      }
                    });
                    if(emailFound) {
                        $('.error-box').html('You have already entered '+data.email+'!');
                    } else {
                        $('.error-box').html('&nbsp;');
                        $('.manual-email-list .email-loader').before('<a href="#" class="manual-email action yellow tiny"><input type="checkbox" name="email[]" value="'+data.email+'" checked="checked" id="'+data.email+'"><span class="icon-delete-small"><label for="'+data.email+'">'+data.email+'</label></span></a>');
                        checkSelected();
                    }
                }
            });
        }
    }
}

$(function () {
    //the login function for aol/plaxo
    var login = function () {
            var user = $(this).children('form').children('input[type="text"]').val(),
                pass = $(this).children('form').children('input[type="password"]').val(),
                url = $(this).children('form').attr('action');
            if (user.length < 1 || pass.length < 1) {
                alert('Invalid!\nPlease fill all required forms');
            } else {
                $.post(url, { username: user, password: pass },
                    function (data) {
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
                        importer = $.ajax({url: $('#base_url').val() + 'referrals/getContacts/' + import_id + '/',
                                    success: function (data) {
                                $('.share .right-side').html(data);
                                cleanUp();
                                checkSelected();
                            }
                                  });
                    });
            }
        };

    //opens consent/login window when an email provider is clicked and starts the import process
    $('.email-provider').click(function (ev) {
        ev.preventDefault();
        cleanUp();
        if ($(this).attr('id') === 'gmail' || $(this).attr('id') === 'yahoo' || $(this).attr('id') === 'windowslive') {
            popup = window.open('', "login", 'height=500,width=900,location=no,menubar=no,resizable=no,status=no,toolbar=no');
            popup.document.body.innerHTML = 'Loading, please wait ...';
        }
        $('.share .right-side').html('<hr class="space" /><h2>Preparing to import your contacts</h2>');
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
                    timer = setInterval(checkPopup, 500);
                }
                importer = $.ajax({
                    url: $('#base_url').val() + 'referrals/getContacts/' + import_id+'/',
                    success: function (data) {
                        $('.share .right-side').html(data);
                        cleanUp();
                        checkSelected();
                    }
                });
            });
        }
    });

    //opens the manual email invite page
    $('#manual').click(function (ev) {
        ev.preventDefault();
        $('.share .right-side').load($('#base_url').val() + 'referrals/manualReferral/');
        $(".chzn-select").chosen();
    });

    /*
    * detects when a user inputs something into the manual email input and parses it when the users presses space or comma
    * or when there is more than one item.  Also deletes the last item added when the user presses backspace in an empty input
    */
    $('.manual-email-list .email-list-box').live('keyup', function (ev) {
        if($(this).val() === '' && ev.which === 8) { //if the input is empty and backspace is pressed
            $('.manual-email-list .email-loader').prev('.manual-email').remove();
        } else {
            var input = $(this).val().substr(0,$(this).val().length).split(/[\s,]+/);
            if (input.length > 1 || ev.which === 32 || ev.which === 188) { //if more than one word entered or space or comma is typed
                processEmails(input);
                $(this).val('');
            }
        }
        checkSelected();
    });

    //detects when a user inputs something into the manual email input and parses it if the user does not end with a space or comma
    $('.manual-email-list .email-list-box').live('change', function (ev){
        var input = $(this).val().substr(0,$(this).val().length).split(/[\s,]+/);
        if (input.length > 0) {
            processEmails(input);
            $(this).val('');
        }
        checkSelected();
    });

    //attempts to send out referrals to the selected emails, prints a message if it fails
    $('.send-emails').live('click', function (ev) {
        ev.preventDefault();
        if(!$(this).hasClass('disabled')) {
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
              success: function(data) {
                if(data.success == true) {
                    $('.share .right-side').html('<hr class="space" /><h2>Your referrals will be sent out shortly.</h2>');
                    cleanUp();
                } else {
                    $('.share .right-side').html('<hr class="space" /><h2>There was an error, please try again.</h2>');
                    cleanUp();
                }
              },
              error: function() {
                    $('.share .right-side').html('<hr class="space" /><h2>There was an error, please try again.</h2>');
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

    //changes tabs in the share box
    $('.share .btn-back a').click(function (ev) {
        ev.preventDefault();
        if (!$(this).parent().hasClass('current')) {
            var current = $(this).parent().siblings('.current');
            $(this).parent().addClass('current');
            current.removeClass('current');
            if ($(this).hasClass('mail')) {
                $('.share .side-table').hide();
                $('.share .side-table.email').show();
                $('.share .right-side').html($('.share .right-side-content.email').html());
            } else if ($(this).hasClass('facebook')) {
                $('.share .side-table').hide();
                $('.share .side-table.empty').show();
                $('.share .right-side').html($('.share .right-side-content.facebook').html());
            } else if ($(this).hasClass('tweet')) {
                $('.share .side-table').hide();
                $('.share .side-table.empty').show();
                $('.share .right-side').html($('.share .right-side-content.tweet').html());
            }
        }
    });
});