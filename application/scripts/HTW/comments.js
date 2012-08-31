var forceCommentAjaxReload = false;
var forceCommentAjax = false;

var userProfileCache = new Array();
var entryCache = new Array();
var oldTitle;

// Return true so we aren't removed from the list of handlers
function receiveMessageHandler(message)
{
  try
  {
    var base_url = $('#base_url').val();
    var commentID;
    // Deleting comments
    $(message).find("delete").each(function(key, obj)
      {
        commentID = $(obj).text();
        $('#comment_'+commentID).remove();
      });

    // Nothing to show
    if(($(message).find('body').text() == null || $(message).find('body').text() == '') && $(message).find("file").length == 0)
    {
      return true;
    }

    var from = $(message).attr('from');
    var matches =/([-\d]+)@[^\/]+\/(.*)-[0-9a-f]{8}$/.exec(from);
    if(matches.length == 0)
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
    var time = $(message).find('time').text();
    var body = $(message).find('body').text();
    commentID = $(message).find('commentID').text();
    var displayName = $(message).find('user_display_name').text();

    var classes = new Array();
    var user_highlight_text = "";

    if($(message).find('employer').length > 0)
    {
      classes.push("employer");
      user_highlight_text = "CONTEST HOLDER";
    }

    if($(message).find('freelancer').length > 0)
    {
      classes.push("contractor");
    }

    if($(message).find('admin').length > 0)
    {
      classes.push("admin");
      displayName = displayName+' (Administrator)';
      user_highlight_text = "ADMIN";
    }

    if(user == $('input#username').val())
    {
      classes.push("owner");
      if($('.contest .comments').length == 0)
      {
        displayName = 'You';
      }
      user_highlight_text = "YOU";
    }

    var files = new Array();
    $(message).find("file").each(function(key, file)
    {
      file = $(file);
      var link = file.text();
      var filename = file.attr('filename');
      files.push('<a href="'+link+'" title="Download '+filename+'" id="comment-file" class="icon-download" target="_blank">Download '+filename+'</a>');
    });

    var commentDiv =
      '<div class="comment append-bottom" id="comment_'+commentID+'">'+
        '<div class="comment-avatar">'+
          '<a rel="author" href="'+base_url+'profile/'+user+'/">'+
            '<img src="'+base_url+'ajax/avatar/'+user+'/" alt="Avatar of '+displayName+'">'+
          '</a>'+
        '</div>'+
        '<div class="last box '+classes.join(' ')+'">'+
          '<div class="comment-header">'+
            '<a class="author" rel="author" href="'+base_url+'profile/'+user+'/">'+displayName+'</a>'+
            '<span>'+user_highlight_text+'</span>'+
            '<p class="comment-time">'+
              time+
            '</p>';
    if($('input#auth-is-admin').val() == '1' || user == $('input#username').val())
    {
      commentDiv +=
            '<div class="span-2 right last">'+
              '<a class="icon-delete" href="#" title="delete">Delete</a>'+
            '</div>';
    }
    commentDiv +=
          '</div>'+
          '<hr>'+
          '<div class="body"></div>'+
          files.join('<hr class="space spacer"/>')+
        '</div>'+
      '</div>';

    commentDiv = $(commentDiv);
    commentBody = commentDiv.find('div.body');
    commentBody.text(body.replace(/(\r\n|\n|\r)/gm,"<br />"));
    commentBody.html(commentBody.text());

    var comments = $('input[name="freelancer_id"][value="'+freelancer+'"]').siblings('input[name="system_project_id"][value="'+project_id+'"]').parents('form.message-box').siblings('.comments');
    if(comments.length != 0)
    {
      if(($('#current_sorter').length > 0 && $('#current_sorter').val() == 'desc') || $('.comments.wrapup').length > 0)
      {
        commentDiv = $(commentDiv).prependTo(comments.find('.comment-thread'));
      }
      else
      {
        commentDiv = $(commentDiv).appendTo(comments.find('.comment-thread'));
      }

      if($('select[name="comment_sorter"] option:selected').val() == "ph" && $(message).find('employer').length == 0)
      {
        commentDiv.fadeOut();
      }

      comments.find('.comment-thread').children('b').remove();
      comments.siblings('.message-box').slideDown();

      // Only works in freelance
      try
      {
        comments.find('.comment-thread').scrollToEnd();
      }
      catch(e) {}
    }

    linkReplace(commentDiv);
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

function receivePresenceHandler(presence)
{
  try
  {
    var from = $(presence).attr('from');
    var matches =/([-\d]+)@[^\/]+\/(.*)/.exec(from);
    if(matches.length < 3)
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

function replaceUserNames(element)
{
  // Usernames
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


function replaceEntryNumbers(element)
{
  // Contest Entries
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

  $('.tooltip-comment').each(function()
  {
    $(this).qtip("destroy");
    $(this).qtip({ content: $(this).next('.hidden').html(), position: { my: 'bottom center', at: 'top center', adjust: { method: "flip flip" }, viewport: $(window) }, style: { classes: 'ui-tooltip-light ui-tooltip-rounded' } });
  });
}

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

    $('.tooltip-comment').each(function()
    {
      $(this).qtip("destroy");
      $(this).qtip({ content: $(this).next('.hidden').html(), position: { my: 'bottom center', at: 'top center', adjust: { method: "flip flip" }, viewport: $(window) }, style: { classes: 'ui-tooltip-light ui-tooltip-rounded' } });
    });
  }, 'json');
};

function getRoomID(form)
{
  form = $(form);
  var project_id = form.find('input[name="system_project_id"]').val();
  var employer_id = form.find('input[name="employer_id"]').val();
  var freelancer_id ='';
  if(form.find('input[name="freelancer_id"]').length > 0)
  {
    freelancer_id = form.find('input[name="freelancer_id"]').val();
  }

  var room_id = project_id+"-"+employer_id;
  if(freelancer_id != "")
  {
    room_id += "-" + freelancer_id;
  }

  return room_id;
}

function fileTooLarge(filename, filesize)
{
  alert("The file "+filename+" is larger than 20mb and wasn't uploaded.");
}

$(function()
{
  $('form[name="message-box"]').each(function(index, element)
  {
    XMPPJoinRoom(getRoomID(element), receiveMessageHandler, receivePresenceHandler);
  });

  var AJAXInProgress = false;
  $('a.btn-submit').click(function(ev)
  {
    ev.preventDefault();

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

    if(!(/\S/.test(message) || uploadFile))
    {
      return;
    }

    if (forceCommentAjax || (uploadFile && typeof FileReader == "undefined"))
    {
      // AJAXSubmit fallback
      if( AJAXInProgress ) return;
      AJAXInProgress = true;

      $('#ajax-loader').modal({close: false ,containerCss: { maxHeight: 50, maxWidth: 50}});

      form.ajaxSubmit(
      {
        url: $('#base_url').val() + 'ajax/saveComment/',
        dataType: 'json',
        success: function(data)
        {
          $.modal.close();
          AJAXInProgress = false;

          if(data.success == true && data.commentID)
          {
            XMPPSendCommentNotification(getRoomID(form), data.commentID);
            form.find('textarea[name="body"]').val('');
            form.find('img.delete-icon').parent().remove();
          }

          // force reload after comment submit for browser compatibility
          if (forceCommentAjaxReload)
          {
            window.location.reload();
          }

        },
        error: function()
        {
          $.modal.close();
          AJAXInProgress = false;

          // force reload after comment submit for browser compatibility
          if (forceCommentAjaxReload)
          {
            window.location.reload();
          }

        }
      });
    }
    else
    {
      $('#ajax-loader').modal({close: false ,containerCss: { maxHeight: 50, maxWidth: 50}});
      $(form.find('input[name="attachment[]"]')).each(function(index, element)
      {
        if($(element).val() != "")
        {
          XMPPReadFile(element);
        }
      });

      if(!XMPPSendComment(getRoomID(form), message))
      {
        $.modal.close();
        $.fallr('show', { content: "Could not send message. Please try to send it again or reload the page." });
      }
      else
      {
        form.find('textarea[name="body"]').val('');
        form.find('img.delete-icon').parent().remove();
      }
    }
  });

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
      $(this).closest('div.fileinputs').append('<div id="file">'+
        '<span class = "freelancer-attachment icon-attachment span-3 last">'+
          '<span class = "bold">Attachment</span> <span class="hint">(Max 20MB)</span>'+
        '</span>'+
        '<input name = "attachment[]" type="file" class="file" />'+
      '</div>');
      $(this).css({'visibility':'hidden'});
      $(this).siblings('.freelancer-attachment').remove();
      var filename = $(this).val();
      filename = filename.substring(filename.lastIndexOf('\\')+1);
      var deleteIcon ='<img class="delete-icon" src = "/application/images/icon/list-item-delete.png"> ';
      $(this).parent().prepend(deleteIcon+filename);
    }
  });

  // File Upload Delete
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

    var form = $(this).parents('.comments').siblings('form.message-box');
    XMPPDeleteComment(getRoomID(form), commentID);
  });
});
