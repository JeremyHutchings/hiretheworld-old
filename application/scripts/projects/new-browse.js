var base_url = $('#base_url').val() + 'projects/newBrowse/' + $('input[name="filter_name"]').val() +'/';

function update(page_url) {
  $('#ajax-loader').modal({
    close: false,
    maxHeight: 70,
    maxWidth: 120
  });

  $("#filter-form").ajaxSubmit({url: $('#base_url').val() + 'ajax/viewPost', dataType: 'json', success: function(data) {
    console.log(data);
    $.modal.close();
  }});

  // $.post(base_url, $("#filter-form").serialize(), function(data) {
  //   $('#user-list').html($(data).find('#user-list').html());
  //   $.modal.close();
  //   setupSocialHandlers();
  // });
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
    values: [$('#hourly-range').attr('minval'), $('#hourly-range').attr('maxval')],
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

  $('input[name="design_contests"]').click(function () {
    if(this.checked) {
      $('.contest-type-select').slideDown('fast');
    } else {
      $('.contest-type-select').slideUp('fast');
    }
    update(base_url + '1/');
  });

  $('.contest-type-checkbox, input[name="open"], input[name="closed"]').click(function () {
    update(base_url + '1/');
  });

  if(typeof _kmq != "undefined") {
    _kmq.push(['record', 'Visited Browse People']);
  }

  $('.expand-all').live('click', function (ev) {
    $('.description-toggler').each(function (ev) {
      expandDescription(this);
    });
  });

  $('.collapse-all').live('click', function (ev) {
    $('.description-toggler').each(function (ev) {
      collapseDescription(this);
    });
  });

  //update(base_url + $('input[name="page_number"]').val() + '/');

});