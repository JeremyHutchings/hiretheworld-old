$(function(){
  var base_url = $('#base_url').val();
  var assignment_id = $('input[name="assignment_id"]').val();

   $('a.btn-upload').click(function(ev){
    ev.preventDefault();
     if ($("div#uploads").is(":hidden")) {
      $("div#uploads").slideDown();
      $("div#files").animate({ 'marginTop': "0px"});
    } else {
      $("div#uploads").slideUp();
      $("div#files").animate({ 'marginTop':'18px'});
    }
  });

  $('input[name = "attachment\\[\\]"]').live('change',function(ev){
      $(this).closest('div.fileinputs').append('<div id="file"><input name = "attachment[]" type="file" class="file" /></div>');
      $(this).css({'visibility':'hidden'});
      var filename = $(this).val();
      filename = filename.substring(filename.lastIndexOf('\\')+1);
      var deleteIcon ='<img id="delete-icon" src = "/application/images/icon/list-item-delete.png"> ';
      $(this).parent().prepend(deleteIcon+filename);
  });

  $('img#delete-icon').live('click',function(ev){
          $(this).parent().remove();
  });

  var inProgress = false;
  $('a.btn-submit').click(function(ev){
    ev.preventDefault();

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
          var ts = new Date().getTime();
          $('div#files').load(base_url+'freelance/assignments/files/'+assignment_id+' div#files table', {NoCache: ts}, function(data){
            form.find('.body').val('');
          });
          $('input[name="attachment"]').val('');
          $('span#upload-file-name').html('');
          $('span#delete-file-icon').hide();
          errorBox.html('&nbsp');
          $('input[name ="upfront_percent"]').val('');
        }
        else {
          if( data.action == 'login' ) window.location = base_url+'/users/login';
          else errorBox.html(data.message);
        }
        form.find('.ok').removeClass('ok');
      },
      error: function(){loader.hide();form.find('.ok').removeClass('ok');inProgress = false;}
    });
  });
});
