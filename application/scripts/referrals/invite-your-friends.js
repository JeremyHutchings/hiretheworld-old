var popup = null,
    timer = null,
    import_id = null,
    importer = null;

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

function abortImport() {
    if (importer) {
        importer.abort();
    }
    $('.share .right-side').html('<hr class="space" /><h2>Select your email provider</h2>');
    cleanUp();
}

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

$(function () {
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
            var cancel = false;
            $.fallr('show', {
                content     : 'Importing Contacts...<br/>You may need to disable your pop-up blocker.<br/><br/><img src="' + $('#base_url').val() + 'application/images/invite-your-friends/ajax-loader.gif' + '" alt="" class="invite-loader"/>',
                width       : 300 + 100, // 100 = padding width
                position: 'center',
                icon        : 'chat',
                buttons     : {
                    button1 : {text: 'Cancel', onclick: function () {
                        if (cancel) {
                            abortImport();
                        }
                    }
                        }
                }
            });
            $('#fallr-button-button1').hide();
            $.getJSON($('#base_url').val() + 'referrals/requestContacts/' + $(this).attr('id') + '/', function (data) {
                cancel = true;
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

    $('#manual').click(function (ev) {
        ev.preventDefault();
        $('.share .right-side').load($('#base_url').val() + 'referrals/manualReferral/');
        $(".chzn-select").chosen();
    });

    $('.manual-email-list .email-list-box').live('keyup', function (ev) {
        if($(this).val() === '' && ev.which === 8) {
            $(this).prev('.manual-email').remove();
        } else {
            var input = $(this).val().substr(0,$(this).val().length).split(/[\s,]+/);
            if (input.length > 1 || ev.which === 32 || ev.which === 188) {
                for(var i in input) {
                    if(input[i].length > 0) {
                        $.getJSON($('#base_url').val() + 'referrals/validateReferralEmail?email='+input[i], function (data) {
                            console.log(data);
                            if (data.success != true) {
                                $('.manual-email-list .error-box').html(data.message);
                                removeEmails.push(data.email);
                            } else {
                                $('.manual-email-list .error-box').html('&nbsp;');
                                $('.manual-email-list .email-list-box').before('<span class="manual-email"><input type="checkbox" name="email[]" value="'+data.email+'" checked="checked" id="'+data.email+'"><label for="'+data.email+'">'+data.email+'</label></span>');
                            }
                        });
                    }
                }
                $(this).val('');
            }
        }
    });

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

    $('input[name = "email\\[\\]"]').live('change', function () {
        checkSelected();
        if (!$(this).is(':checked')) {
            $(this).parent('.manual-email').remove();
        }
    });
});