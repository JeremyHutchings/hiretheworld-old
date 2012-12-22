function convert_to_tag(str)
{
  return str.toLowerCase().replace(' ', '-');
}

function handle_state_change()
{
  setTimeout(function() {
    var url = $('#base_url').val();
    url += 'tags/list/';

    var project_type = $('#categories').selected().val();
    url += project_type + '/';

    var ret = [];
    $('#tags_chzn').find('.search-choice').each(function(){
      url += convert_to_tag($(this).find('span').text()) + '/';
    });

    $('#working-modal').modal('show');
    window.location.replace(url);
  }, 0);
}

function setupBinds() {
  var d = $(document);

  // set-info overlay
  d.on({mouseenter: function() {
    $(this).find('.set-info-overlay').stop(true, true).fadeIn();
  }, mouseleave: function() {
    $(this).find('.set-info-overlay').stop(true, true).fadeOut();
  }}, ".set-wrapper");
}

$(function() {
  setupBinds();

  $('#categories').change(function() {
    handle_state_change();
  });

  // Set up chosen for tags
  $('#tags').chosen({
    no_results_text: 'No tags matched'
  });

  $('#tags').change(function() {
    handle_state_change();
  });

  // fix metrics for chosen
  setTimeout(function() {
    $('#tags_chzn .search-field input[type="text"]').css('padding', '0px');
  }, 0);

  // resize chosen when window resizes
  $(window).resize(function() {
      $('#tags_chzn').css('width', '100%');
  });

  $('#content .well a[href]').click(function(ev)
  {
    var href = $(this).attr('href');
    if ((href.indexOf('javascript') == 0) || (href.indexOf('#') == 0))
    {
      return true;
    }

    ev.preventDefault();
    $('#working-modal').modal('show');
    window.location = href;
  });

});