$(function(){
  $('ul#tabs li#overview').addClass('current');
  $('a.portfolio-detail').click(function(ev){
    ev.preventDefault();
    var id = $(this).parents('#portfolio-box').find('input[name="field_id"]').val();
    var parent = $(this).parents('#section-container');
    $.getJSON($('#base_url').val()+'users/openPortfolioItem/'+id, function(data)
    {
      parent.hide();
      parent.next('#portfolio-detail').html(data.view).show();

      var image = $('div#image-container').find('img');
      console.log(image.width());
      $('a#show-portfolio').click(function(ev){
        ev.preventDefault();
        parent.show();
        parent.next('#portfolio-detail').html('').hide();
      });
    });
  });

  $('ul#tabs li').click(function(ev){
    ev.preventDefault();
    $(this).parent().find('li').removeClass('current');
    $(this).addClass('current');
    $('div.page-container').hide();
    var name = $(this).attr('id');
    $(this).parents('div#page-header').nextAll('div.page-container#'+name).show();
    if(name == 'overview')
      $('div#sidebar-container').show(); 
    else if(name == 'feedback'){
      $('div#sidebar-container.portfolio').show();
      $('div#sidebar-container.feedback').hide(); 
    }
    else
      $('div#sidebar-container').hide(); 
      
  }); 

  $('div.instance-title.tooltip-hover').live('mouseover', function(){
    var link = $(this).prev('input[name="img_link"]').val().replace(/&amp;/g, '&');
    $(this).next('div.tooltip').find('div#image').html($('<img />', { src: link }));
  });

  $('div.instance-title.tooltip-hover').tooltip({
    position: 'top center',
    offset: [-20,0],
    relative: true
  }).dynamic();

  $('a.view-tabs').click(function(ev){
    ev.preventDefault();
    $('ul#tabs li#'+$(this).attr('id')).click();
  });

  $('a.invite-button').click(function(ev){
    ev.preventDefault();
    $(this).hide();
    $('div#invite-box').show();
  });

  $('a.cancel-invitation').click(function(ev){
    ev.preventDefault();
    $('a.invite-button').show();
    $('div#invite-box').hide();
  });

  $('a.invited-x').click(function(ev){
    ev.preventDefault();
    $(this).parent().hide();
  });

  $('a.send-invitation').click(function(ev){
    ev.preventDefault();
    if($(this).hasClass('disabled'))
      return;
    $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
    var candidate_id = $('input[name="candidate_id"]').val();
    var job_id = $('select[name="job_id"]').val();
    var invMsg = $('textarea[name="invite_msg"]').val();
    var url = $('#base_url').val() + 'freelance/jobs/invite/' + candidate_id + '/' + job_id;
    var job_name = $('select[name="job_id"] option:selected').text();
    var self = $(this);
    console.log('ahshss');
    $.getJSON(url, {msg: invMsg}, function(data){
        if( data === true )
        {
          invite_msg = 'Invited to \"<a href="'+$('#base_url').val()+'freelance/jobs/view/'+job_id+'/invited/#applicants">'+job_name+'</a>\"<br />';
          $('div.invited-message-box').append(invite_msg).show();
          // remove option from dropdown menu to prevent employer from re-inviting freelancer without refreshing
          $('select[name="job_id"] option:selected').remove();
          // clear message text
          $('textarea[name="invite_msg"]').val("");
          // hides invite buttons (except for invited message) if no more jobs ("Select One ..." option always there)
          if( $('select[name="job_id"] option').size() == 1 )
          {
            $('div#invite-box').slideUp();
          }
        }
        $.modal.close();
      }
    );
  });

  $('select[name="job_id"]').change(function(ev)
  {
    var job_id = $(this).val();
    if (job_id){
      var url = $('#base_url').val()+'users/inviteContractor/' + job_id;
      $.get(url, function(data)
      {
        if(data == 3){
          $('a.send-invitation').addClass('disabled');
          $('a.send-invitation').parent().removeClass('append-bottom');
          $('div#disabled-tooltip').show();
        }else {
          $('a.send-invitation').removeClass('disabled');
          $('a.send-invitation').parent().addClass('append-bottom');
          $('div#disabled-tooltip').hide();
        }
      });
    }
  });
})