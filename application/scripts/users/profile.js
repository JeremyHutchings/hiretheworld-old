var hash;
if(window.location.hash == '#overview' || window.location.hash == '#feedback' || window.location.hash == '#portfolio' || window.location.hash == '#hire-me')
{
  hash = window.location.hash;
  window.location.hash = '';
}

$(function(){

  $('ul#tabs li#overview').addClass('current');


  $('#hire-me.action-tab').live('click', function(ev){
    ev.preventDefault();
    var name = $(this).attr('id');
    window.History.pushState({state:name}, null, '?'+name);
  });

  $('a.portfolio-detail').live('click', function(ev){
    ev.preventDefault();
    var id = $(this).parents('.portfolio-box').find('input[name="field_id"]').val();
    var parent = $(this).parents('#section-container');
    $.getJSON($('#base_url').val()+'users/openPortfolioItem/'+id, function(data)
    {
      parent.hide();
      parent.next('#portfolio-detail').html(data.view).show();

      var image = $('div#image-container').find('img');
      $('a#show-portfolio').click(function(ev){
        ev.preventDefault();
        parent.show();
        parent.next('#portfolio-detail').html('').hide();
      });
    }).error(function(){alert('Sorry, the image you are trying to view does not exist.');})
  });

  $('ul#tabs li').live('click', function(ev){
    ev.preventDefault();
    var name = $(this).attr('id');
    window.History.pushState({state:name}, null, '?'+name);
  });

  $('a.view-tabs').live('click', function(ev){
    ev.preventDefault();
    $('ul#tabs li#'+$(this).attr('id')).click();
  });

  $('a.invite-button').live('click', function(ev){
    ev.preventDefault();
    $(this).hide();
    $('div#invite-box').show();
  });

  $('a.cancel-invitation').live('click', function(ev){
    ev.preventDefault();
    $('a.invite-button').show();
    $('div#invite-box').hide();
  });

  $('a.invited-x').live('click', function(ev){
    ev.preventDefault();
    $(this).parent().hide();
  });

  $('a.send-invitation').live('click', function(ev){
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

  $("img.approval_badge").each(function(){
    $(this).qtip({
      content: $(this).next('.approval_badge_tooltip').html(),
      style: {
        classes: 'ui-tooltip-dark ui-tooltip-tipsy'
      },
      position: {
        my: 'left center',
        at: 'right center'
      },
      show: 'mouseover',
      hide: 'mouseout'
    });
  });

  $('div.login-form').bind('login-success', function() {
    $('div.user-form').parent().delay(800).slideUp();
  });

  $('input[name=existing_user]').live('change', function() {
    if($(this).val() == 'login')
    {
      $('div.login-form').parent().show();
      $('div.registration-form').parent().hide();
    }
    else
    {
      $('div.login-form').parent().hide();
      $('div.registration-form').parent().show();
    }
  })

  $('input[name=price]').live('change', function() {
    if($(this).val() == 'free')
    {
      $('div#payment-methods').hide();
      $('div#total').hide();
    }
    else
    {
      $('div#payment-methods').show();
      $('div#total').show();
    }
  })

  setRequired();

  $(window).bind('statechange',
    function()
    {
      var name = History.getState().data.state;
      $('a.add-info:not(.hidden)').show();
      $('div#body:not(.hidden)').show();
      $('ul#tabs').find('li').removeClass('current');
      $('#hire-me.action-tab').removeClass('current');
      if(name == 'hire-me')
      {
        $('#hire-me.action-tab').addClass('current');
        $('#portfolio-sidebar-container').hide();
      }
      else
      {
        $('ul#tabs').find('li#'+name).addClass('current');
        $('#portfolio-sidebar-container').show();
      }
      $('div.page-container').hide();
      $('div#tabs-container').nextAll('div.page-container#'+name).show();
    }
  );

  var re = /\?portfolio|\?feedback|\?hire-me/i;
  if(re.test(window.location.search))
    window.History.Adapter.trigger(window, 'statechange');
  else if(hash)
    window.History.pushState({state:hash.substring(1)}, null, '?'+hash.substring(1));
})
