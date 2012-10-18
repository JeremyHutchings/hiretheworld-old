var hash;
if(window.location.hash == '#overview' || window.location.hash == '#feedback' || window.location.hash == '#portfolio' )
{
  hash = window.location.hash;
  window.location.hash = '';
}

function hoverFields()
{
  $('span#company, span#country, div#about').hover(hiliteArea, unhiliteArea);
}

function hiliteArea()
{
  $(this).addClass('hoveredit');
}

function unhiliteArea()
{
  $(this).removeClass('hoveredit');
}

var page_title;

$(function(){
  // Set the page title
  page_title = $('title').html();
  hoverFields();

  $('ul#tabs li#overview').addClass('current');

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
