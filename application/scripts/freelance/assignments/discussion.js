$(function(){
  var base_url = $('#base_url').val();
  var job_id = $('input[name="job_id"]').val();
  var application_id = $('input[name="application_id"]').val();

	$('div.interview').change(function(ev){
    $(this).scrollTop($(this).find('div.interview-thread').height()+30);
  }).change();

  $('input[name = "attachment"]').change(function(ev){
    var fileinputs = $(this).parents('div.fileinputs');
    var filename = $(this).val();
    filename = filename.substring(filename.lastIndexOf('\\')+1)
    var displayname = fileinputs.find('span#upload-file-name');
    var icon = fileinputs.find('span#delete-file-icon');
    displayname.html(filename);
    displayname.show();
    icon.show();
  });

  $('span#delete-file-icon').live('click',function(ev){
    var fileinputs = $(this).parents('div.fileinputs');
    fileinputs.find('input[name = "attachment"]').val('');
    fileinputs.find('span#upload-file-name').html('');
    $(this).hide();
  });

  var inProgress = false;
  $('a.btn-submit').click(function(ev){
    ev.preventDefault();

    if( inProgress ) return;
    inProgress = true;

    var form = $(this).parents('form#message-box');
    var loader = form.parent().find('#ajax-loader-local');
    var msgs = form.parent().find('div.interview');
    var errorBox = form.parent().find('div#error-box');

    loader.show();
    msgs.change();

	  form.ajaxSubmit({
      dataType: 'json',
      success: function(data) {
        loader.hide();
        inProgress = false;
        if(data.success == true) {
          var ts = new Date().getTime();
          $.get(base_url+'freelance/applications/interviewThread/'+job_id+'/'+application_id, {NoCache: ts}, function(data){
            msgs.find('div.interview-thread').html(data).change();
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
