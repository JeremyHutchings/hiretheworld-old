var unreadMessages = 0;
var checkTimeout = 60000;

function checkUserMsgs() {
  $.getJSON('/users/pollMsgs', function(data) {
    if (data.loggedIn !== false) {
      unreadMessages = parseInt(data.newMessages);
      unreadMessages = isNaN(unreadMessages) ? 0 : unreadMessages;
      if (unreadMessages !== 0) {
        $('#countUnreadMessages').html(unreadMessages).show();
        $('#navMessages').removeClass('nothingNew');
      } else {
        $('#countUnreadMessages').html(unreadMessages).hide();
        $('#navMessages').addClass('nothingNew');
      }

      unreadNotifications = parseInt(data.newNotifications);
      unreadNotifications = isNaN(unreadNotifications) ? 0 : unreadNotifications;
      if (unreadNotifications !== 0) {
        $('#countUnreadNotifications').html(unreadNotifications).show();
        $('#navNotifications').removeClass('nothingNew');
      } else {
        $('#countUnreadNotifications').html(unreadNotifications).hide();
        $('#navNotifications').addClass('nothingNew');
      }
      setTimeout(checkUserMsgs, checkTimeout);
    }
  });
}

function hideTopMessages(ev) {
  $('#messagesDropdown').unbind('hover').hide();
}

function getTopMessages(ev) {
  var dd = $('#messagesDropdown');
  if (unreadMessages && dd.is(':hidden')) {
    dd.load('/messages/showUnread')
      .hover(function() {
        dd.show();
      }, hideTopMessages)
    .show();
  }
}

function repositioning(ev) {
  if ($('#navNotifications').is('a')) {
    var left = $('#navNotifications').offset().left+$('#navNotifications').width()+5;
    var countNotifications = $('#countUnreadNotifications');
    countNotifications.offset({left: left});

    left = $('#navMessages').offset().left+$('#navMessages').width()+5;
    $('#countUnreadMessages').offset({left: left});

    $('.messageCount').css('visibility', 'visible');

    $('#messagesDropdown').offset({left: $('#navMessages').parent().width()-$('#messagesDropdown').width()+1});
  }
}

function displaySystemMessage() {
  // hide the grey border on the last-child
  // this is done in JS because stuff doesn't work properly in IE8, as always
  $('#system-messages .system-message-container:last-child').css({'border-bottom': 'none'});

  // slide 'em down
  $('.system-message-container').slideDown();

  // hack to move the message counts down by calculating how many pixels to add to the original "top" css

  msg_count_top = parseInt($('.messageCount').css('top'));
  offset_needed = $('.system-message-container').length * 52; // each system message is 52px in height (28px line-height + 12 padding-top and -bottom)
  msg_count_top = msg_count_top + offset_needed;
  msg_count_top += 'px';
  $('.messageCount').animate({top: msg_count_top});

  // add a close button for notstickies
  $('.notsticky').prepend('<a href="#" class="notsticky-x" title="hide me forever"><span>close this sticky</span></a>');

  // make the notstickies closable
  $('a.notsticky-x').click(function(ev) {
    ev.preventDefault();
    $(this).parent().slideUp();
    // TODO make an ajax call here so that the notsticky will forever be hidden from this user's view

    // also reverse the hack to make the message count slide back up
    msg_count_top = parseInt($('.messageCount').css('top'));
    offset_needed = -52; // each system message is 52px in height (28px line-height + 12 padding-top and -bottom)
    msg_count_top += offset_needed;
    msg_count_top += 'px';
    $('.messageCount').animate({'top':msg_count_top});
  });
}

function displayNotificationMessage() {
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
        content_container = $('#content');
        if ( content_container.length === 1 ) {
          if (content_container.attr('class').split(/\s+/).indexOf('container') === -1) {
            content_container = $('.container', content_container).first();
          }
        } else {
          $('.container').each(function() {
            if ( $(this).attr('id') != 'header-top' && $(this).attr('id') != 'header-bottom' ) {
              content_container = $(this);
              return false;
            }
          });
        }
      }

      $(content_container).prepend('<div id="notification-messages" class="span-24"></div>');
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
        return false;
      });
      notification_message_div.prepend(notification_message_x);

      notification_message_container.prepend(notification_message_div);
    });
  }
}

