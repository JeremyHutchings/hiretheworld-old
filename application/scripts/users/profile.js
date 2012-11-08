/*var hash;
if( window.location.hash == '#portfolio' || window.location.hash == '#feedback' )
{
  hash = window.location.hash;
  window.location.hash = '';
}
*/

/**
 * Show the placeholder text in the spans when the field is blank when the page loads
 */
function showPlaceholders()
{
  $('.editable').each( function() {
    if ( $.trim($(this).html()) == '' )
    {
      var placeholder_text = $(this).next('form').children().first().attr('placeholder_html') || $(this).next('form').children().first().attr('placeholder');
      $(this).addClass('placeholder').html(placeholder_text);
    }
  });
}

function hiliteArea() {
  $(this).addClass('hoveredit');
}

function unhiliteArea() {
  $(this).removeClass('hoveredit');
}

function transformIntoField() {
  $(this).hide()
    .next('form').show()
    .children().first().focus().select();
}

/**
 * saveField only saves the first field in the form. This limit is OK for the
 * profile page because only one field should be editable at a time.
 *
 * @param ev event
 * @access public
 * @return void
 */
function saveField(ev) {
  var form;
  if ($(ev.target).is('form'))
    form = $(ev.target);
  else
    form = $(ev.target).parents('form');
  var field = form.children('input:first, select:first, textarea:first');
  var new_val = $.trim(field.val());
  var placeholder_text = field.attr('placeholder_html') || field.attr('placeholder');
  var orig_field = form.prev('.editable');
  var orig_val = $.trim(orig_field.text());

  // only save if the value has changed

  // if new val is blank on a required field, we don't do anything
  // if new val is blank and it was blank to begin with, we don't do anything
  if ( new_val == '' && ( field.is('.required') || orig_val == placeholder_text) ) {
  } else if ( new_val != orig_val ) { // if new val has been changed

    // if it's the skills select, wrap the items in spans
    if ( form.is('#skill-form') ) {
      var val_array = $('#skills').val();
      if (val_array.length > 0) {
        new_val = "";
        for ( i=0; i < val_array.length; i++) {
          new_val += '<span class="skill-item">' + val_array[i] + '</span>';
        }
      }
    // if it's any other select, get the option's text rather than the val
    } else if ( field.is('select') ) {
      new_val = field.children('option:selected').html();
    }

    form.ajaxSubmit(function(data) {
      orig_field.empty().append(new_val).removeClass('placeholder');
      showPlaceholders();
      // TODO: funky success feedback states
    });
  }
  cancelField(ev);
  return false; // return false to prevent normal browser submit
}

function cancelField(ev) {
  var form;
  if ($(ev.target).is('form'))
    form = $(ev.target);
  else
    form = $(ev.target).parents('form');
  form.hide().siblings('.editable').show();
}

function resizeChzn() {
  // make the box as wide as the last textarea
  $('#skills_chzn').css('width', $('#about-edit-box').outerWidth());
  // put the input box on the same line as the choices and adjust the width according to what's left
  var box_width = $('#skills_chzn').width();
  var skills_widths = 0;
  $('.search-choice').each(function(i) {
    skills_widths += parseInt($(this).outerWidth(), 10);
  });
  $('.search-field').css('width', box_width - skills_widths);
}

function setupMasonry() {
  $("#boxes-container").masonry({itemSelector:".set-wrapper", columnWidth:5, isAnimated:false})
}

var page_title;

$(function(){
  // Set the page title
  page_title = $('title').html();

  // Set up fields to be editable on the fly

  // set up hover, unhover and click states
  $('.editable').hover(hiliteArea, unhiliteArea)
    .click(transformIntoField);

  // set up chosen for skills
  $('#skills').chosen({add_new_options: true, required: true, default_text: ''});

  // Adjust the chosen's width
  resizeChzn();
  $(window).resize(resizeChzn);

  // escape cancels the field
  $('form').submit(function(ev) {
    ev.preventDefault();
    saveField(ev);
  })
  .keyup(function(ev) {
    if (ev.keyCode == 27) { cancelField(ev); }
  });

  // save on blur
  $('form.autosave').focusout(saveField);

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

  // everything else is ready... show placeholder text for fields which are still blank
  showPlaceholders();

  //setupMasonry();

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

  /* TABS */
  $('#profile-tabs a').click(function(e) {
    e.preventDefault();
    $(this).tab('show');
  });
  $('#profile-tabs a:first').tab('show');

/*

  $('ul#tabs li').live('click', function(ev){
    ev.preventDefault();
    var name = $(this).attr('id');
    window.History.pushState({state:name}, null, '?'+name);
  });

  $('a.view-tabs').live('click', function(ev){
    ev.preventDefault();
    $('ul#tabs li#'+$(this).attr('id')).click();
  });

  //setRequired();

  $(window).bind('statechange',
    function()
    {

      var name = History.getState().data.state;
      $('a.add-info:not(.hidden)').show();
      $('div#body:not(.hidden)').show();
      $('ul#tabs').find('li').removeClass('current');
      $('#hire-me.action-tab').removeClass('current');
      if(name == 'hire-me')
      {
        pushEvent('Hire Me');
        $('#hire-me.action-tab').addClass('current');
        $('#portfolio-sidebar-container').hide();
        showHireMe();
      }
      else
      {
        $('ul#tabs').find('li#'+name).addClass('current');
        $('#portfolio-sidebar-container').show();
      }

      if ((name != 'hire-me') && ($('#profile-tabs-' + name).length == 0))
      {
        name = $('#active-profile-tab').html();
      }

      $('div.page-container').hide();
      $('div#tabs-container').nextAll('div.page-container#'+name).show();

      // Make sure that the page title is set correctly
      $('title').html(page_title);
    }
  );

  var re = /\?portfolio|\?winningdesigns|\?feedback/i;
  if(re.test(window.location.search))
    window.History.Adapter.trigger(window, 'statechange');
  else if(hash)
    window.History.replaceState({state:hash.substring(1)}, page_title, '?'+hash.substring(1));
  else if(window.History.getState().data.state)
    window.History.Adapter.trigger(window, 'statechange');
  else
    window.History.replaceState({state:'portfolio'}, page_title, '?portfolio');
*/
})
