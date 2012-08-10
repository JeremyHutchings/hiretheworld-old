
// Return true so we aren't removed from the list of handlers
function receiveMessageHandler(message)
{
  var base_url = $('#base_url').val();

  var from = $(message).attr('from');
  var matches =/\d+-(\d+)@[^\/]+\/(.*)/.exec(from);
  if(matches.length == 0)
  {
    return;
  }
  var freelancer = matches[1];
  var user = matches[2];
  var time = $(message).find('time').text();
  var body = $(message).find('body').text();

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
    displayName = 'You';
    user_highlight_text = "YOU";
  }

  var commentDiv = 
    '<div class="comment append-bottom">'+
      '<div class="comment-avatar">'+
        '<a rel="author" href="'+base_url+'/profile/'+user+'/">'+
          '<img src="<?= $user->avatar(35) ?>" alt="Avatar of '+displayName+'">'+
        '</a>'+
      '</div>'+
      '<div class="last box '+classes.join(' ')+'">'+
        '<div class="comment-header">'+
          '<a rel="author" href="'+base_url+'/profile/'+user+'/">'+
            displayName+
          '</a>'+
          '<span>'+
            user_highlight_text+
          '</span>'+
          '<p class="comment-time right">'+
            time+
          '</p>'+
        '</div>'+
        '<hr>'+
        '<div>'+
          body+
        '</div>';

  $('input[name="freelancer_id"][value="'+freelancer+'"]').parents('form#message-box').siblings('.comments').find('.comment').parent().append(commentDiv);
  $('input[name="freelancer_id"][value="'+freelancer+'"]').parents('form#message-box').siblings('.comments').find('.comment-thread').children('b').remove();
  $('.comment-thread').scrollToEnd();
  return true;
}

$(function() 
{
  $('form[name="message-box"]').each(function(index, element)
  {
    var project_id = $(element).find('input[name="system_project_id"]').val();
    var employer_id = $(element).find('input[name="employer_id"]').val();
    var freelancer_id = $(element).find('input[name="freelancer_id"]').val();

    var room_id = project_id+"-"+employer_id;
    if(freelancer_id != "")
    {
      room_id += "-" + freelancer_id;
    }

    XMPPJoinRoom(room_id, receiveMessageHandler);
  });

  $('a.btn-submit').click(function(ev) 
  {
    ev.preventDefault();

    var uploadFile = false;
    var form = $(this).parents('form#message-box');
    if(form.find('input[name="attachment"]').val() != '')
    {
      XMPPReadFile(form.find('input[name="attachment"]')[0]);
      uploadFile = true;
    }

    var message = form.find('textarea[name="body"]').val();
    var project_id = form.find('input[name="system_project_id"]').val();
    var employer_id = form.find('input[name="employer_id"]').val();
    var freelancer_id = form.find('input[name="freelancer_id"]').val();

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
    form.find('span#delete-file-icon').click();
  });
});
