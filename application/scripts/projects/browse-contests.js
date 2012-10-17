function activate_browse_tips()
{
  $('.browse-contests-container [title]').qtip({
    style: {
      classes: 'ui-tooltip-white ui-tooltip-rounded'
    },
    position: {
      my: 'left center',
      at: 'right center',
      viewport: true
    },
    show: 'mouseover',
    hide: {
      fixed: true,
      delay: 100
    }
  });
}

function change_browse_parameters()
{
  var baseUrl = $('#base_url').val();

  var search_term = $.trim($('#search').val());
  if (search_term == '')
  {
    search_term = '*';
  }

  var sortField = $('input[name="sort"]').val();
  var sortDirection = $('input[name="direction"]').val();

  var url = baseUrl + 'projects/browseContests/' + $('#categories').val() + '/' + encodeURIComponent(search_term) + '/' + sortField + '/' + sortDirection + '/';;
  window.location.replace(url);
}

$(function() {
  activate_browse_tips();

  $('#categories').change(function() {
    change_browse_parameters();
  });

  $('#search').keypress(function(ev) {
    if (ev.charCode == 13)
    {
      change_browse_parameters();
    }

  });

});