var hash;
if( window.location.hash == '#portfolio' || window.location.hash == '#feedback' )
{
  hash = window.location.hash;
  window.location.hash = '';
}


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
  $(this).hide();
  $(this).next('form').show()
    .children().first().focus().select();
}

function saveField(ev) {
  // only save if the stuff has changed
  var new_val = $.trim($(this).val());
  var placeholder_text = $(this).attr('placeholder_html') || $(this).attr('placeholder');
  var form = $(this).parents('form');
  var orig_field = form.prev('.editable');
  var orig_val = $.trim(orig_field.text());

  // if new val is blank on a required field, we don't do anything
  // if new val is blank and it was blank to begin with, we don't do anything
  if ( new_val == '' && ( $(this).is('.required') || orig_val == placeholder_text) ) {
  } else if ( new_val != orig_val ) { // if new val has been changed

    // if it's the skills select, wrap the items in spans
    if ( form.is('#skill-form') ) {
      var val_array = $('#skills').val();
      new_val = "";
      for ( i=0; i < val_array.length; i++) {
        new_val += '<span class="skill-item">' + val_array[i] + '</span>';
      }
    // if it's any other select, get the option's text rather than the val
    } else if ( $(this).is('select') ) {
      new_val = $(this).children('option:selected').html();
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
  $(ev.target).parents('form').hide()
    .siblings('.editable').show();
}

var page_title;

$(function(){
  // Set the page title
  page_title = $('title').html();

  $('ul#tabs li#portfolio').addClass('current');

  // Set up fields to be editable on the fly

  // set up hover, unhover and click states
  $('.editable').hover(hiliteArea, unhiliteArea)
    .click(transformIntoField);

  // save on blur
  $('form').on('blur', 'input, select, textarea', saveField);

  // escape cancels the field
  $('form').submit(function(ev) { ev.preventDefault(); })
    .keyup(function(ev) {
      if (ev.keyCode == 27) { cancelField(ev); }
    });

  // set up chosen for skills
  $('#skills').chosen({add_new_options: true, required: true, default_text: ''});

  // Adjust the chosen's width, based on the size of the textarea above it
  $('#skills_chzn').css( 'width', $('textarea:first').outerWidth() - 4);
  $(window).resize( function(ev) {
    $('#skills_chzn').css( 'width', $('textarea:first').outerWidth() - 4);
  });

  // everything else is ready... show placeholder text for fields which are still blank
  showPlaceholders();

/*
  $('a.portfolio-detail').live('click', function(ev){
    ev.preventDefault();
    var id = $(this).parents('.portfolio-box').find('input[name="field_id"]').val();
    var parent = $(this).parents('#section-container');
    $.getJSON($('#base_url').val()+'users/openPortfolioItem/'+id+'/', function(data)
    {
      parent.hide();
      parent.next('#portfolio-detail').html(data.view).show();

      var image = $('div#image-container').find('img');
      $('a#show-portfolio').click(function(ev){
        ev.preventDefault();
        parent.show();
        parent.next('#portfolio-detail').html('').hide();
      });
    }).error(function(){alert('Sorry, the image you are trying to view does not exist.');})
  });
*/

  $('ul#tabs li').live('click', function(ev){
    ev.preventDefault();
    var name = $(this).attr('id');
    window.History.pushState({state:name}, null, '?'+name);
  });

  $('a.view-tabs').live('click', function(ev){
    ev.preventDefault();
    $('ul#tabs li#'+$(this).attr('id')).click();
  });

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
})
