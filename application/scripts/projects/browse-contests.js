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

$(function() {
  activate_browse_tips();

  $('#categories').change(function() {
    var baseUrl = $('#base_url').val();
    var url = baseUrl + 'projects/browseContests/' + $('#categories').val() + '/';
    window.location.replace(url);
  });

  $('#search').keypress(function(ev) {
    if (ev.charCode == 13)
    {
      var search_term = $.trim($('#search').val());
      if (search_term == '')
      {
        return;
      }

      var baseUrl = $('#base_url').val();
      var url = baseUrl + 'projects/browseContests/' + $('#categories').val() + '/' + encodeURIComponent(search_term) + '/';
      window.location.replace(url);
    }

  });

});