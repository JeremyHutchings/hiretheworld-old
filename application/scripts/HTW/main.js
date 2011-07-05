var unreadMessages = 0;
var checkTimeout = 20000;

  $('.approval_badge').hover(
    function()
    {
      $(this).siblings('.approval_badge_tooltip').css('display','inline');
    },
    function()
    {
      $(this).siblings('.approval_badge_tooltip').css('display','none');
    }
  );

function checkMsg() {
  $.get('/users/newMessages', function(data) {
      data = parseInt(data);
      data = isNaN(data) ? 0 : data;

      unreadMessages = data;

      if (data!=0) {
        $('#countUnreadMessages').html(data).show();
        $('#navMessages').removeClass('nothingNew');
      }
      else {
        $('#countUnreadMessages').html(data).hide();
        $('#navMessages').addClass('nothingNew');
      }

      setTimeout(checkMsg, checkTimeout);
    });
};

function checkNotifications(){
  $.get('/users/newNotifications', function(data) {
      data = parseInt(data);
      data = isNaN(data) ? 0 : data;

      if (data!=0) {
        $('#countUnreadNotifications').html(data).show();
        $('#navNotifications').removeClass('nothingNew');
      }
      else {
        $('#countUnreadNotifications').html(data).hide();
        $('#navNotifications').addClass('nothingNew');
      }

      setTimeout(checkNotifications, checkTimeout);
    });
};

function hideTopMessages(ev){
  $('#messagesDropdown').unbind('hover').hide();
};

function getTopMessages(ev){
  var dd = $('#messagesDropdown');
    if (unreadMessages && dd.is(':hidden')) {
      dd.load('/messages/showUnread')
        .hover(function(){
            dd.show();
            }, hideTopMessages)
      .show();
    }
};

function repositioning(ev){
  if ($('#navNotifications').is('a'))
  {
    var left = $('#navNotifications').offset().left+$('#navNotifications').width()+5;
    var countNotifications = $('#countUnreadNotifications');
    countNotifications.offset({left: left});

    var left = $('#navMessages').offset().left+$('#navMessages').width()+5;
    $('#countUnreadMessages').offset({left: left});

    $('.messageCount').css('visibility', 'visible');

    $('#messagesDropdown').offset({left: $('#navMessages').parent().width()-$('#messagesDropdown').width()+1});
  }
};

function setNotificationMessage(type, msg)
{
  queueNotificationMessage(type, msg);
  displayNotificationMessage();
}

function queueNotificationMessage(type, msg)
{
  var global_message_class;
  switch (type)
  {
    case 1 : global_message_class = "general"; break;
    case 2 : global_message_class = "success"; break;
    case 3 : global_message_class = "warn"; break;
    case 4 : global_message_class = "error"; break;
    default : global_message_class = "general";
  }

  var global_message_container = $('#global-message');
  if (global_message_container.length == 0)
  {
    global_message_container = $('<div id="global-message" class="hidden"><div class="hidden"></div></div>');
    $('body').append(global_message_container);
  }
  else
  {
    $('#global-message').append($('<div class="hidden"></div>'));
  }

  var global_message_div = $('div:last', global_message_container);

  global_message_div.html(msg);
  global_message_div.attr('type', 'notification-class-' + global_message_class);
}

function displayNotificationMessage()
{
  var global_message_container = $('#global-message');
  if (global_message_container.length == 1)
  {
    var notification_message_container = $('#notification-message-container');
    if (notification_message_container.length == 1)
    {
      // notifications already exist
      notification_message_container.html('');
    }
    else
    {
      // no notifications exist yet
      var content_container;

      var header_yellow_container = $('#header-yellow');
      if (header_yellow_container.length == 1)
      {
        content_container = $('<div class="container"></div>');
        header_yellow_container.after(content_container);
      }
      else
      {
        content_container = $('#content');
        if (content_container.attr('class').split(/\s+/).indexOf('container') == -1)
        {
          content_container = $('.container', content_container).first();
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
      notification_message_x.click(function()
        {
          $(this).parent().css('display', 'none');
          return false;
        });
      notification_message_div.prepend(notification_message_x);

      notification_message_container.prepend(notification_message_div);
    });
  }
}

function clickDropdown(ev) {
  /* not sure why this is required, but ie7 js positioning does funny things without it */
  var nowDate = new Date();
  $('#ie7-compat-dummy').css('display', 'none').html(nowDate.getTime());

  ev.stopPropagation();

  $(this).addClass("click");
  $(this).find("a:first").addClass("click");

  var ulFirst = $('ul:first',this);

  if (ulFirst.css('visibility') == 'visible')
  {
    // hide if visible
    hideDropdown();
  }
  else
  {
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

function hideDropdown()
{
  $('#help ul:first').css('visibility', 'hidden');
  $('#comm ul:first').css('visibility', 'hidden');
}

$(function() {
  displayNotificationMessage();

  /* browser rendering bug requires delay */
  var hoverTimeoutObj = null;
  $("ul.dropdown > li").hover(
    function() {
      if (hoverTimeoutObj)
      {
        clearTimeout(hoverTimeoutObj);        
      }
      var liContext = $(this);
      hoverTimeoutObj = setTimeout(function() {
        liContext.addClass("hover");
        liContext.find("a:first").addClass("hover");
        var activeOffset = 7;
        if( (!liContext.is('.nav-active') && !liContext.is('.emptyNav-active')) || (liContext.is('.nav-active')) || (liContext.is('.emptyNav-active')) )
        {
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
      if (hoverTimeoutObj)
      {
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
  checkMsg();
  setTimeout(checkNotifications, 20000);

  $('#goBack').click(function(ev) {
      ev.preventDefault();
      window.history.back();
    })

  if( $('#countUnreadMessages').html() != '0' )
    $('#countUnreadMessages').show();

  if( $('#countUnreadNotifications').html() != '0' )
    $('#countUnreadNotifications').show();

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
    if (ev.which == 13)
    {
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
});

function confirmDelete()
{
  return confirm('Are you sure you want to delete this?');
}
