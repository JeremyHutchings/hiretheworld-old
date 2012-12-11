var forceCommentAjaxReload = false;
var forceCommentAjax = true;

var userProfileCache = new Array();
var entryCache = new Array();
var oldTitle;

// formInFlight should be a reference to the form that created the
// current msgInFlight
var formInFlight = null;

$(function() {
  /**
   * if there is a formInFlight and the connect state goes to false, we
   * should send the message contents again in ajax mode
   */
  onConnectedChange = function(connectedState) {
    if (formInFlight && (!connectedState))
    {
      $('a.btn-submit', formInFlight).click();
      return false;
    }

    return true;
  }

  // look for force ajax override
  if ($('input[name="force-ajax-comments"]').length)
  {
    forceCommentAjax = true;
  }

});

/**
 * set tinycon number
 */
$(function() {
  // clear on focus or click
  $(window).focus(function() {
    markCommentsRead();
  }).click(function() {
    markCommentsRead();
  });
});

function markCommentsRead()
{
  // mark comments read so that we don't count them again
  $('.new-comment').addClass('read-comment');
  updateCommentCount();
}

function updateCommentCount()
{
  // update tinycon
  Tinycon.setBubble($('.new-comment').not('.read-comment').length - $('.new-comment .owner').closest('.new-comment').not('.read-comment').length);
}

/**
 * Handler for messages received from Openfire for our comment chatrooms.
 * Parses the XML response, generates the HTML for the new comment, and inserts the comment into the comment list
 *
 * @pre The function makes the assumption that the .message-form form is next to the .comments div
 *
 * @param message The XML text response from Openfire
 */
