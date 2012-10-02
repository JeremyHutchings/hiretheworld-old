var unreadMessages = 0;
var unreadNotifications = 0;
var checkTimeout = 60000;
var emailValidator;
var login_status;

//make firefox reload on back
$(window).unload(function() {});

function checkUserMsgs() {
  var d = new Date();
  var timezone = d.getTimezoneOffset();
  var time = d.getFullYear() + "/" + (d.getMonth()+1) + "/" + d.getDate() + " " + d.getHours() + ":" + ("0" + d.getMinutes()).slice(-2) + ":" + ("0" + d.getSeconds()).slice(-2);

  $.getJSON('/ajax/pollMsgs/', {'time': time, 'timezone':timezone}, function(data) {
    if (data.loggedIn !== false) {
      unreadMessages = parseInt(data.newMessages, 10);
      unreadMessages = isNaN(unreadMessages) ? 0 : unreadMessages;
      if (unreadMessages !== 0) {
        // Due to the way that the css inheritance works for these, we can't just use .show(), otherwise we end up with a style="display: block"
        // on the element which screws things up - so we need to explicitly set this.
        // $('div#messages').show()
        $('div#messages').css('display', 'inline-block');
        $('#countUnreadMessages').html(unreadMessages).show();
        // $('#navMessages').removeClass('nothingNew');
      } else {
        $('div#messages').hide()
        $('#countUnreadMessages').html(unreadMessages).hide();
        // $('#navMessages').addClass('nothingNew');
      }

      unreadNotifications = parseInt(data.newNotifications, 10);
      unreadNotifications = isNaN(unreadNotifications) ? 0 : unreadNotifications;
      if (unreadNotifications !== 0) {
        $('#countUnreadNotifications').html(unreadNotifications).show();
        // $('#navNotifications').removeClass('nothingNew');
      } else {
        $('#countUnreadNotifications').html(unreadNotifications).hide();
        // $('#navNotifications').addClass('nothingNew');
      }

      if(data.sessionID)
      {
        $('#sid').val(data.sessionID);
      }
      setTimeout(checkUserMsgs, checkTimeout);
    }
  });
}

/* This function spits out the value of a query string parameter, given its name */
function getParameterByName(name) {
  var match = RegExp('[?&](?:' + name + ')=([^&]*)').exec(window.location.search);
  if( match )
    return decodeURIComponent(match[1].replace(/\+/g, ' '));
  else
    return false;

}

function checkLoginStatus( popup, p_window ) {
  if( popup.closed ) {
    // If we have a specific login-redirect url, and we know that we have
    // successfully logged in, then redirect to that url
    // otherwise, just reload the page
    if( $('#login-status').val() === 'true' && $('#login-redirect').length )
      p_window.location.href = $('#login-redirect').val();
    else
      p_window.location.reload();
  }
  else
    setTimeout(function(){ checkLoginStatus(popup, p_window); }, 500);
}

function closeWindow( param ) {
  var status = getParameterByName( param );
  if( status !== false )
  {
    window.opener.$('#login-status').val( status );
    window.close();
  }
}

/*
 * Hide the top nav header messages dropdown
 */
function hideTopMessages(ev) {
  $('#messagesDropdown').unbind('hover').hide();
}
/*
 * Show the top nav header messages dropdown, if
 * there are unread messages.
 */
function getTopMessages(ev) {
  var dd = $('#messagesDropdown');
  if (dd.is(':hidden')) {
    dd.load('/messages/showUnread/')
      .hover(function() {
        dd.show();
      }, hideTopMessages)
    .show();
  }
}

/*
 * Displays the email confirmation fallr.
 */
function confirmEmail() {
  $.get('/ajax/form/', {
      form_name: 'users/confirm-email'
    }, function(data) {
    $.fallr('show', {
      icon    : 'info',
      position: 'center',
      width   : '470px',
      content : data,
      buttons : {
        'email-resend' : { text : 'Resend', onclick : resendEmailConfirmation },
        'email-cancel' : { text : 'Close' }
      }
    });
  });
}

