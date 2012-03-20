function qtips() {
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
}

function does_save_form_show() {
  if ($('div.filter-form').filter(":hidden").length == 0)
    $('div#filters-sidebar').addClass('save-open');
}

function does_filter_exist() {
  $('div.filter-form').show();
  $('div#filters-sidebar').addClass('save-open');
}

function update(url) {
  $('#ajax-loader').modal({
    close: false,
    maxHeight: 70,
    maxWidth: 120
  });
  $('#filter').attr('action', $('#base_url').val() + 'projects/update');
  if (typeof(url) === 'string')
  {
    $('#filter').ajaxSubmit({
      url: url,
      success: function(data){
        // javascript doesn't support dots.  to catch all characters, we have to use a character class and its negation. DERP DERP DERP
        data = data.replace(/^[\s\S]*<!-- BEGIN CONTENT -->([\s\S]*)<!-- END CONTENT -->[\s\S]*$/, '$1');
        $('#list').html(data);
        does_save_form_show();
        $('#postdata').val($('#post-data', $('#list')).html());
        $('#thispage').val($('#this-page', $('#list')).html());
		// If we're searching, then don't display the save filter
		// also make sure the title says we're searching
        if( $('#search_term').val() == '' ) {
          $('h1#header_title').html('Custom Filter');
          does_filter_exist();
        }
        else
          $('h1#header_title').html('Searching : '+$('#search_term').val());
        $('.subscribe-button').hide();
        $('#no-results').html("<span>Sorry, we currently don't have any jobs or contests that match this filter. If you give it a name and save it for later, we can email you when something shows up</span>");
        $.modal.close();
        browse_save_state_shim();
        qtips();
      }
    });
  }
  else
  {
    $('#filter').ajaxSubmit({
      success: function(data){

        $('#list').html(data);
        does_save_form_show();
        $('#postdata').val($('#post-data', $('#list')).html());
        $('#thispage').val($('#this-page', $('#list')).html());
        $('h1#header_title').html('Custom Filter');
        does_filter_exist();
        $('.subscribe-button').hide();
        $('#no-results').html("<span>Sorry, we currently don't have any jobs or contests that match this filter. If you give it a name and save it for later, we can email you when something shows up</span>");
        $.modal.close();
        browse_save_state_shim();
        qtips();
      }
    });
  }
}

function browse_save_state_shim()
{
  var protocol_host = $('#base_url').val();
  $('a:not([href^="#"],[href^="' + protocol_host + 'browse/"],[href^="' + protocol_host + 'projects/"])', $('#results')).click(function(ev) {
    if(ev.button!=1) //Only run this if middle-click(button 1) wasn't used
    {
      var url = $(this).attr('href');
      $.post(protocol_host + '/projects/flagFilter', function(data) {
        window.location = url;
      });

      // don't allow the original click to go through
      return false;
    }
  });
}

