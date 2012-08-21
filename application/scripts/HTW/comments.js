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
    var matches =/([-\d]+)@[^\/]+\/(.*)/.exec(from);
    if(matches.length == 0)
    {
      return true;
    }
    var freelancer = matches[1].split("-");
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
      displayName = 'You';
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

    var comments = $('input[name="freelancer_id"][value="'+freelancer+'"]').parents('form.message-box').siblings('.comments');  
    if(comments.length != 0)
    {
      // Freelance (interview/workroom)
      commentDiv = $(commentDiv).appendTo(comments.find('.comment-thread'));
      comments.find('.comment-thread').children('b').remove();
      comments.siblings('.interview').find('.message-box').slideDown();
      comments.find('.comment-thread').scrollToEnd();
    }
    else if($('.contest .comments').length != 0)
    {
      // Contest
      comments = $('.contest .comments');
      if($('#current_sorter').length > 0 && $('#current_sorter').val() == 'asc')
      {
        commentDiv = $(commentDiv).appendTo(comments.find('.comment-thread'));
      }
      else
      {
        commentDiv = $(commentDiv).prependTo(comments.find('.comment-thread'));
      }
    }
    else if($('#files').length != 0)
    {
      $(message).find("file").each(function(key, file)
      {
        file = $(file);
        var link = file.text();
        var filename = file.attr('filename');
        var fileDiv = 
        '<tr>'+
          '<td class="t-user">'+
            $(message).find('user_display_name').text()+
          '</td>'+
          '<td class="t-date date">'+
            time+
          '</td>'+
          '<td class="t-file">'+
            '<a href="'+link+'" title="Download '+filename+'" id="comment-file" class="icon-file-generic" target="_blank">'+
              filename+
            '</a>'+
          '</td>'+
        '</tr>';
        $('#files').find('tbody').append(fileDiv);
      });
    }

    linkReplace(commentDiv);
  }
  catch(e)
  {
    console.Log(e);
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
    console.Log(e);
  }
  finally
  {
    return true;
  }
}

function linkReplace(element)
{
  // Usernames
  var re = /\@[^\s<>]+/gm;
  var str = element.html();
  while(u = re.exec(str))
  {
    username = u[0];
    if(username in userProfileCache)
    {
      if(userProfileCache[username] != null)
      {
        element.html(element.html().replace(new RegExp(username, 'gm'), userProfileCache[username]));
      }
    }
    else
    {
      userProfileCache[username] = null;
      var ajaxProfileFunction = function(username)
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
          element.html(element.html().replace(new RegExp(username, 'gm'), userProfileCache[username]));
        }, 'json');
      };
      ajaxProfileFunction(username);
    }
  }

  // Contest Entries
  var re = /#\d+/gm;
  var str = element.html();
  while(e = re.exec(str))
  {
    entry = e[0];

    if(entry in entryCache)
    {
      if(entryCache[entry] != null)
      {
        element.html(element.html().replace(new RegExp(entry, 'gm'), entryCache[entry]));
      }
    }
    else
    {
      entryCache[entry] = null;
      var ajaxEntryFunction = function(entry)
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
          element.html(element.html().replace(new RegExp(entry, 'gm'), entryCache[entry]));
          
          $('.tooltip-comment').each(function()
          {
            $(this).qtip("destroy");
            $(this).qtip({ content: $(this).next('.hidden').html(), position: { my: 'bottom center', at: 'top center', adjust: { method: "flip flip" }, viewport: $(window) }, style: { classes: 'ui-tooltip-light ui-tooltip-rounded' } });
          });

        }, 'json');
      };
      ajaxEntryFunction(entry);
    }
  }
}

$(function() 
{
  $('form[name="message-box"]').each(function(index, element)
  {
    var project_id = $(element).find('input[name="system_project_id"]').val();
    var employer_id = $(element).find('input[name="employer_id"]').val();
    var freelancer_id ='';
    if($(element).find('input[name="freelancer_id"]').length > 0)
    {
      freelancer_id = $(element).find('input[name="freelancer_id"]').val();
    }

    var room_id = project_id+"-"+employer_id;
    if(freelancer_id != "")
    {
      room_id += "-" + freelancer_id;
    }

    XMPPJoinRoom(room_id, receiveMessageHandler, receivePresenceHandler);
  });

  $('a.btn-submit').click(function(ev) 
  {
    ev.preventDefault();

    var form = $(this).parents('form.message-box');
    // Don't let freelancers start the converstation
    if( $(this).parents('.application-form').length > 0 && form.siblings('.comments').find('.comment-thread').children('b').length > 0)
    {
      return;
    }

    var uploadFile = false;
    $(form.find('input[name="attachment[]"]')).each(function(index, element)
    {
      if($(element).val() != "")
      {
        XMPPReadFile(element);
        uploadFile = true;        
      }
    });

    var message = form.find('textarea[name="body"]').val();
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

    if(message != "" || uploadFile)
    {
      XMPPSendComment(room_id, message);
    }

    form.find('textarea[name="body"]').val('');

    form.find('img.delete-icon').parent().remove();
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
          '<span class = "bold">Attachment</span> <span class="hint">(Max 50MB)</span>'+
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
  $('.comment img.delete-icon').live('click',function(ev)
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

    XMPPDeleteComment(room_id, commentID);
  });
});
