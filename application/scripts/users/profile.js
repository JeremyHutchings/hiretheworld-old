var hash;
if(window.location.hash == '#overview' || window.location.hash == '#feedback' || window.location.hash == '#portfolio' || window.location.hash == '#hire-me')
{
  hash = window.location.hash;
  window.location.hash = '';
}

function showHireMe()
{
  if($('input[name="showFallr"]').val() == 'true')
  {
    $.fallr('show', {
      content: "We've saved the last project description you were working on. Would you like to continue editing it?",
      buttons : {
        'edit-draft' : { text : 'No thanks!', onclick : clearDraft },
        'clear-draft' : { text : "YES, that's awesome!", onclick : editDraft }
      }
    });
  }
}

function editDraft()
{
  $('div#invite-box').hide();
  $('div#post-a-job').show();
  $.fallr('hide');
  $('select[name="job_id"]').val('0');
}

function clearDraft()
{
  $('div#post-a-job').find('input:not([type="hidden"],[type="submit"]), textarea, select').val('');
  $('div#post-a-job input[name="job_skills"]').val('[]');
  $('div#post-a-job').find('input[name="amount"], input[name="esitmated_start_date"], input[name="budget_type_id"], input[name="budget"]').val('');
  $('div#post-a-job ').val('0');
  $('div#post-a-job input[name="now_or_later"]#immediate').attr('checked', true);
  $('div#post-a-job .hidden').hide();
  $('div#post-a-job #skills').val('').trigger("liszt:updated");
  $.fallr('hide');
  $.get($('#base_url').val() + 'ajax/deleteCookie/' + $('input[name="cookie_name"]').val()) + '/';
  $('#files-container .file .file-remover').click();
}

var page_title;

$(function(){
  // Set the page title
  page_title = $('title').html();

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
    $.getJSON($('#base_url').val()+'users/openPortfolioItem/'+id+'/', function(data)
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

  $('a.send-invitation').live('click', function(ev){
    ev.preventDefault();
    var job_id = $('select[name="job_id"]').val();
    if($(this).hasClass('disabled') || job_id < 1)
      return;
    $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
    var candidate_name = $('input[name="candidate_name"]').val();
    var candidate_id = $('input[name="candidate_id"]').val();
    var invMsg = $('textarea[name="invite_msg"]').val();
    var url = $('#base_url').val() + 'freelance/jobs/invite/' + candidate_id + '/' + job_id+'/';
    var job_name = $('select[name="job_id"] option:selected').text();
    var self = $(this);
    $.getJSON(url, {msg: invMsg}, function(data){
        if( data === true )
        {
          var invite_msg = 'Congratulations! You\'ve invited ' + candidate_name + ' to \"<a href="'+$('#base_url').val()+'freelance/jobs/view/'+job_id+'/invited/#applicants">'+job_name+'</a>\"<br />';
          $.fallr('show', {
             content: invite_msg,
             buttons: {
                button1: {text: 'OK',
                               onclick: function()  {
                                window.history.back();
                               }
                             }
             }
          });
          // remove option from dropdown menu to prevent employer from re-inviting freelancer without refreshing
          $('select[name="job_id"] option:selected').remove();
          $('select[name="job_id"]').val("");
          // clear message text
          $('textarea[name="invite_msg"]').val("");
          $('#invite-box').slideUp();
          // hides invite buttons (except for invited message) if no more jobs ("Select One ..." option always there)
          if( $('select[name="job_id"] option').size() == 1 )
          {
            $('#jobSelector').slideUp();
          }
          $('#post-a-job').slideDown();
        }
        $.modal.close();
      }
    );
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
        pushEvent('Hire Me');
        $('#hire-me.action-tab').addClass('current');
        $('#portfolio-sidebar-container').hide();
        showHireMe();
      }
      else
      {
        $('ul#tabs').find('li#'+name).addClass('current');
        $('#portfolio-sidebar-container').show();
      }

      if ((name != 'hire-me') && ($('#profile-tabs-' + name).length == 0))
      {
        name = $('#active-profile-tab').html();
      }

      $('div.page-container').hide();
      $('div#tabs-container').nextAll('div.page-container#'+name).show();

      // Make sure that the page title is set correctly
      $('title').html(page_title);
    }
  );

  var re = /\?portfolio|\?feedback|\?hire-me/i;
  if(re.test(window.location.search))
    window.History.Adapter.trigger(window, 'statechange');
  else if(hash)
    window.History.replaceState({state:hash.substring(1)}, page_title, '?'+hash.substring(1));
  else if(window.History.getState().data.state)
    window.History.Adapter.trigger(window, 'statechange');
  else
    window.History.replaceState({state:'overview'}, page_title, '?overview');
})