/*
 * Hide the top nav header notifications dropdown
 */
function hideTopNotifications(ev) {
  $('#notificationsDropdown').hide();
}
/*
 * Show the top nav header notifications dropdown, if
 * there are unread notifications.
 */
function getTopNotifications(ev) {
  var dd = $('#notificationsDropdown');
  if (dd.is(':hidden')) {
    dd.load('/notifications/showUnread/')
      .hover(function() {
        dd.show();
      }, hideTopNotifications)
    .show();
  }
}

/*
 * Displays the system/sticky notifications at the top of the page
 */
function displaySystemMessage() {
  // hide the grey border on the last-child
  // this is done in JS because stuff doesn't work properly in IE8, as always
  $('#system-messages .system-message-container:last-child').css({'border-bottom': 'none'});

  // slide 'em down
  $('.system-message-container').slideDown();

  // add a close button for notstickies
  $('.system-notsticky').prepend('<a href="#" class="system-notsticky-x" title="hide me forever"><span>close this sticky</span></a>');

  // make the notstickies closable
  $('a.system-notsticky-x').click(function(ev) {
    ev.preventDefault();
    $(this).parent().slideUp();
    var id = $(this).parents('div.system-message-container').attr('id');
    var url = $('#base_url').val()+'users/closeSystemMessage/';
    $.post(url + id);
  });
}

/*
 * Displays any fallrs which have been set
 */
function displayFallr() {
  var fallrInfo = JSON.parse($('#fallr-message').html());

  if(!fallrInfo)
    return;

  if(!fallrInfo.buttons)
    fallrInfo.buttons = {'cancel' : { text : 'Close' }};
  else
    fallrInfo.buttons = JSON.parse(fallrInfo.buttons);

  for(button in fallrInfo.buttons)
  {
    if(fallrInfo.buttons[button].onclick)
    {
      fallrInfo.buttons[button].onclick = new Function(fallrInfo.buttons[button].onclick);
    }
  }

  $.fallr('show', {
    icon    : fallrInfo['icon'],
    position: 'center',
    width   : '350px',
    content : fallrInfo['message'],
    buttons : fallrInfo['buttons']
  });
}

function displayNotificationMessage() {
  var style_version = parseInt($('#style-version').text());
  var global_message_container = $('#global-message');
  if (global_message_container.length === 1) {
    var notification_message_container = $('#notification-message-container');
    if (notification_message_container.length === 1) {
      // notifications already exist
      notification_message_container.html('');
    } else {
      // no notifications exist yet
      var content_container;

      var header_yellow_container = $('#header-yellow');
      if (header_yellow_container.length === 1) {
        content_container = $('<div class="container"></div>');
        header_yellow_container.after(content_container);
      } else {
        var dashboard_container = $('#dashboard');
        content_container = $('#content');

        // This is a hack just to make sure that the notifications show up
        // Please clean up this file and get rid of this mess

        if( typeof content_container.attr('class') === 'undefined' )
          content_container.attr('class', '');

        if (dashboard_container.length === 1) {
          content_container = dashboard_container;
        } else if (content_container.length === 1) {
          if ($.inArray('container', content_container.attr('class').split(/\s+/)) === -1) {
            content_container = $('.container', content_container).first();
          }
        } else {
          $('.container').each(function() {
            if ( $(this).attr('id') === 'header-nav' ) {
              content_container = $(this);
              return false;
            }
          });
        }
      }

      switch (style_version)
      {
        case 2 :
          content_container.prepend('<div class="row"><div id="notification-messages" class="span12"></div></div>');
          break;
        default :
          content_container.prepend('<div id="notification-messages" class="span-24"></div>');
          break;
      }

      notification_message_container = $('#notification-messages');
    }

    $('div', global_message_container).each(function() {
      var global_message_div = $(this);

      var notification_message_div = $('<div class="notification-message-container"><div class="notification-message-content"></div></div>');
      notification_message_div.addClass(global_message_div.attr('type'));
      $('.notification-message-content', notification_message_div).html(global_message_div.html());

      var notification_message_x = $('<a href="#" class="notification-message-x">X</a>');
      notification_message_x.click(function() {
        $(this).parent().css('display', 'none');
        $(window).resize();
        return false;
      });
      notification_message_div.prepend(notification_message_x);

      notification_message_container.prepend(notification_message_div);
    });
  }
}

