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

function setNotificationMessage(type, msg) {
  queueNotificationMessage(type, msg);
  displayNotificationMessage();
}

function queueNotificationMessage(type, msg) {
  var global_message_class;
  switch (type) {
    case 1 : global_message_class = "general"; break;
    case 2 : global_message_class = "success"; break;
    case 3 : global_message_class = "warn"; break;
    case 4 : global_message_class = "error"; break;
    default : global_message_class = "general";
  }

  var global_message_container = $('#global-message');
  if (global_message_container.length === 0) {
    global_message_container = $('<div id="global-message" class="hidden"><div class="hidden"></div></div>');
    $('body').append(global_message_container);
  } else {
    $('#global-message').append($('<div class="hidden"></div>'));
  }

  var global_message_div = $('div:last', global_message_container);

  global_message_div.html(msg);
  global_message_div.attr('type', 'notification-class-' + global_message_class);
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
            if ( $(this).attr('id') = 'header-bottom' ) {
              content_container = $(this);
              return false;
            }
          });
        }
      }

      $(content_container).prepend('<div id="notification-message-container" class="span-24"></div>');
      notification_message_container = $('#notification-message-container');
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
      //~ console.log(tabObj);

      // Used to move the dropdown menu up by activeOffset pixels.
      var activeOffset = 11; 
      if (tabObj.hasClass('nav-active') || tabObj.hasClass('emptyNav-active')) {
        // If the hovered item has the arrow on the bottom, we need to move the menu up more, to compensate.
        activeOffset = 19;
      }

      // Position the dropdown menu under the hovered element:
      // to the left for navIcons, to the right for normal menus
      if (tabObj.hasClass('navIcon')) {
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
  // Hide or show the top nav header messages dropdown
  $('#navMessages').hover(getTopMessages, hideTopMessages);

  $(window).resize(repositioning);
  setTimeout(repositioning, 200); // wait for chrome to render
  setTimeout(checkUserMsgs, checkTimeout/2);

  $('#goBack').click(function(ev) {
    ev.preventDefault();
    window.history.back();
  });

  // Show the little red undread counter boxes, if required.
  if( $('#countUnreadMessages').html() !== '0' ) {
    $('#countUnreadMessages').show();
  }
  if( $('#countUnreadNotifications').html() !== '0' ) {
    $('#countUnreadNotifications').show();
  }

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
