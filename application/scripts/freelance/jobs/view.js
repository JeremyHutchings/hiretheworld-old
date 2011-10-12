$(function(){  
  $('a.reject').click(function(ev){
    if( !confirm('Are you sure you want to reject this invitation?') )
      ev.preventDefault();
  });

  $('a.rejectApplication').click(function(ev){
    if( !confirm('Are you sure you want to reject this application?') )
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
  
  $('div#coverletter-content').each(function(index){
    var self = this;
    var allowedHeight = $(this).parent().height()-$(this).parent().find('div#application-header').height()-38;
    var originalHeight = $(this).height()-20;
    var currentHeight = 0;

    var fncExpand = function(ev){
      ev.preventDefault();
      currentHeight = $(self).height()-20;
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

  $('a.btn-send').click(function(ev)
  {
    ev.preventDefault();
    var form = $(this).parents('form#message-box');
    form.ajaxSubmit({
      success: function(data) {
        form.parent().find('div.interview').html(data).change();
        form.find('.body').val('');
      }
    });
  });

  $('a.hire-button').click(function(ev)
  {
    ev.preventDefault();
    var leftCol = $(this).parents('div#candidate').find('div#left-col');
    var hire = $(this).parents('div#candidate').find('div#hire-page');
    leftCol.ajaxSubmit({
      success: function(data) {
        leftCol.html(data).change();
        hire.val('');
      }
    });
  });

  $('div.interview').change(function(ev){
    $(this).scrollTop($(this).find('div.interview-thread').height());
  }).change();
});

// allows the freelancer to close the box on the freelance/jobs/view page if the employer included an invite message 
$('.notification-message-x').live('click',function(ev)
{
  ev.preventDefault();
  $(this).parent().hide();
});