function confirmDelete() {
  return confirm('Are you sure you want to delete this?');
}

/**
 * resendEmailConfirmation
 *
 */
function resendEmailConfirmation() {
  var params = {
    email_address: $('input[name="email_address"]').val()
  };
  var url = $('#base_url').val() + 'validate/unique/email_address/';
  $.get(url, params, function(data){
    if(data == 'true'){
      var url = $('#base_url').val() + 'users/updateEmail';
      $.post(url, params, function(data) {
        $.fallr('hide');
      });
    } else {
      var errorMessage = $('<div>This email address is in use</div>');
      feedbackPlacement(errorMessage, $('input[name="email_address"]'));
    }
  });
}

/**
 * moneyFormat
 * @return money formatted string based on amount provided
 *
 * Reference: Daok from http://stackoverflow.com/questions/149055/how-can-i-format-numbers-as-money-in-javascript
 */

function moneyFormat(amount, no_decimal, currency)
{
  //default to $
  var currency = (typeof currency == 'undefined') ? '$' : currency;
  var no_decimal = (typeof no_decimal == 'undefined') ? false : no_decimal;
  var sign = (amount < 0) ? '-' : '';
  var abs = Math.abs(amount).toFixed(no_decimal ? 0 : 2);
  var amntString = parseInt(abs) + '';
  var j = ((j = amntString.length) > 3) ? j % 3 : 0;

  //construct the string
  var money = sign
              + currency
              + (j ? amntString.substr(0, j) + ',' : '')
              + amntString.substr(j).replace(/(\d{3})(?=\d)/g, "$1" + ',')
              + ( !no_decimal ?
                  '.'
                  + Math.abs(abs - amntString).toFixed(2).slice(2)
                : '' );
  return money;
}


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

//restore disabled buttons
function replaceDummyButtons()
{
  if ($('.dummy-button').length) {
    $('.dummy-button').remove();
    $('.replaced-by-dummy').show();
    $('.replaced-by-dummy').removeClass('replaced-by-dummy');
  }
}

// activate placeholders
function activatePlaceholders()
{
  $('input[placeholder], textarea[placeholder]').placeholder();
}

/**
 * This function makes sure that the field in question contains only
 * numeric data, and if it doesn't, erases all non-numeric characters.
 */
function validateNumericEntries()
{
  var value = $(this).val();
  $(this).val(value.replace(/[^\d]/g,''));
}

