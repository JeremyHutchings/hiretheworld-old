/**
 * Show the placeholder text in the spans when the field is blank when the page loads
 */
function showPlaceholders()
{
  $('.editable').each( function() {
    if ( $.trim($(this).html()) === '' )
    {
      var placeholder_text = $(this).next('form').children().first().attr('placeholder_html') || $(this).next('form').children().first().attr('placeholder');
      $(this).addClass('placeholder').html(placeholder_text);
    }
  });
}

/*
 * saveField only saves the first field in the form. This limit is OK for the
 * profile page because only one field should be editable at a time.
 *
 * @param ev event
 * @access public
 * @return void
 */
function saveField(ev) {
  var form;
  if ($(ev.target).is('form')) {
    form = $(ev.target);
  } else {
    form = $(ev.target).parents('form');
  }
  var field = form.children('input:first, select:first, textarea:first');
  var new_val = $.trim(field.val());
  var placeholder_text = field.attr('placeholder_html') || field.attr('placeholder');
  var orig_field = form.prev('.editable');
  var orig_val = $.trim(orig_field.text());

  // only save if the value has changed

  // if new val is blank on a required field, we don't do anything
  // if new val is blank and it was blank to begin with, we don't do anything
  if ( new_val === '' && ( field.is('.required') || orig_val === placeholder_text) ) {
  } else if ( new_val !== orig_val ) { // if new val has been changed

    // if it's the skills select, wrap the items in spans
    if ( form.is('#skill-form') ) {
      var val_array = $('#skills').val();
      if (val_array.length > 0) {
        new_val = "";
        for ( i=0; i < val_array.length; i++) {
          new_val += '<span class="skill-item">' + val_array[i] + '</span>\n';
        }
      }
    // if it's any other select, get the option's text rather than the val
    } else if ( field.is('select') ) {
      new_val = field.children('option:selected').html();
    }

    form.ajaxSubmit(function(data) {
      orig_field.empty().append(new_val).removeClass('placeholder').stop().effect('highlight');
      showPlaceholders();
    });
  }
  cancelField(ev);
  return false; // return false to prevent normal browser submit
}

function cancelField(ev) {
  var form;
  if ($(ev.target).is('form')) {
    form = $(ev.target);
  } else {
    form = $(ev.target).parents('form');
  }
  form.hide().siblings('.editable').show();
}

function resizeChzn() {
  // make the box as wide as the last textarea
  $('#skills_chzn').css('width', $('#about-edit-box').width());
}

function setupMasonry() {
  $("#boxes-container").masonry({itemSelector:".set-wrapper"});
}