function receiveMessageHandler(message)
{
  try
  {
    // clear message in flight when we receive a response from the xmpp
    // server (msgInFlight is from xmpp.js)
    if (formInFlight && ($(message).attr('id') >= formInFlight.data('msgInFlight')))
    {
      formInFlight.find('textarea[name="body"]').val('');
      formInFlight.find('img.delete-icon').parent().remove();

      formInFlight.removeData('msgInFlight');
      formInFlight = null;

      $.modal.close();
    }

    var base_url = $('#base_url').val();
    var commentID;

    // Check to see if someone has deleted a comment
    $(message).find("delete").each(function(key, obj) {
      // Remove the comment div since it has been deleted
      // @todo We shouldn't remove the div for admins, only set the
      // deleted class. This isn't a major problem since admins will see
      // the comment on referesh.
      commentID = $(obj).text();
      $('#comment_' + commentID).remove();
    });

    // If there is not body and no files, there is nothing to show the user
    if(($(message).find('body').text() == null || $(message).find('body').text() == '') && $(message).find("file").length == 0)
    {
      updateCommentCount();
      return true;
    }

    // The from attribute will be of the format roomid@comments.chat.hiretheworld.com/username-StropheSID
    // Room id is of the format system_project_id-project_owner_id-freelancer_id, for public comments (ex. contest) freelancer id is 0
    // Username can be anything
    // Strophe SID is a hexadecimal number using lowercase letters
    var from = $(message).attr('from');
    var matches =/([-\d]+)@[^\/]+\/(.*)-[0-9a-f]{8}$/.exec(from);
    if((!matches) || (matches.length == 0))
    {
      return true;
    }
    var freelancer = matches[1].split("-");

    project_id = freelancer[0];

    if(freelancer.length > 2)
    {
     freelancer = freelancer[2];
    }
    else
    {
      freelancer = null;
    }
    var user = matches[2];

    // Grab info from the xml response
    var time = $(message).find('time').text();
    var body = $(message).find('body').text();
    commentID = $(message).find('new_comment').text();
    var displayName = $(message).find('user_display_name').text();

    // Generate the classes to apply to the header and the text to show in the header
    var classes = new Array();
    var user_highlight_text = "";

    if (($('.contest').length > 0) && ($(message).find('employer').length > 0))
    {
      classes.push("employer");
      user_highlight_text = "CONTEST HOLDER";
    }

    if ($(message).find('freelancer').length > 0)
    {
      classes.push("contractor");
    }

    if ($(message).find('admin').length > 0)
    {
      classes.push("admin");
      displayName = displayName+' (Administrator)';
      user_highlight_text = "ADMIN";
    }

    if (user == $('input#username').val())
    {
      classes.push("owner");
      if (($('.comments-translate-you').length == 0))
      {
        displayName = 'You';
      }
      user_highlight_text = "YOU";
    }

    // Pre generate the files HTML before constructing the comment div
    // - openfile may send us duplicated files, so we need to supress
    //   them here (probably a bug in openfire)
    var foundFiles = new Array();

    var files = new Array();
    $(message).find("file").each(function(key, file)
    {
      file = $(file);
      var link = file.text();
      var filename = file.attr('filename');

      // found a duplicated filename
      if (foundFiles[filename])
      {
        return;
      }
      foundFiles[filename] = link;

      files.push('<a href="' + link + '" title="Download ' + filename + '" class="comment-file icon-download" target="_blank">Download ' + filename + '</a>');
    });

    // Generate the HTML for the comment div
    var commentDiv =
      '<div class="row comment new-comment append-bottom" id="comment_' + commentID +'">' +
        '<div class="span1 comment-avatar">' +
          '<a rel="author" href="' + base_url + 'profile/' + user + '/">' +
            '<img src="' + base_url + 'ajax/avatar/' + user + '/" alt="Avatar of ' + displayName + '">' +
          '</a>' +
        '</div>' +
        '<div class="span8">' +
          '<div class="last box ' + classes.join(' ') + '">' +
            '<div class="comment-header">' +
              '<a class="author" rel="author" href="' + base_url + 'profile/' + user + '/">' + displayName + '</a>' +
              '<span>' + user_highlight_text + '</span>' +
              '<p class="comment-time">' +
                time +
              '</p>';
      if($('input#auth-is-admin').val() == '1' || user == $('input#username').val())
      {
        commentDiv +=
              '<div class="span-2 pull-right right last">' +
                '<a class="icon-delete" href="#" title="delete"><div class="icon-remove"></div>Delete</a>' +
              '</div>';
      }
      commentDiv +=
            '</div>' +
            '<hr>' +
            '<div class="body"></div>' +
            files.join('<hr class="space spacer"/>') +
          '</div>' +
        '</div>' +
      '</div>';

    // Turn the text into a jQuery object
    commentDiv = $(commentDiv);
    // Replace new lines with br's in the comment's body to replicate the functionality of nl2br
    commentBody = commentDiv.find('div.body');
    commentBody.text(body.replace(/(\r\n|\n|\r)/gm,"<br />"));
    commentBody.html(commentBody.text());

    // Since there may be multiple comments divs, find the freelancer_id and system_project_id inputs then based on the common structure of the comments html, find the comments div
    var comments = $('input[name="freelancer_id"][value="'+freelancer+'"]').siblings('input[name="system_project_id"][value="'+project_id+'"]').parents('form.message-box').parents('.row').siblings('.comments');
    if(comments.length != 0)
    {
      // The display order can change for contests
      // Wrapup comments are always newest at the top to match the default behaviour of contests
      if(($('#current_sorter').length > 0 && $('#current_sorter').val() == 'desc') || $('.comments.wrapup').length > 0)
      {
        commentDiv = $(commentDiv).prependTo(comments.find('.comment-thread'));
      }
      else // Freelance comments are always oldest first
      {
        commentDiv = $(commentDiv).appendTo(comments.find('.comment-thread'));
      }

      // If we're on the contest page and the contest holder only option is selected, insert and fade out any comments which aren't from the contest holder to let the user know that other people are currently chatting
      if($('select[name="comment_sorter"] option:selected').val() == "ph" && $(message).find('employer').length == 0)
      {
        commentDiv.fadeOut();
      }

      // Removes the you have not sent messages/you can't send message notifications in freelance
      comments.find('.comment-thread').children('b').remove();
      // Show the message box. It would have been hidden if the employer hasn't made contact yet
      comments.siblings('.message-box').slideDown();

      // Try to scroll to the end of the converstation in freelance
      // It will throw a JS error if we have not called htwscroll on comment-thread so wrap it in a try catch
      // @todo Make this smarter about scrolling to the end so if the user scrolls up, we don't move them back to the bottom while the user is reading older comments
      try
      {
        comments.find('.comment-thread').scrollToEnd();
      }
      catch(e) {}
    }

    // Do replacements on @username and #entry_id
    linkReplace(commentDiv);

    updateCommentCount();
  }
  catch(e)
  {
    if (console.log)
    {
      console.log(e);
    }

  }
  finally
  {
    // Return true so we aren't removed from the list of handlers
    return true;
  }
}