function makeBadgeTooltips()
{
  $("img.badge").each(function(){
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
}

/*
 * Here lies the on-document-ready function.  Abandon hope all ye who enter here
 */
$(function() {
  displayNotificationMessage();
  displaySystemMessage();
  displayFallr();
  closeWindow( 'fb_login|li_import|social_connect' );
  replaceDummyButtons();
  activatePlaceholders();

  $('a#confirm-email').live('click', function(ev) {
    ev.preventDefault();
    confirmEmail();
  });

  // browser rendering bug requires delay
  var hoverTimeoutObj = null;
  $("ul.dropdown > li").hover(function() {
    if (hoverTimeoutObj) {
      clearTimeout(hoverTimeoutObj);
    }
    var liContext = $(this);
    hoverTimeoutObj = setTimeout(function() {
      liContext.addClass("hover");
      liContext.find("a:first").addClass("hover");

      if( (!liContext.is('.nav-active') && !liContext.is('.emptyNav-active')) || (liContext.is('.nav-active')) || (liContext.is('.emptyNav-active')) ) {
        liContext.find('img.invert').removeClass('hide');
        liContext.find('img.normal').addClass('hide');
      }

      // Get a reference to the dropdown menu (ulFirst) and the hovered element:
      // tabObj: the hovered element itself; tabOffset: a reference to tabObj's position
      var ulFirst = $('ul:first', liContext);
      var tabObj = liContext;
      var tabOffset = tabObj.offset();

      // Used to move the dropdown menu up by activeOffset pixels.
      var activeOffset = 11;
      if (tabObj.hasClass('nav-active') || tabObj.hasClass('emptyNav-active')) {
        // If the hovered item has the arrow on the bottom, we need to move the menu up more, to compensate.
        activeOffset = 19;
      }

      // Position the dropdown menu under the hovered element:
      // to the right for menu items on the left, to the left for those on the right
      if (tabObj.parent().attr('id') === 'navRight') {
        ulFirst.offset( { top: tabOffset.top + tabObj.outerHeight() - activeOffset, left: tabOffset.left - (215 - tabObj.outerWidth()) } );
      } else {
        ulFirst.offset( { top: tabOffset.top + tabObj.outerHeight() - activeOffset, left: tabOffset.left } );
      }
      // Show the dropdown menu
      ulFirst.css('visibility', 'visible');
    }, 50);
  },
  function() {
    if (hoverTimeoutObj) {
      clearTimeout(hoverTimeoutObj);
    }
    $(this).removeClass("hover");
    $(this).find("a:first").removeClass("hover");

    $(this).find('img.invert').addClass('hide');
    $(this).find('img.normal').removeClass('hide');

    $('ul:first',this).css('visibility', 'hidden');
  });


  $("ul.dropdown li ul li:has(ul)").find("a:first").append(" &raquo; ");
  $('input[type="password"],input.forget').attr('autocomplete','off');
  // Hide or show the top nav header messages & notifications dropdown
  $('#navMessages').hover(getTopMessages, hideTopMessages);
  $('#navNotifications').hover(getTopNotifications, hideTopNotifications);

  setTimeout(checkUserMsgs, 0);

  $('#goBack').click(function(ev) {
    ev.preventDefault();
    window.history.back();
  });

  // Show the little red undread counter boxes, if required.
  if( $('#countUnreadMessages').html() !== '0' ) {
    $('div#messages').css('display', 'inline-block');
    $('#countUnreadMessages').show();
  }
  if( $('#countUnreadNotifications').html() !== '0' ) {
    $('#countUnreadNotifications').show();
  }

  // Anthony, 03/2012
  // The following code used to deal with the topnav 'help search' feature.
  // Since we are not using it any more, the code is commented out.
  //
  // search stuff
  // $('#searchText').val("Search...").css("font-style", "italic");
  // $('#searchText').focus(function(ev) {
  //   $(this).val("").css("font-style", "");
  // });
  // $('#searchText').click(function(ev) {
  //   ev.stopPropagation();
  // });
  // $('#searchText').keypress(function(ev) {
  //   if (ev.which === 13) {
  //     $('#searchBtn').click();
  //     ev.preventDefault();
  //   }
  // });
  // $('#searchBtn').click(function(ev) {
  //   ev.preventDefault();

  //   var searchTxtCtrl = $('#searchText');
  //   var searchTxt = searchTxtCtrl.val();
  //   searchTxtCtrl.val("Search...").css("font-style", "italic");

  //   window.open("http://hiretheworld.zendesk.com/search?query=" + encodeURIComponent(searchTxt));
  // });

  positionFooter();

  $(window).resize(function()
  {
    positionFooter();
  });

  // toggle image in profile
  $("div.toggleBtn").hover(function() {
    $(this).addClass("hover");
    $(this).find("a:first").addClass("hover");
    $(this).find('img.invert').removeClass('hide');
    $(this).find('img.normal').addClass('hide');
  },
  function() {
    $(this).removeClass("hover");
    $(this).find("a:first").removeClass("hover");
    $(this).find('img.invert').addClass('hide');
    $(this).find('img.normal').removeClass('hide');
  });

  makeBadgeTooltips();

  // Event handler for clicking facebook-login buttons
  // anywhere
  $('.fb-login').click(function(ev) {
    ev.preventDefault();
    var url = $(this).attr('href');
    var size = "width=800, height=600, scrollbars=yes";

    var popup = window.open(url, 'Facebook Login', size);
    setTimeout(function(){ checkLoginStatus(popup, window); }, 500);
  });

  // Check links on click and add a target=_blank if they don't point to our site
  $("a").live('click', function(){
    var link = $(this).attr('href');
    var target = $(this).attr('target');
    var baseURL = $('#base_url').val();

    if ((typeof(link) === 'undefined') || (typeof(baseURL) === 'undefined'))
    {
      // ignore if no link or base url defined
      return;
    }

    var web_link = false;

    if (link.search(/^https?:\/\//) != -1)
    {
      link = link.replace(/https?:\/\//, '');
      web_link = true;
    }

    baseURL = baseURL.replace(/https?:\/\//, '');

    if (web_link && (link.indexOf(baseURL) != 0) && (target != '_blank'))
    {
      $(this).attr('target', '_blank');
    }

    if ($(this).parents('div.ui-tooltip').length > 0)
    {
      $(this).parents('div.ui-tooltip').hide();
    }

  });

  // prevent default for href=#
  $('a.action.disabled[href="#"]').click(function(ev) {
    ev.preventDefault();
    return false;
  });

  // prevent default for no-click
  $('a.action.no-click').click(function(ev) {
    ev.preventDefault();
    return false;
  });

  //disable clicking buttons multiple times.
  // $('a.action:not(.multi-click, .disabled, .no-click)').click(function(ev) {
  // $('a.action:not(.multi-click, .disabled, .no-click)').live('click', function(ev) {
  $('a.action:not(.multi-click, .disabled, .no-click)').on('click', function(ev) {
    var dummyButton = $('<a href="#" class="'+$(this).attr('class')+' current dummy-button"></a>');
    dummyButton.html($(this).html());
    $(this).before(dummyButton);
    $(this).hide();
    $(this).addClass('replaced-by-dummy');
  });

  $('.dummy-button').live("click", function(ev){
      ev.preventDefault();
  });

});

/**
 * positionFooter
 *
 * will create a dummy div before the footer to push the footer to the bottom of
 * the page
 */
function positionFooter()
{
  var  footer = $('#sticky-footer')
      ,footer_height = 0;

  if(footer.length)
    footer_height = footer.outerHeight(true);

  var docHeight = $(document.body).outerHeight(true) - footer_height;

  if( docHeight < $(window).outerHeight(true) + footer_height )
  {
    var diff = Math.max($(window).outerHeight(true) - docHeight,0);

    if(!$("#sticky-footer").length > 0)
    {
      $(".nav-footer").before('<div id="sticky-footer"></div>');
    }

    $('#sticky-footer').height(diff);
  }
}

$(window).load(function() {
  // this adds an ID to the "Copyright" spiel at the bottom of the page to
  // signal to selenium scripts that the page is loaded
  $('span:contains("Copyright")').attr('id','copyright');
  $('p:contains("Copyright")').attr('id','copyright');
});
/*
 * HALT!
 *
 * Want to add stuff to main.js?  Are you SURE?  This file is loaded on EVERY
 * PAGE.  Please consider adding your code in a separate file and only load
 * it when needed using asset_helper.
 *
 * Still sure?  No problem!  You have two options:
 * 1) If you have full-fledged function, define it above the $(function() {,
 *    because the on-document-ready and on-window-load functions should come
 *    last in this file; or
 * 2) if you're manipulating DOM objects, put your code INSIDE the
 *    on-document-ready function: $(function() {.
 *
 * Happy coding!  Also remember, every time you comment a piece of code, an
 * angel gets its wings.
 *
 */