$(function(){

  qtips();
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

  $('.save-filter').click(function(ev){
    ev.preventDefault();
    var input = $('input[name="filter_name"]');
    $('#filter').validate({
      rules: {
        filter_name: {
          remote: $('#base_url').val() + 'validate/filterName'
        }
      },
      messages: {
        filter_name: {
          remote: 'You already have a filter with that name.'
        }
      }
    });
    if ( $('#filter').valid() && ($.trim(input.val()) !== '') ) {
      $('div.filter-form').hide();
      $('div#filters-sidebar').removeClass('save-open');
      $('#filter').attr('action', $(this).attr('href')).submit();
    }
  });

  $('.filter-form input[name="filter_name"]').live('keypress', function(ev) {
    // catching return carriage key
    if ( ev.which == 13 ) {
      ev.preventDefault();
      $('.save-filter').click();
    }
  });

  $('.description-toggler').live('click', function(ev){
    var toggler = $(this);
    $('.public-description', $(this).closest('.result')).slideToggle('fast', function(){
      if ($(this).is(':visible')) {
        toggler.attr('src', $('input[name="collapse-img"]').val());
      } else {
        toggler.attr('src', $('input[name="expand-img"]').val());
      }
    });
  });

  $('.expand-all').live('click', function(ev){
    $('.public-description').slideDown('fast', function(){
      $('.description-toggler').attr('src', $('input[name="collapse-img"]').val());
    });
  });

  $('.collapse-all').live('click', function(ev){
    $('.public-description').slideUp('fast', function(){
      $('.description-toggler').attr('src', $('input[name="expand-img"]').val());
    });
  });

  $('.pagination a').live('click', function(ev){
    ev.preventDefault();

    // track current page number
    var href = $(this).attr('href');
    $('#thispage').val(href.replace(/^[\s\S]*=(\d+)$/, '$1'));
    href += '&search_term='+$('#search_term').val();

    update(href);
  });

  $('h1', '.portalContent').click(function(ev){
    $(this).closest('.options').children().not($(this)).slideToggle('fast');
    $(this).toggleClass('up');
  });

  $('#budget-range').data('updateUi', function() {
    var ui = { values : $('#budget-range').slider('values') };
    $('input[name="budget_range"]').val(ui.values[0] + ',' + ui.values[1]);

    minlbl = ui.values[0];
    maxlbl = ui.values[1];

    minlbl = (minlbl > 150) ? '$' + minlbl : '$0';
    maxlbl = (maxlbl < 5000) ? '$' + maxlbl : 'unlimited';

    $('#budget-range-values').html(minlbl + ' - ' + maxlbl);
  });
  $('#budget-range').slider({
    range: true,
    min: 150,
    max: 5000,
    values: [$('#budget-range').attr('minval'), $('#budget-range').attr('maxval')],
    slide: function(event, ui) {
      does_filter_exist();
      $(this).data('updateUi')();
    },
    change: update
  });

  $('#end-date').data('updateUi', function() {
    var ui = { value : $('#end-date').slider('value') };
    $('input[name="end_date"]').val(ui.value);

    maxlbl = '';
    if (ui.value <= 1)
    {
      maxlbl = '< 1 Day Left';
    }
    else if (ui.value < 30)
    {
      maxlbl = '< ' + ui.value + ' Days' // days left;
    }
    else
    {
      maxlbl = 'all future dates';
    }

    $('#end-date-values').html(maxlbl);
  });
  $('#end-date').slider({
    range: 'min',
    value: $('#end-date').attr('maxval'),
    min: 1,
    max: 31, // 31 for ui leeway
    slide: function(event, ui) {
      does_filter_exist();
      $(this).data('updateUi')();
    },
    change: update
  });

  $('#posted-since').data('updateUi', function() {
    var ui = { value : $('#posted-since').slider('value') };
    $('input[name="posted_since"]').val(ui.value);

    maxlbl = '';
    if (ui.value <= 1)
    {
      maxlbl = 'Yesterday';
    }
    else if (ui.value < 30)
    {
      maxlbl = 'Last ' + ui.value + ' Days';
    }
    else
    {
      maxlbl = 'all past dates';
    }

    $('#posted-since-values').html(maxlbl);
  });
  $('#posted-since').slider({
    range: 'min',
    value: $('#posted-since').attr('maxval'),
    min: 1,
    max: 31, // 31 for ui leeway
    slide: function(event, ui) {
      does_filter_exist();
      $(this).data('updateUi')();
    },
    change: update
  });

  $('#workload').slider({
    range: 'min',
    value: 20,
    min: 10,
    max: 30,
    slide: function(event, ui) {
      does_filter_exist();
      $('input[name="workload"]').val(ui.value);
      if ( ui.value === 10) {
        $('#workload-values').html('< ' + ui.value + ' hrs / week');
      } else if ( ui.value === 30) {
        $('#workload-values').html(ui.value + '+ hrs / week');
      } else {
        $('#workload-values').html(ui.value + ' hrs / week');
      }
    },
    change: update
  });

  $('#duration').slider({
    range: 'min',
    value: 12,
    min: 1,
    max: 24,
    step: 0.1,
    slide: function(event, ui) {
      does_filter_exist();
      $('input[name="duration"]').val(ui.value);
      if ( ui.value <= 1 ) {
        $('#duration-values').html('< 1 week');
      } else if ( ui.value > 1 && ui.value <= 4 ) {
        $('#duration-values').html('< 1 month');
      } else if ( ui.value > 4 && ui.value <= 12 ) {
        $('#duration-values').html('1 to 3 month');
      } else if ( ui.value > 12 && ui.value < 24 ) {
        $('#duration-values').html('3 to 6 month');
      } else if ( ui.value >= 24 ) {
        $('#duration-values').html('6+ months');
      }
    },
    change: update
  });

  // david: "fairly convoluted way of checking and unchecking and showing and hiding subcats"
  $('#contest-categories input[type="checkbox"], #job-categories input[type="checkbox"]').click(function(ev){
    does_filter_exist();
    var nest = $(this).attr('id').split('-');
    var root, siblings, parents, grandparents;
    if ( $(this).closest('label').hasClass('nested-1') ) {
      parents = nest.slice(0, 3).join('-');
      root = nest.slice(0, 2).join('-') + '-0';
      if ( $(this).is(':checked') ) {
        $('input', 'label[for="' + root + '"]').attr('checked', false);
        $('input', 'label[for="' + parents + '"]').attr('checked', false);
        $('input', 'label[for^="' + $(this).attr('id') + '"].nested-2').attr('checked', false);
        $('.nested-2[for^=' + $(this).attr('id') + ']').removeClass('hidden');
      } else {
        $('.nested-2[for^=' + $(this).attr('id') + ']').addClass('hidden');
      }
    } else if ( $(this).closest('label').hasClass('nested-2') ) {
      parents = nest.slice(0, 4).join('-');
      grandparents = nest.slice(0, 3).join('-');
      if ( $(this).is(':checked') ) {
        $('input', 'label[for="' + parents + '"]').attr('checked', false);
        $('input', 'label[for="' + grandparents + '"]').attr('checked', false);
      }
    } else {
      siblings = nest.slice(0, 2).join('-');
      if ( $(this).is(':checked') ) {
        if ( nest[2] == '0' ) {
          $('input', 'label[for^="' + siblings + '"]').not($(this)).attr('checked', false);
        } else {
          $('input', 'label[for="' + siblings + '-0"]').removeAttr('checked');
        }
        $('.nested-1[for^=' + $(this).attr('id') + ']').removeClass('hidden');
        $('input', '.nested-1[for^=' + $(this).attr('id') + ']').attr('checked', false);
        $('input', '.nested-2[for^=' + $(this).attr('id') + ']').attr('checked', false);
      } else {
        if ( nest[2] == '0' ) {
          $('.nested-1[for^=' + siblings + ']').addClass('hidden');
          $('.nested-2[for^=' + siblings + ']').addClass('hidden');
        } else {
          $('.nested-1[for^=' + $(this).attr('id') + ']').addClass('hidden');
          $('.nested-2[for^=' + $(this).attr('id') + ']').addClass('hidden');
        }
      }
    }
    update();
  });

  $('input[type="checkbox"]').not($('#contest-categories input[type="checkbox"], #job-categories input[type="checkbox"], input[name="email"]')).click(function(ev){
    does_filter_exist();
    update();
  });

  // auto-expand categories on load
  $('#contest-categories input[type="checkbox"], #job-categories input[type="checkbox"]').each(function(ev){
    var nest = $(this).attr('id').split('-');
    var siblings, parents, grandparents;
    if ( $(this).closest('label').hasClass('nested-1') ) {
      parents = nest.slice(0, 3).join('-');
      if ( $(this).is(':checked') ) {
        $('.nested-1[for^='+parents+']').removeClass('hidden');
        $('.nested-2[for^='+$(this).attr('id')+']').removeClass('hidden');
      }
    } else if ( $(this).closest('label').hasClass('nested-2') ) {
      parents = nest.slice(0, 4).join('-');
      grandparents = nest.slice(0, 3).join('-');
      if ( $(this).is(':checked') ) {
        $('[for^='+parents+']').removeClass('hidden');
        $('.nested-1[for^='+grandparents+']').removeClass('hidden');
      }
    } else {
      siblings = nest.slice(0, 2).join('-');
      if ( $(this).is(':checked') ) {
        $('.nested-1[for^='+$(this).attr('id')+']').removeClass('hidden');
      }
    }
  });

  // reload results of last filter if we've just gone 'back'
  var postdata = $('#postdata').val();
  if (postdata)
  {
    // reload from saved values
    postdata = $.parseJSON(postdata);

    values = postdata.budget_range.split(',');
    $('#budget-range').slider('values', 0, values[0]);
    $('#budget-range').slider('values', 1, values[1]);
    $('#budget-range').data('updateUi')();

    $('#end-date').slider('value', postdata.end_date);
    $('#end-date').data('updateUi')();

    $('#posted-since').slider('value', postdata.posted_since);
    $('#posted-since').data('updateUi')();

    // call update
    // - race condition here setting ui elements
    setTimeout(update, 100);
  }

  // handle browse save state
  browse_save_state_shim();

  // event handler for subscribing to user filters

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

  // On Enter, search Projects
  $('#search_projects').live('keypress', function(ev) {
    if( ev.keyCode == 13 ) {
      window.location.href = $('#base_url').val() + 'browse/search-projects/'+$(this).val();
    }
  });

  does_save_form_show();
});
