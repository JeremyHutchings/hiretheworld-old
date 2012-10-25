function activate_browse_tips()
{
  // $('.browse-contests-container [title]').qtip({
  //   style: {
  //     classes: 'ui-tooltip-white ui-tooltip-rounded'
  //   },
  //   position: {
  //     my: 'left center',
  //     at: 'right center',
  //     viewport: true
  //   },
  //   show: 'mouseover',
  //   hide: {
  //     fixed: true,
  //     delay: 100
  //   }
  // });
  $('.browse-contests-container [title]').tooltip({ placement: 'right' });
}

function change_browse_parameters()
{
  $('#ajax-loader').modal({backdrop: 'static', keyboard: false, close: false, containerCss: { maxHeight: 50, maxWidth: 50 }});

  var baseUrl = $('#base_url').val();

  var search_term = $.trim($('#search').val());
  if (search_term === '')
  {
    search_term = '*';
  }

  var sortField = $('input[name="sort"]').val();
  var sortDirection = $('input[name="direction"]').val();

  var url = baseUrl + 'browse/projects/' + $('#categories').val() + '/' + encodeURIComponent(search_term) + '/' + sortField + '/' + sortDirection + '/';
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

  $('.browse-sort').click(function(ev)
  {
    ev.preventDefault();

    $('input[name="sort"]').val($(this).attr('sort_field'));
    $('input[name="direction"]').val($(this).attr('sort_direction'));

    change_browse_parameters();
  });

  $('#content a[href]').click(function(ev)
  {
    ev.preventDefault();
    $('#ajax-loader').modal({backdrop: 'static', keyboard: false, close: false, containerCss: { maxHeight: 50, maxWidth: 50 }});
    window.location = $(this).attr('href');
  });

});