var base_url = $('#base_url').val() + 'browse/people/' + $('input[name="filter_name"]').val() +'/';

function sendSearchToGoogleAnalytics() {
  var cat_string = '';
  var skill_string = '';
  var country_string = '';
  var hourly_string = '\'bp_hourly\':\'' + $('input[name="hourly_range"]').val() + '\'';
  var search_string = '';

  if($('input[name="all_categories"]').is(':checked')) {
    cat_string = '\'bp_cat\': \'all\'';
    $('input[name="all_categories"]').siblings('.skills-select').children('.skills-dropdown').children('option:selected').each(function () {
      if(skill_string.length == 0) {
        skill_string += '\'bp_skill\':\'' + $(this).text() + '\'';
      } else {
        skill_string += ',\'bp_skill\':\'' + $(this).text() + '\'';
      }
    });
  } else {
    $('.category-checkbox:checked').each(function () {
      if(cat_string.length == 0) {
        cat_string += '\'bp_cat\':\'' + $('label[for=\'' + $(this).attr('name') + '\']').text() + '\'';
      } else {
        cat_string += ',\'bp_cat\':\'' + $('label[for=\'' + $(this).attr('name') + '\']').text() + '\'';
      }
      $(this).siblings('.skills-select').children('.skills-dropdown').children('option:selected').each(function () {
        if(skill_string.length == 0) {
        skill_string += '\'bp_skill\':\'' + $(this).text() + '\'';
      } else {
        skill_string += ',\'bp_skill\':\'' + $(this).text() + '\'';
      }
      });
    });
  }

  $('#countries-list option:selected').each(function () {
    if(country_string.length == 0) {
      country_string += '\'bp_country\':\'' + $(this).text() + '\'';
    } else {
      country_string += ',\'bp_skill\':\'' + $(this).text() + '\'';
    }
  });

  if($('#search-top').val().length > 0) {
    search_string = '\'bp_search\' :\'' + $('#search-top').val() + '\'';
  }

  var filter_string = '?hourly-rate=' + encodeURI(hourly_string);
  var kmfilter_string = hourly_string;
  if(cat_string.length > 0) {
    filter_string += '&cat=' + encodeURI(cat_string);
    kmfilter_string += ',' + cat_string;
  }
  if(skill_string.length > 0) {
    filter_string += '&skill=' + encodeURI(skill_string);
    kmfilter_string += ',' + skill_string;
  }
  if(country_string.length > 0) {
    filter_string += '&country=' + encodeURI(country_string);
    kmfilter_string += ',' + country_string;
  }
  if(search_string.length > 0) {
    filter_string += '&bp_q=' + encodeURI(search_string);
    kmfilter_string += ',' + search_string;
  }

  if(typeof _gaq != "undefined" && typeof _kmq != "undefined") {
    _gaq.push(['_trackPageview', '/browse-people'+filter_string]);

    _kmq.push(['record', 'Browse People Filter Change', '{' + kmfilter_string + '}']);

    if(cat_string.length > 0 && cat_string !== 'all') {
      _kmq.push(['record', 'Browse People Category Change', '{' + cat_string + '}']);
    }
    if(skill_string.length > 0) {
      _kmq.push(['record', 'Browse People Skill Change', '{' + skill_string + '}']);
    }
    if(country_string.length > 0) {
      _kmq.push(['record', 'Browse People Country Change', '{' + country_string + '}']);
    }
    if(hourly_string !== '0,200') {
      _kmq.push(['record', 'Browse People Rate Change', '{' + hourly_string + '}']);
    }
    if(search_string.length > 0) {
      _kmq.push(['record', 'Browse Search Change', '{' + search_string + '}']);
    }

  }
}

function searchPeople() {
  var search_top = $('#search-top').val();
  search_top = $.trim(search_top);
  var browse_url = 'browse/people/';
  browse_url += (search_top == '') ? '' : 'search-' + search_top.replace(/\W+/, '-') + '/';

  // for modern browsers
  if (window.History.pushState)
  {
    if($('#keep_filter').is(':checked')) {
      update(base_url + '1/');
    } else {
      update(base_url + '1/', true);
    }

    window.History.pushState('', '', '/' + 'search-' + search_top.replace(/\W+/, '-'));

    return;
  }

  // support for browsers that don't support the history object
  browse_url = $('#base_url').val() + browse_url;

  if($('#keep_filter').is(':checked')) {
    $('#filter-form').attr('action', browse_url)
    $('input[name=noajax]', '#filter-form').val(1);
    $('#filter-form').submit();
  } else {
    window.location.href = browse_url;
  }
}