function hideDropdown() {
  $('#help ul:first').css('visibility', 'hidden');
  $('#comm ul:first').css('visibility', 'hidden');
}

function clickDropdown(ev) {
  /* not sure why this is required, but ie7 js positioning does funny things without it */
  var nowDate = new Date();
  $('#ie7-compat-dummy').css('display', 'none').html(nowDate.getTime());

  ev.stopPropagation();

  $(this).addClass("click");
  $(this).find("a:first").addClass("click");

  var ulFirst = $('ul:first',this);

  if (ulFirst.css('visibility') === 'visible') {
    // hide if visible
    hideDropdown();
  } else {
    hideDropdown();

    var btnAnchor = $('img', this).first();
    var btnOffset = btnAnchor.offset();
    var btnWidth = btnAnchor.outerWidth();
    var btnHeight = btnAnchor.outerHeight();

    // ie7 zIndex fix
    ulFirst.parent().parent().css('zIndex', 20);

    ulFirst.css('visibility', 'visible');
    ulFirst.offset( { top: btnOffset.top + btnHeight, left: btnOffset.left + btnWidth - ulFirst.outerWidth() } );
  }
}

function confirmDelete() {
  return confirm('Are you sure you want to delete this?');
}

/*
 * Here lies the on-document-ready function.  Abandon hope all ye who enter here
 */
$(function() {
  displayNotificationMessage();
  displaySystemMessage();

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
      var activeOffset = 7;
      if( (!liContext.is('.nav-active') && !liContext.is('.emptyNav-active')) || (liContext.is('.nav-active')) || (liContext.is('.emptyNav-active')) ) {
        liContext.find('img.invert').removeClass('hide');
        liContext.find('img.normal').addClass('hide');
      }

      var ulFirst = $('ul:first', liContext);
      var tabObj = liContext;
      var tabOffset = tabObj.offset();

      ulFirst.css('visibility', 'visible');
      ulFirst.offset( { top: tabOffset.top + tabObj.outerHeight() - activeOffset } );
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
  $('#navMessages').hover(getTopMessages, hideTopMessages);

  $(window).resize(repositioning);
  setTimeout(repositioning, 200); // wait for chrome to render
  setTimeout(checkUserMsgs, checkTimeout/2);

  $('#goBack').click(function(ev) {
    ev.preventDefault();
    window.history.back();
  });

  if( $('#countUnreadMessages').html() !== '0' ) {
    $('#countUnreadMessages').show();
  }

  if( $('#countUnreadNotifications').html() !== '0' ) {
    $('#countUnreadNotifications').show();
  }

  $("#help").click(clickDropdown);
  $("#comm").click(clickDropdown);

  // global function to remove click dropdowns
  $('body').click(function() {
    hideDropdown();
  });

  // search stuff
  $('#searchText').val("Search...").css("font-style", "italic");

  $('#searchText').focus(function(ev) {
    $(this).val("").css("font-style", "");
  });

  $('#searchText').click(function(ev) {
    ev.stopPropagation();
  });

  $('#searchText').keypress(function(ev) {
    if (ev.which === 13) {
      $('#searchBtn').click();
      ev.preventDefault();
    }
  });
  $('#searchBtn').click(function(ev) {
    ev.preventDefault();

    var searchTxtCtrl = $('#searchText');
    var searchTxt = searchTxtCtrl.val();
    searchTxtCtrl.val("Search...").css("font-style", "italic");

    window.open("http://hiretheworld.zendesk.com/search?query=" + encodeURIComponent(searchTxt));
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

  $('.approval_badge').hover(function() {
    $(this).siblings('.approval_badge_tooltip').css('display','inline');
  },
  function() {
    $(this).siblings('.approval_badge_tooltip').css('display','none');
  });

});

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
