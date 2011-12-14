$(function(){
  var base_url = $('#base_url').val();

  $('form#hire-page').validate();

  $('a.reject').click(function(ev){
    if( !confirm('Are you sure you want to reject this invitation?') )
      ev.preventDefault();
  });

  $('a#decline-link').click(function(ev){
    if( !confirm('Are you sure you want to decline this application?') )
      ev.preventDefault();
  });

  $('a.close').click(function(ev){
    if( !confirm('Are you sure you want to close this job?') )
      ev.preventDefault();
  });

  $('a.delete').click(function(ev){
    if( !confirm('Are you sure you want to delete this job?') )
      ev.preventDefault();
  });

  $('div#expand-collapse').click(function(ev){
    ev.preventDefault();
    var page = $(this).parents('div#candidate').find('div#collapse');
    if(page.is(":visible")){
      $(this).html('<div class = "span-4"><a href = "#" id = "head">Expand Full Application</a></div><div class = "toggler span-2"></div>');
      page.hide('fast');
    }
    else
    {
      $(this).html('<div class = "span-4"><a href = "#" id = "head">Collapse Full Application</a></div><div class = "toggler span-2"></div>');
      page.show('fast');
      $(this).parents('div#candidate').find('div.interview').scrollTop($(this).parents('div#candidate').find('div.interview-thread').height());
    }

  });

  $('div#coverletter-content').each(function(index){
    var self = this;

    var allowedHeight = $(this).parents('div#left-col').height()-$(this).parents('div#left-col').find('div#application-header').height()-58;
    var originalHeight = $(this).height()-20;
    var currentHeight = 0;
    var fncExpand = function(ev){
      ev.preventDefault();
      currentHeight = $(self).height();
      if(currentHeight > allowedHeight){
        currentHeight = allowedHeight;
        $(self).next('a#read-more').html('Read More');
      }
      else {
        currentHeight = originalHeight;
        $(self).next('a#read-more').html('Close');
      }
      $(self).height(currentHeight);
    }

    if( originalHeight > allowedHeight ){
      currentHeight = allowedHeight;
      $(this).height(currentHeight);
      $(this).next('a#read-more').show().click(fncExpand);
    }
  });

  $('.pending').qtip({
    content: $('.pending').next('.pending-content').html(),
    style: {
      classes: 'ui-tooltip-dark ui-tooltip-tipsy'
    },
    position: {
      my: 'right center',
      at: 'left center',
      adjust: {x : -80, y: 0},
    },
    show: 'mouseover',
    hide: {
      event: 'mouseout',
      delay: 2000
    }
  });

  $('.invite').qtip({
    content: $('.invite').next('.invite-content').html(),
    style: {
      classes: 'ui-tooltip-dark ui-tooltip-tipsy'
    },
    position: {
      my: 'top center',
      at: 'bottom center',
      adjust: {x : 0, y: 4}
    },
    show: 'mouseover',
    hide: 'mouseout'
  });

  $('input[name="provider_title"]').qtip({
    content: 'Ex. Art Director, Junior Writer, Data Entry Assistant',
    style: {
      classes: 'ui-tooltip-dark ui-tooltip-tipsy'
    },
    position: {
      my: 'left center',
      at: 'right center'
    },
    show: 'focus',
    hide: 'blur'
  });

  $('a.btn-send').click(function(ev)
  {
    ev.preventDefault();
    var form = $(this).parents('form#message-box');
    var loader = form.parent().find('#ajax-loader-local');
    var msgs = form.parent().find('div.interview');
    var application_id = form.find('input[name = "application_id"]').val();
    var job_id = form.find('input[name = "job_id"]').val();
    var errorBox = form.parent().find('div#error-box');
    loader.show();
    msgs.change();
    form.ajaxSubmit({
      dataType: 'json',
      success: function(data) {
        loader.hide();
        if(data.success == true) {
          var ts = new Date().getTime();
          $.get(base_url+'freelance/applications/interviewThread/'+job_id+'/'+application_id, {NoCache: ts}, function(data){
            msgs.html(data).change();
            form.find('.body').val('');
          });
          form.find('input[name="attachment"]').val('');
          form.find('span#upload-file-name').html('');
          form.find('span#delete-file-icon').hide();
          errorBox.html('&nbsp');
        }
        else {
          if( data.action == 'login') window.location = base_url+'/users/login';
          else errorBox.html(data.message);
        }
      },
      error: function(){loader.hide();}
    });
  });


  $('a.offer-contract-button').click(function(ev){
    ev.preventDefault();
    var form = $(this).parents('form#message-box');
    var loader = form.parent().find('#ajax-loader-local');
    var msgs = form.parent().find('div.interview');
    var contract = $(this).parents('div#candidate').find('form#hire-page');
    $(contract).submit();

  })

  $('a#hire-button').click(function(ev)
  {
    ev.preventDefault();
    var leftCol = $(this).parents('div#candidate').find('div#left-col');
    var rightCol = $(this).parents('div#candidate').find('div#right-col');
    var coverletter = $(this).parents('div#candidate').find('div#left-col').find('div#coverletter');
    var hire = $(this).parents('div#candidate').find('div#left-col').find('form#hire-page');

    $(this).hide();
    coverletter.hide();
    hire.show();
    leftCol.find('div#hire-action').show();
    rightCol.find('a.btn-send').hide();
  });

  $('a.cancel-hire-button').click(function(ev)
  {
    ev.preventDefault();
    var leftCol = $(this).parents('div#candidate').find('div#left-col');
    var rightCol = $(this).parents('div#candidate').find('div#right-col');
    var coverletter = $(this).parents('div#candidate').find('div#left-col').find('div#coverletter');
    var hire = $(this).parents('div#candidate').find('div#left-col').find('form#hire-page');

    $(this).parent().hide();
    coverletter.show();
    hire.hide()
    // change the left column height, show hire action button
    // change interview


    rightCol.parents('div#candidate').find('a#hire-button').show();
    rightCol.find('a.btn-send').show();
  });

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

  $('span#delete-file-icon').live('click',function(ev)
    {
      var fileinputs = $(this).parents('div.fileinputs');
      fileinputs.find('input[name = "attachment"]').val('');
      fileinputs.find('span#upload-file-name').html('');
      $(this).hide();
    })
});

// allows the freelancer to close the box on the freelance/jobs/view page if the employer included an invite message
$('.notification-message-x').live('click',function(ev)
{
  ev.preventDefault();
  $(this).parent().hide();
});
