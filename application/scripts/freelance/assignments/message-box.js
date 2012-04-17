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
  $('a.btn-submit').click(function(ev){
    ev.preventDefault();
    $('div#error-box').html("&nbsp;");

    if( inProgress ) return;
    inProgress = true;

    var form = $(this).parents('form#message-box');
    var loader = form.parent().find('#ajax-loader-local');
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
});
