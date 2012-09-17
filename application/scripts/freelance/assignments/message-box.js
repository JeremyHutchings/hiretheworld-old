$(function(){
  var inProgress = false;
  $('a.btn-submit').click(function(ev){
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
        // Tell Openfire that we did an AJAX comment submit so it can forward to message to everyone else
        XMPPSendCommentNotification(getRoomID(form), data.commentID, data.files);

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
});
