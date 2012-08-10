$(function(){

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

    if(nameFound>1){
      $(this).val('');
      $('div#error-box').html("You have already selected this file!");
    }else{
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

  $('img.delete-icon').live('click',function(ev){
          $(this).parent().remove();
  });

  var inProgress = false;
  $('a.btn-submit').click(function(ev)
  {
    ev.preventDefault();
    $('div#error-box').html("&nbsp;");

    if( inProgress ) return;
    inProgress = true;

    var form = $(this).parents('form#message-box');
    var loader = $('#ajax-loader-local');
    var files = form.parent().siblings('div#files');
    var errorBox = form.parent().find('div#error-box');

    loader.show();
    form.ajaxSubmit({
      dataType: 'json',
      success: function(data) {
        loader.hide();
        inProgress = false;
        if(data.success == true) {

          updateMessage();
          form.find('.body').val('');

          $('img.delete-icon').each(function(e) {
            $(this).parent().remove();
          });
          $('input[name="attachment"]').val('');
          errorBox.html('&nbsp');
          $('input[name ="upfront_percent"]').val('');
        }
        else {
          var base_url = $('#base_url').val();
          if( data.action == 'login' ) window.location = base_url+'/users/login';
          else errorBox.html(data.message);
        }
        form.find('.ok').removeClass('ok');
      },
      error: function(){loader.hide();form.find('.ok').removeClass('ok');inProgress = false;}
    });
  });

$('form[name="message-box"]').each(function(index, element)
  {
    var project_id = $(element).find('input[name="system_project_id"]').val();
    var employer_id = $(element).find('input[name="employer_id"]').val();
    var freelancer_id = $(element).find('input[name="freelancer_id"]').val();

    XMPPJoinRoom(project_id+"-"+employer_id+"-"+freelancer_id, function(message)
      {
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
        
        if($('input#auth-is-admin').val() == 1)
        {
          if($(message).find('employer').length > 0)
          {
            classes.push("employer");
          }
          else if($(message).find('freelancer').length > 0)
          {
            classes.push("contractor");
          } 
          else if($(message).find('admin').length > 0)
          {
            classes.push("admin");
            displayName = displayName+' (Administrator)';
          }
        }
        else
        {
          if(user == $('input#username').val())
          {
            classes.push('owner');
            displayName = 'You';
          }
          else if($(message).find('admin').length > 0)
          {
            classes.push("admin");
            displayName = displayName+' (Administrator)';
          }
          else
          {
            classes.push('respondent');
          }
        }

        var commentDiv = '<div class="comment append-bottom"><div class="'+classes.join(' ')+'">'+displayName+' said ('+time+'):</div><div>'+body+'</div>';
        $(message).find("file").each(function(key, file)
        {
          file = $(file);
          var link = file.text();
          var filename = file.attr('filename');
          commentDiv += '<a href="'+link+'" title="Download '+filename+'" id="comment-file" class="icon-download" target="_blank">Download '+filename+'</a>';
        });
        commentDiv += '</div>';

        $('input[name="freelancer_id"][value="'+freelancer+'"]').parents('form#message-box').siblings('.interview').find('.comment').parent().append(commentDiv);
        $('.interview-thread').scrollToEnd();
        return true;
      });
  });

});