function setupBinds() {
  var d = $(document);

  // set up hover, unhover and click states
  d.on({mouseenter: function() {
    $(this).addClass('hoveredit');
  }, mouseleave: function() {
    $(this).removeClass('hoveredit');
  }, click: function() { 
    $(this).hide().next('form').show().children().first().focus().select();
  }}, ".editable");

  // read more, read less
  d.on({click: function() {
    if ($(this).hasClass("closed")) {
      $(this).removeClass("closed").addClass("open").height('auto');
    } else {
      $(this).removeClass("open").addClass("closed").removeAttr('style');
    }
  }}, ".collapsible");

  // set up chosen for skills
  $('#skills').chosen({add_new_options: true, required: true, default_text: ''});

  // Adjust the chosen's width
  resizeChzn();
  $(window).resize(resizeChzn);

  // reroute most submits to saveField function, and bind escape to cancel the field
  $('form').not('#avatar-form, #new-set-form').submit(function(ev) {
    ev.preventDefault();
    saveField(ev);
  })
  .keyup(function(ev) {
    if (ev.keyCode === 27) { cancelField(ev); }
  });

  // save on blur
  $('form.autosave').focusout(saveField);

  // modal forms for avatar and new set
  $('#avatar-form, #new-set-form').submit(function(ev) {
    ev.preventDefault();
  });
  d.on({click: function(e) {
    $('#avatar-form').ajaxSubmit({
      dataType: 'json',
      success: function(data) {
        if(data.avatarlink !== '') {
          $('img.avatar').attr("src", data.avatarlink);
        }
      },
      error: function() {
        alert('An error occurred!');
      }
    });
    $('#avatar-modal').modal('hide');
  }}, '#avatar-submit');

  d.on({click: function(e) {
    $('#new-set-form').ajaxSubmit({
      dataType: 'json',
      success: function(data) {
        window.location.href = data.link;
      },
      error: function() {
        alert('An error occurred!');
      }
    });
    $('#new-set-modal').modal('hide');
  }}, '#new-set-submit');

  // if user's just switching between the input and select and div (fake
  // select), don't autosave. this is necessary because the form's blur
  // event is triggered when a field is blurred, even if the destination
  // field are within the same form
  /* doesn't work because of funky event bubbling
  var onFormBlur;
  $('#skill-form').on('blur', 'input, select, div, ul, li', function(ev) {
    if (ev.target != this) return true;
    onFormBlur = setTimeout(function() {
      $('#skill-form').submit();
    }, 1000);
    ev.stopPropagation();
  }).on('click', 'input, select, div, ul, li', function(ev) {
    if (ev.target != this) return true;
    clearTimeout(onFormBlur);
    ev.stopPropagation();
  });
  */

  // set-info overlay
  d.on({mouseenter: function() {
    $(this).find('.set-info-overlay, .edit-hide-wrapper').stop(true, true).fadeIn();
  }, mouseleave: function() {
    $(this).find('.set-info-overlay, .edit-hide-wrapper').stop(true, true).fadeOut();
  }}, ".set-wrapper");

  // edit, featured, hide
  d.on({click: function() {
    var that = $(this);
    var id = $(this).parents('.set-info-overlay').siblings('input[name="set_id"]').val();
    var url = '';
    if ( $(this).children('i').hasClass('icon-eye-close') ) {
      url = $('#base_url').val() + 'portfolios/hideSet/' + id;
      $.getJSON(url, function() {
        that.html('<i class="icon-eye-open"></i> Show');
        that.parents('.set-info-overlay').siblings('.hidden-set-overlay').show();
      });
    } else {
      url = $('#base_url').val() + 'portfolios/showSet/' + id;
      $.getJSON(url, function() {
        that.html('<i class="icon-eye-close"></i> Hide');
        that.parents('.set-info-overlay').siblings('.hidden-set-overlay').hide();
      });
    }
  }}, ".hide-btn");

  // love button
  d.on({click:function(ev) {
    ev.preventDefault();
    count_love(this);
  }}, '.love-btn');

  // change hash when a tab is clicked
  d.on({click: function() {
    document.location.hash = $(this).attr('href');
  }}, "[data-toggle=tab]");
}

$(function(){

  // Set up fields to be editable on the fly
  setupBinds();

  $("img.lazy").lazyload( {effect: 'fadeIn'} );

  // everything else is ready... show placeholder text for fields which are still blank
  showPlaceholders();

  // qtips!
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

  $('.set-type').each(function() {
    $(this).qtip({
      content: $(this).children('span').html(),
      style: {
        classes: 'ui-tooltip-dark ui-tooltip-tipsy'
      },
      position: {
        my: 'top center',
        at: 'bottom center'
      },
      show: 'mouseover',
      hide: 'mouseout'
    });
  });
  // Run the hearts and loves tooltip thing
  count_setup_tips();

  /* TABS */

  $('#profile-tabs a').click(function(e) {
    e.preventDefault();
    $(this).tab('show');
  });
  $('#profile-tabs a:first').tab('show');
  var activeTab = $('[href=' + window.location.hash + ']');
  // TODO: jshint says 'expected an assignment or function call and instead saw an expression':
  activeTab && activeTab.tab('show');

});

$(window).load(function() {
  setupMasonry();
});
