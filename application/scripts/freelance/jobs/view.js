$(function(){
  var base_url = $('#base_url').val();

  $('.disabled-edit').qtip({
    content: $('.disabled-edit-help'),
    style: { 
    classes: 'ui-tooltip-white ui-tooltip-rounded'},
    position: {
      my: 'top center',
      at: 'bottom center',
    },
   show: 'mouseover',
      hide: {
        fixed: true,
        delay: 100
      }
  });
  $('.disabled-edit').click(function (ev) { ev.preventDefault();});


  // For if making a job private is locked.
  $('.links .locked').attr('href', '#');

  $('.links .locked').qtip({
    style: {
      classes: 'ui-tooltip-dark ui-tooltip-tipsy'
    },
    position: {
      my: 'top center',
      at: 'bottom center',
      adjust: {x : -2, y: 0}
    },
    show: 'mouseover',
    hide: {
      event: 'mouseout'
    }
  });

  $('.links .locked').click(function(ev){
      ev.preventDefault();
  });

  if( $('.mkt-header').length )
    pushEvent('Visited a Job Page MKT Banner');

  $('form#formcomment-form').validate();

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

  $('a#expand-collapse').click(function(ev){
    ev.preventDefault();
    var page = $(this).parents('div.candidate').find('div#collapse');
    if(page.is(":visible")){
      $(this).removeClass('icon-collapse-right').addClass('icon-expand-right');
      page.hide('fast');
    }
    else
    {
      $(this).removeClass('icon-expand-right').addClass('icon-collapse-right');
      page.show('fast');
      var c = $(this).parents('div.candidate');
      c.find('div.interview').scrollToEnd();
    }
  });

  $('.pending-project').qtip({
    content: $('.pending-project').next('.pending-content').html(),
    style: {
      classes: 'ui-tooltip-dark ui-tooltip-tipsy'
    },
    position: {
      my: 'right center',
      at: 'left center',
      adjust: {x : -2, y: 0}
    },
    show: 'mouseover',
    hide: {
      event: 'mouseout',
      delay: 2000
    }
  });

  $('a.invite').click(function (ev) {
    ev.preventDefault();
    $(this).parents('form').submit();
  });

  $('.invite').qtip({
    content: $('.invite').next('.invite-content').html(),
    style: {
      classes: 'ui-tooltip-dark ui-tooltip-tipsy'
    },
    position: {
      my: 'top center',
      at: 'bottom center',
      adjust: {x : 0, y: 2}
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

  var inProgress = false;
  $('a.btn-submit').click(function(ev) {
    ev.preventDefault();

    if( inProgress ) return;
    inProgress = true;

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
        inProgress = false;
        if(data.success == true) {
          var ts = new Date().getTime();
          $.get(base_url+'freelance/applications/interviewThread/'+job_id+'/'+application_id+'/', {NoCache: ts}, function(data){
            msgs.find('div.interview-thread').html(data);
            msgs.find('div.interview-thread').scrollToEnd();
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
      error: function(){loader.hide();inProgress = false;}
    });
  });

  $('a.offer-contract-button').click(function(ev){
    ev.preventDefault();
    var form = $(this).parents('form#message-box');
    var loader = form.parent().find('#ajax-loader-local');
    var msgs = form.parent().find('div.interview');
    var contract = $(this).parents('div.candidate').find('form#hire-page');
    $(contract).submit();

  })

  $('a#hire-button').click(function(ev)
  {
    ev.preventDefault();
    var leftCol = $(this).parents('div.candidate').find('div.left-col');
    var rightCol = $(this).parents('div.candidate').find('div.right-col');
    var coverletter = $(this).parents('div.candidate').find('div.right-col').find('div.coverletter');
    var hire = $(this).parents('div.candidate').find('div.right-col').find('form#hire-page');

    $(this).hide();
    coverletter.hide();
    hire.show();
    rightCol.find('div#hire-action').show();
    leftCol.find('a.btn-submit').hide();
  });

  $('a.cancel-hire-button').click(function(ev)
  {
    ev.preventDefault();
    var leftCol = $(this).parents('div.candidate').find('div.left-col');
    var rightCol = $(this).parents('div.candidate').find('div.right-col');
    var coverletter = $(this).parents('div.candidate').find('div.right-col').find('div.coverletter');
    var hire = $(this).parents('div.candidate').find('div.right-col').find('form#hire-page');

    $(this).parent().hide();
    coverletter.show();
    hire.hide()
    // change the left column height, show hire action button
    // change interview

    leftCol.parents('div.candidate').find('a#hire-button').show();
    leftCol.find('a.btn-submit').show();
  });

  // Change the height of the interview thread
  $('.candidate').each(function()
  {
    var height = 360;
    if( $(this).find('.message-box').length )
    {
      height = 220;
    }
    var interview_thread = $(this).find('.interview-thread');

    // Rejected/withdrawn/declined applicant's dont have an interview box
    if( interview_thread.length )
    {
      interview_thread.htwScroll({height: height + 'px', width: '475px'});

      // Scroll to the end only if we have more than 1 comment
      if( $('.comment', this).length > 1 )
        interview_thread.scrollToEnd();
    }
  });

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
  });

  $('a.btn-post-comment').click(function(ev)
  {
    //Proper Validation
    ev.preventDefault();
    $(this).parents('form').submit();
  });

  $('a.icon-reply').each(function()
  {
    $(this).click(function(ev)
    {
      ev.preventDefault();

      $(this).parent().parent().find('form.reply-form').slideToggle();
    });
  });
});

// allows the freelancer to close the box on the freelance/jobs/view page if the employer included an invite message
$('.notification-message-x').live('click',function(ev)
{
  ev.preventDefault();
  $(this).parent().hide();
});

// Display the fallr for incentives sharing
// If there is a incentives-form element present
// then display a slightly different fallr
$('.incentives-link').live('click', function(ev) {
  var content = $(this).next('.fallr-incentives-content').html();
  if( $('#incentives-form').length ) {
    $('#fallr-wrapper #incentives-form').validate();
    ev.preventDefault();
    $.fallr('show', {
      content: content,
      width: 450,
      closeKey: true,
      closeOverlay: true,
      buttons: {
         button1: { text: 'Submit', onclick: submitIncentivesForm },
         button2: { text: 'Cancel' }
      }
    });

    // I have to force a click on the labels to
    // select the radio button , because fallr
    // copies the content of the div and we now
    // have two ids on the page
    $('#fallr-wrapper label').live('click', function(ev) {
      $(this).prev('input[type="radio"]').attr('checked', true);
    });
  }
  else {
    $.fallr('show', { content: content, width: 450, closeKey: true, closeOverlay: true } );
  }
});
var submitIncentivesForm = function() {
  if( $('#fallr-wrapper #incentives-form').valid() )
    $('#fallr-wrapper #incentives-form').submit();
};