/**
 * Handler for presence packets received from Openfire for our comment chatrooms.
 * Sets the online or offline class on .presence_userid
 * Currently we don't have any online/offline indicators but the backend is implemented
 *
 * @param message The XML text of the presence packet from Openfire
 */
function receivePresenceHandler(presence)
{
  try
  {
    var from = $(presence).attr('from');
    var matches = /([-\d]+)@[^\/]+\/(.*)-[0-9a-f]{8}$/.exec(from);
    if((!matches) || (matches.length < 3))
    {
      return true;
    }

    var person = matches[1] + "_" + matches[2];
    if($(presence).attr('type') == "unavailable")
    {
     $('.presence_'+person).removeClass('online');
    }
    else
    {
      $('.presence_'+person).addClass('online');
    }
  }
  catch(e)
  {
    if (console.log)
    {
      console.log(e);
    }

  }
  finally
  {
    return true;
  }
}

function linkReplace(element)
{
  replaceUserNames(element);
  replaceEntryNumbers(element);
}

/**
 * Look for @username and replace it with a link to the user's profile
 * If the user isn't in the cache yet, do an AJAX call to get the data
 *
 * @param element The element which to do the replace on
 */
function replaceUserNames(element)
{
  var re = /(\@[^\s\<\>\#]+)([\s\<\>\#])/gm;
  var str = element.html();
  while(u = re.exec(str))
  {
    var username = u[1];
    if(username in userProfileCache)
    {
      if(userProfileCache[username] != null)
      {
        element.html(element.html().replace(new RegExp(username+"([\\s<>])", 'gm'), userProfileCache[username]+"$1"));
      }
    }
    else
    {
      userProfileCache[username] = null;
      ajaxProfile(username, element);
    }
  }
}

/**
 * Do an ajax call to get the link to username's profile
 * Store the returned data in the cache and do the replace on @username
 *
 * @param username The username we are looking up
 * @param element The element which to do the replace on
 */
function ajaxProfile(username, element)
{
  $.get($('#base_url').val()+"ajax/userProfileLink/"+username.substr(1)+"/", null, function(data)
  {
    if(typeof data.html == 'undefined')
    {
      if(userProfileCache[username] == null)
      {
        userProfileCache.splice(username, 1);
      }
      return;
    }

    userProfileCache[username] = data.html;
    element.html(element.html().replace(new RegExp(username+"([\\s<>])", 'gm'), userProfileCache[username]+"$1"));
  }, 'json');
};


/**
 * Look for #number and attempt to replace it with the entry preview
 * If the entry isn't in the cache yet, do an AJAX call to get the data
 *
 * @param element The element which to do the replace on
 */
function replaceEntryNumbers(element)
{
  var re = /(#\d+)(\D)/gm;
  var str = element.html();
  while(e = re.exec(str))
  {
    entry = e[1];

    if(entry in entryCache)
    {
      if(entryCache[entry] != null)
      {
        element.html(element.html().replace(new RegExp(entry+"(\\D)", 'gm'), entryCache[entry]+"$1"));
      }
    }
    else
    {
      entryCache[entry] = null;
      ajaxEntry(entry, element);
    }
  }

  // Call qTip to generate the new tooltips
  $('.tooltip-comment').each(function()
  {
    $(this).qtip("destroy");
    $(this).qtip({ content: $(this).next('.hidden').html(), position: { my: 'bottom center', at: 'top center', adjust: { method: "flip flip" }, viewport: $(window) }, style: { classes: 'ui-tooltip-light ui-tooltip-rounded' } });
  });
}

/**
 * Do an ajax call to get the preview for an entry
 * Store the returned data in the cache and do the replace on #entrynumber
 *
 * @param entry The entry number we are looking up
 * @param element The element which to do the replace on
 */
function ajaxEntry(entry, element)
{
  $.get($('#base_url').val()+"ajax/contestEntry/"+$('#username').val()+"/"+$('input[name="system_project_id"]').val()+"/"+entry.substr(1)+"/", null, function(data)
  {
    if(typeof data.html == 'undefined' && data.html != '')
    {
      if(entryCache[entry] == null)
      {
        entryCache.splice(entry, 1);
      }
      return;
    }

    entryCache[entry] = data.html;
    element.html(element.html().replace(new RegExp(entry+"(\\D)", 'gm'), entryCache[entry]+"$1" ));

    // Call qTip to generate the new tooltips
    $('.tooltip-comment').each(function()
    {
      $(this).qtip("destroy");
      $(this).qtip({ content: $(this).next('.hidden').html(), position: { my: 'bottom center', at: 'top center', adjust: { method: "flip flip" }, viewport: $(window) }, style: { classes: 'ui-tooltip-light ui-tooltip-rounded' } });
    });
  }, 'json');
};

/**
 * Grab data from the message form to generate the room id.
 * Room id is of the format
 *
 *   system_project_id-project_owner_id-freelancer_id
 *
 * For public comments (ex. contest) freelancer id is 0.  If project or
 * employer id are not defined, return false.
 *
 * @param form The form to grab the data from
 * @return string|false
 */
function getRoomID(form)
{
  form = $(form);
  var project_id = form.find('input[name="system_project_id"]').val();
  var employer_id = form.find('input[name="employer_id"]').val();
  if ((project_id === undefined) || (employer_id === undefined))
  {
    return false;
  }

  var freelancer_id = '';
  if (form.find('input[name="freelancer_id"]').length > 0)
  {
    freelancer_id = form.find('input[name="freelancer_id"]').val();
  }

  var room_id = project_id + "-" + employer_id;
  if (freelancer_id != "")
  {
    room_id += "-" + freelancer_id;
  }

  return room_id;
}

/**
 * Callback called when we upload too large of a file using FileReader
 *
 * @param filename The name of the file that was too large
 * @param filesize The size of the file that was too large in bytes
 */
function fileTooLarge(filename, filesize)
{
  alert("The file "+filename+" is larger than 20mb and wasn't uploaded.");
}
$(function()
{
  // Join the chat rooms on page load
  $('form[name="message-box"]').each(function(index, element)
  {
    XMPPJoinRoom(getRoomID(element), receiveMessageHandler, receivePresenceHandler);
  });

  // Do comment submit
  var AJAXInProgress = false;
  $('a.btn-submit-xmpp').click(function(ev)
  {
    ev.preventDefault();

    // Do we need to upload files
    var form = $(this).parents('form.message-box');
    var uploadFile = false;
    $(form.find('input[name="attachment[]"]')).each(function(index, element)
      {
        if($(element).val() != "")
        {
          uploadFile = true;
        }
      });
    var message = form.find('textarea[name="body"]').val();

    // If we have an empty message and no files, we won't send a message
    if(!(/\S/.test(message) || uploadFile))
    {
      return;
    }

    // inject template into the message
    var template = form.find('div.message-box-template').html();
    message = template + message;

    // If we are uploading a file and the FileReader api isn't implemented in the browser, we fallback to AJAX submit
    // - 'connected' is from xmpp.js
    if (forceCommentAjax || (!connected) || (uploadFile && typeof FileReader == "undefined"))
    {
      // AJAXSubmit fallback
      if( AJAXInProgress ) return;
      AJAXInProgress = true;

      $('#ajax-loader').modal({close: false, containerCss: { maxHeight: 50, maxWidth: 50 }});

      // inject template into textarea so that the template will get
      // sent too
      form.find('textarea[name="body"]').val(message);

      form.ajaxSubmit(
      {
        url: $('#base_url').val() + 'ajax/saveComment/',
        dataType: 'json',
        success: function(data)
        {
          $.modal.close();
          AJAXInProgress = false;

          if (data.success && data.commentID && ($('input[name="no-broadcast-comments"]').length == 0))
          {
            // Tell Openfire that we did an AJAX comment submit so it can forward to message to everyone else
            XMPPSendCommentNotification(getRoomID(form), data.commentID, data.files);
            form.find('textarea[name="body"]').val('');
            form.find('img.delete-icon').parent().remove();
          }

          // force reload after comment submit for browser compatibility
          // - 'connected' is from xmpp.js
          if (forceCommentAjaxReload || (!connected) || ($('input[name="no-broadcast-comments"]').length))
          {
            // small delay to let XMPPSendCommentNotification finish
            $('#ajax-loader').modal({close: false, containerCss: { maxHeight: 50, maxWidth: 50 }});
            setTimeout(function() {
              window.location.reload();
            }, 100);
          }

        },
        error: function()
        {
          $.modal.close();
          AJAXInProgress = false;

          // force reload after comment submit for browser compatibility
          // - 'connected' is from xmpp.js
          if (forceCommentAjaxReload || (!connected))
          {
            window.location.reload();
          }

        }
      });
    }
    else
    {
      // we should only have one formInFlight at a time
      if (formInFlight)
      {
        //console.log('block: ' + formInFlight.data('msgInFlight'));
        return;
      }

      // The AJAX loader will be closed by receiveMessageHandler after
      // we get a confirmation from the xmpp server
      $('#ajax-loader').modal({close: false, containerCss: { maxHeight: 50, maxWidth: 50 }});
      $(form.find('input[name="attachment[]"]')).each(function(index, element)
      {
        if($(element).val() != "")
        {
          XMPPReadFile(element);
        }
      });

      var roomId = getRoomID(form);
      if(!XMPPSendComment(roomId, message))
      {
        $.modal.close();
        if (roomId !== false)
        {
          $.fallr('show', { content: "Could not send message. Please try to send it again or reload the page." });
        }

      }
      else
      {
        // formInFlight will be cleared by receiveMessageHandler
        formInFlight = form;

        // msgInFlight is from xmpp.js
        formInFlight.data('msgInFlight', msgInFlight);
      }

    }

  });

  /////////////////////////////////////////////////////////////////////////////////////////////////////////////////
  //
  // Start old code that I haven't looked at which handles our custom attachments
  //
  /////////////////////////////////////////////////////////////////////////////////////////////////////////////////

  //fix for change function in IE
  (function($) {
      if ($.browser.msie == false)
          return;
      $('input[type=file]').live('click', function(e) {
          var self = this;
          var blur = function() {
              $(self).blur();
          }
          setTimeout(blur, 0);
      });
  })(jQuery);

  $('input[name = "attachment\\[\\]"]').live('change',function(ev){
    ev.preventDefault();
    //check if file already there
    var attachName = $(this).val();
    var nameFound = 0;
    $('input[name = "attachment\\[\\]"]').each(function(e) {
      if( $(this).val().indexOf(attachName) >= 0 ){
        nameFound++;
      }
    });

    if(nameFound > 1)
    {
      $(this).val('');
      $('div#error-box').html("You have already selected this file!");
    }
    else
    {
      $('div#error-box').html("");
      $(this).closest('div.fileinputs').append('<div class="comment-file-attachment">' +
        '<span class = "freelancer-attachment icon-attachment span-3 last">' +
          '<span class = "bold">Attachment</span> <span class="hint">(Max 20MB)</span>' +
        '</span>' +
        '<input name = "attachment[]" type="file" class="file" />' +
      '</div>');
      $(this).css({'visibility':'hidden'});
      $(this).siblings('.freelancer-attachment').remove();
      var filename = $(this).val();
      filename = filename.substring(filename.lastIndexOf('\\') + 1);
      var deleteIcon ='<img class="delete-icon" src = "/application/images/icon/list-item-delete.png"> ';
      $(this).parent().prepend(deleteIcon + filename);
    }
  });

  /////////////////////////////////////////////////////////////////////////////////////////////////////////////////
  //
  // End old code
  //
  /////////////////////////////////////////////////////////////////////////////////////////////////////////////////

  // File Upload Delete
  // @todo We have delete-icon for files and icon-delete for messages. We should chose better class names.
  $('.message-box img.delete-icon').live('click',function(ev)
  {
    $(this).parent().remove();
  });

  // Comment Delete
  $('.comment a.icon-delete').live('click',function(ev)
  {
    ev.preventDefault();

    var comment = $(ev.target).parents('.comment');
    // ID is comment_#
    var regex_matches = /comment_(\d+)/.exec(comment.attr('id'));
    if(regex_matches == null || regex_matches.length == 0)
    {
      return;
    }
    var commentID = regex_matches[1];

    if (connected)
    {
      var form = $(this).parents('.comments').siblings('.row').find('form.message-box');
      XMPPDeleteComment(getRoomID(form), commentID);
    }
    else
    {
      // fall back to ajax mode if not connected
      var comment_container = $(this).closest('.comment');
      $.post($('#base_url').val() + 'ajax/deleteComment/' + commentID + '/', null, function(data) {
        if ((data.success == true) && data.commentID)
        {
          // remove comment container
          comment_container.remove();
        }

      }, 'json');

    }

  });

});
