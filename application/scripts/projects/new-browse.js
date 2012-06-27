var base_url = $('#base_url').val() + 'browse/projects/' + $('input[name="filter_name"]').val() +'/';

function update(page_url) {
  $('#ajax-loader').modal({
    close: false,
    maxHeight: 70,
    maxWidth: 120
  });

  $.post(page_url, $("#filter-form").serialize(), function (data) {
    $('#project-list').html($(data).find('#project-list').html());
    $.modal.close();
    setupSocialHandlers();
  });
}

$(function () {
  $('.load-skills').click(function (ev) {
    $(this).parent('form').submit();
  });

  $('.match-skills').qtip({
        style: {
          classes: 'ui-tooltip-white ui-tooltip-rounded'
        }
      });

  $('.pagination a').live('click', function (ev) {
    ev.preventDefault();
    update($(this).attr('href'));
  });

  $('.filterHead').click(function (ev) {
    $(this).siblings('.filterOptions').slideToggle();
    $(this).toggleClass('up');
  });

  $('#rate').slider();

  $('#budget-range').data('updateUi', function(ui) {
    if( typeof ui == 'undefined' ) {
      ui = { values : $('#budget-range').slider('values') };
    }
    var minlbl = ui.values[0];
    var maxlbl = ui.values[1];

    minlbl = (minlbl > 0) ? '$' + minlbl : '$0';
    maxlbl = (maxlbl < 5000) ? '$' + maxlbl : 'unlimited';

    $('input[name="budget_range"]').val(ui.values[0] + ',' + ui.values[1]);
    $('#budget-range-values').html(minlbl + ' - ' + maxlbl);
  });

  $('#budget-range').slider({
    range: true,
    min: 0,
    max: 5000,
    values: [$('input[name="budget_range"]').val().split(',')[0], $('input[name="budget_range"]').val().split(',')[1]],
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

  if(!$('input[name="design_contests"]').is(':checked')) {
    $('.contest-type-select').hide();
  }

  if(!($('input[name="open"]').is(':checked') && $('input[name="closed"]').is(':checked')) || $('input[name="budget_range"]').val() != '0,5000') {
    $('.more-options-label').removeClass('up');
    $('.more-options').show();
    var minlbl = $('input[name="budget_range"]').val().split(',')[0];
    var maxlbl = $('input[name="budget_range"]').val().split(',')[1];
    minlbl = (minlbl > 0) ? '$' + minlbl : '$0';
    maxlbl = (maxlbl < 5000) ? '$' + maxlbl : 'unlimited';
    $('#budget-range-values').html(minlbl + ' - ' + maxlbl);
  }

  $('#search_projects').live('keyup', function(ev) {
    if( ev.keyCode == 13 ) {
      $('input[name="search-term"]').val($(this).val());
      update(base_url + '1/');
      $(this).focus();
    }
  });

  update(base_url + $('input[name="page_number"]').val() + '/');

  /*For old filter compaitibility */

  $('#user-filters a[id]').each(function(){
    var id = $(this).attr('id');
    $(this).qtip({
      content: $('.qtip-content-' + id).html(),
      position: {
        my: 'right center',
        at: 'left center'
      },
      hide: {
        fixed: true,
        delay: 100
      },
      events: {
        hide: function() {
          $('input', $(this)).hide();
        }
      }
    });
  });
  
  $('a.delete-filter').live('click', function(ev) {
    ev.preventDefault();

    var id = $(this).attr('href');
    $("#browse .confirm-delete-dialog").clone().dialog({
      resizable: false,
      modal: true,
      buttons: {
        Cancel: function() {
          $(this).dialog('destroy');
        },
        Ok: function() {
          $.getJSON(
            $('#base_url').val() + 'projects/deleteFilter', {
              id: id
            },
            function(data) {
              if (data === true) {
                $('#' + id).closest('span').remove();
                $('div.qtip-content-' + id).remove();
              }
            });

          $(this).dialog('destroy');
        }
      }
    });

  });

  var form = $('#user-filters').closest('form');
  form.submit(function(ev) {
    ev.preventDefault();
  });
  form.validate({
    rules: {
      filter_name: {
        remote:
        {
          url: $('#base_url').val() + 'validate/filterName',
          type: 'get',
          data:
          {
            filter_id: function()
            {
              return $('#user-filters-rename').attr('_id');
            },
            filter_name: function()
            {
              return $('#user-filters input[name="filter_name"]').val();
            }
          }
        }
      }
    },
    messages: {
      filter_name: {
        remote: 'You already have a filter with that name.'
      }
    },
    errorPlacement: function(error, element) {
      error.appendTo($('#user-filters-rename').closest('div'));
    }
  });

  $('a.rename-filter').live('click', function(ev){
    ev.preventDefault();

    var id = $(this).attr('href');
    var rename_filter = $('#' + id);
    var input = $('#user-filters-rename input[type=text]');
    var rename_filter_block = $('#user-filters-rename');
    var last_id = rename_filter_block.attr('_id');

    if (last_id)
    {
      $('#' + last_id).closest('span').show();
    }

    rename_filter.closest('span').hide().after(rename_filter_block.attr('_id', id).show());
    $('div.qtip').hide();

    input.val(rename_filter.text()).removeData('previousValue').valid();
    input.focus();
  });

  $('a.new-name-filter').live('click', function(ev){
    ev.preventDefault();
    var parent = $('#user-filters-rename');
    var id = parent.attr('_id');
    var input = $('#user-filters-rename input[type=text]');

    if ( form.valid() ) {
      $.getJSON($('#base_url').val() + 'projects/renameFilter', {
        id: id,
        name: input.val()
      },
      function(data) {
        if (data.response === true) {
          var rename_filter = $('#' + id);
          rename_filter.html(input.val()).attr('href', data.new_url).closest('span').show();
          parent.hide();
          qtips();
        }
      });
    }

  });

  $('a.new-name-cancel').live('click', function(ev) {
    ev.preventDefault();

    var parent = $('#user-filters-rename');
    var id = parent.attr('_id');
    var rename_filter = $('#' + id);

    rename_filter.closest('span').show();
    parent.hide();
    qtips();
  });

  $('#user-filters-rename input').keyup(function(ev) {
    if (ev.which == 27)
    {
      var parent = $(this).closest('div');
      var id = parent.attr('_id');
      var rename_filter = $('#' + id);

      parent.hide();
      rename_filter.closest('span').show();
    }
    else if (ev.which == 13)
    {
      ev.preventDefault();
      $('#user-filters-rename a.new-name-filter').click();
    }

  });

  $('.subscribe-link').live('click', function(ev) {
    ev.preventDefault();

    var subscribe_link = $(this);
    var email_placeholder = $('.user-filter-email-icon-placeholder', subscribe_link);
    var url = subscribe_link.attr('href');
    var new_url, new_text, new_email_class, current_text, next_src, id;
    id = $(this).attr('filter_id');

    $.getJSON( url, function( data ) {
      if( data.response === true ) {
        new_url = subscribe_link.attr('next_url');
        new_text = subscribe_link.attr('next_text');
        container = $('#' + id).closest('span');
        next_src = $('img.sub-icon', container).attr('next_src');
        current_text = $('.email-text', subscribe_link).text();
        subscribe_link.attr('next_url', subscribe_link.attr('href'));
        subscribe_link.attr('href', new_url);
        subscribe_link.attr('next_text', current_text);
        $('img.sub-icon', container).attr('next_src', $('img.sub-icon', container).attr('src'));
        $('img.sub-icon', container).attr('src', next_src);
        $('.email-text', subscribe_link).text(new_text);

        current_email_class = email_placeholder.attr('current_email_class');
        new_email_class = email_placeholder.attr('next_email_class');
        email_placeholder.removeClass('email-on email-off');
        email_placeholder.addClass(new_email_class);
        email_placeholder.attr('current_email_class', new_email_class);
        email_placeholder.attr('next_email_class', current_email_class);
      }
    });
  });

  $('.subscribe-button').live('click', function(ev) {
    ev.preventDefault();

    var subscribe_link = $(this);

    $.getJSON( url, function( data ) {
      if( data.response === true ) {
        subscribe_link.hide();
      }
    });
  });

});