function update(page_url, search) {
  $('#search-filter').val($('#search-top').val());

  $('#ajax-loader').modal({
    close: false,
    maxHeight: 70,
    maxWidth: 120
  });

  sendSearchToGoogleAnalytics();

  if(typeof search == 'undefined') {
    var form = $("#filter-form").serialize();
    $('#keep_filter').prop("checked", true);
  } else {
    var form = $("#search-form").serialize();
  }

  $.post(page_url, form, function(data) {
    $('#user-list').html($(data).find('#user-list').html());
    $('.user-count').html($('input[name="user_count"]').val());
    $.modal.close();
    setupSocialHandlers();
    makeBadgeTooltips();
  });
}

$(function () {
  $('.pagination a').live('click', function (ev) {
    ev.preventDefault();
    update($(this).attr('href'));
  });

  $('.filterHead').click(function (ev) {
    $(this).siblings('.filterOptions').slideToggle();
    $(this).toggleClass('up');
  });

  $('#rate').slider();

  $('#hourly-range').data('updateUi', function(ui) {
    if( typeof ui == 'undefined' ) {
      ui = { values : $('#hourly-range').slider('values') };
    }
    var minlbl = ui.values[0];
    var maxlbl = ui.values[1];

    minlbl = (minlbl > 0) ? '$' + minlbl : '$0';
    maxlbl = (maxlbl < 200) ? '$' + maxlbl : 'unlimited';

    $('input[name="hourly_range"]').val(ui.values[0] + ',' + ui.values[1]);
    $('#hourly-range-values').html(minlbl + ' - ' + maxlbl);
  });

  $('#hourly-range').slider({
    range: true,
    min: 0,
    max: 201,
    values: [$('input[name="hourly_range"]').val().split(',')[0], $('input[name="hourly_range"]').val().split(',')[1]],
    slide: function(event, ui) {
      $(this).data('updateUi')(ui);
    },
    change: function() {
      update(base_url + '1/');
    }
  });

  $('.category-checkbox').click(function () {
    $('input[name="all_categories"]').prop("checked", false);
    $('input[name="all_categories"]').siblings('.skills-select').hide();
    $(this).siblings('.skills-select').toggle(this.checked);
    if($('.category-checkbox:checked').length == 0) {
      $('input[name="all_categories"]').prop("checked", true);
      $('input[name="all_categories"]').siblings('.skills-select').show();
    }
    update(base_url + '1/');
  });

  $('input[name="all_categories"]').click(function () {
    $.each($('.category-checkbox'), function() {
        $(this).prop("checked", false);
        $(this).siblings('.skills-select').hide();
    });
    $(this).siblings('.skills-select').toggle(this.checked);
    update(base_url + '1/');
  });

  $('.skills-dropdown').chosen();
  $('#countries-list').chosen();

  $('select').live('change', function (ev) {
    update(base_url + '1/');
  });

  $('.category-checkbox').each(function (ev) {
    if(this.checked) {
      $('input[name="all_categories"]').prop("checked", false);
      $('input[name="all_categories"]').siblings('.skills-select').hide();
      $(this).siblings('.skills-select').toggle(this.checked);
    }
  });

  $('#search-top').live('keyup', function (ev) {
    if( ev.keyCode == 13 ) {
      searchPeople();
    }
  });

  $('#search-top').live('change', function (ev) {
    searchPeople();
  });

  $('.search-people').live('click', function (ev){
    ev.preventDefault();
    searchPeople();
  });

  $('#search-form').submit(function (ev) {
    ev.preventDefault();
  })

  $('#keep_filter').live('change', function (ev) {
    searchPeople();
  })

  if($('input[name="budget_range"]').val() != '0,200') {
    var minlbl = $('input[name="hourly_range"]').val().split(',')[0];
    var maxlbl = $('input[name="hourly_range"]').val().split(',')[1];
    minlbl = (minlbl > 0) ? '$' + minlbl : '$0';
    maxlbl = (maxlbl < 200) ? '$' + maxlbl : 'unlimited';
    $('#hourly-range-values').html(minlbl + ' - ' + maxlbl);
  }

  if(typeof _kmq != "undefined") {
    _kmq.push(['record', 'Visited Browse People']);
  }

  update(base_url + $('input[name="page_number"]').val() + '/');

});