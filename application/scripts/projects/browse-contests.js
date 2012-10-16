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
    var url = baseUrl + 'projects/browseContests/' + $(this).val() + '/';
    window.location.replace(url);
  });

});