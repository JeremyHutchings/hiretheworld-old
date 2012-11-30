var base_url = $('#base_url').val();
var project_id = $('input[name="project_id"]').val();
var token = String((new Date()).getTime()).replace(/\D/gi,'');

$(function()
{
  $('#message-form').validate(
  {
    submitHandler: function(form)
    {
      $('#message-box').dialog('close');
      $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
      $(form).ajaxSubmit(
      {
        dataType: 'json',
        success: function(data)
        {
          if( data.response === true )
          {
            $.modal.close();
            $(form).clearForm();
            $('body').append('<div id="success-message" class="hidden">Your message was successfully delivered.</div>');
            $('#success-message').dialog(
            {
              autoOpen: true,
              height: 100,
              width: 400,
              modal: true,
              draggable: false,
              hide: 'slide',
              buttons:
              {
                'OK': function()
                {
                  $(this).dialog('close');
                }
              }
            });
          }
          else {
            alert('An error has occured. If this problem continues to happen please contact us via email ( support@hiretheworld.com ) or phone ( 1-888-771-9675 ).');
           }
        }
      });
    }
  });

  pushEvent('Visited a Contest Page');

  if ( $('#mkt_banner').length )
  {
    pushEvent('Visited a Contest Page MKT Banner');
  }

  $('#message-box').dialog(
  {
    autoOpen: false,
    height: 500,
    width:400,
    modal: true,
    draggable: true,
    hide: 'slide',
    buttons:
    {
      'Send': function()
      {
        $('form#message-form').submit();
      }
    }
  });

  $('a.delete-project').click(function(ev)
  {
     if( !confirm('Are you sure you want to permanently delete this project?') )
     {
       ev.preventDefault();
     }
  });


  $('a.delete-comment').click(function(ev)
  {
     if( !confirm('Are you sure you want to permanently delete this comment?') )
     {
       ev.preventDefault();
     }
  });

  $('a.btn-post-comment').click(function(ev)
  {
    ev.preventDefault();
    if( $.trim( $('textarea[name="body"]').val() ) !== '' )
    {
      $(this).parents('form').submit();
    }
    else
    {
      alert('Did you forget to type your comment?');
      replaceDummyButtons();
    }
  });

  $('#show').change(function(ev)
  {
    window.location.href=base_url+$('#uri').val()+'/'+$('#show').val()+'/';
  });

  if( $('a#vote').length )
  {
    if( $.trim($('#vote-qtip').html()).length )
    {
      $('a#vote').qtip({
        content: $('#vote-qtip').html(),
        style : {
          classes : 'ui-tooltip-dark ui-tooltip-rounded vote-qtip',
          tip:
          {
            width: 13
          }
        },
        position :
        {
          my: 'top center',
          at: 'bottom center',
        },
        hide: {
          delay: 100,
          fixed: true
        }
      });
    }
  }

  if( $('.close-btn').hasClass('locked') )
  {
    $('.close-btn').click(function(ev)
    {
      ev.preventDefault();
    });

    $('.close-btn').qtip(
    {
      content: 'You can\'t close a contest with no entries. If you have questions or would like to pause this contest please give us a call at 1-888-771-9675.',
      style :
      {
        classes : 'ui-tooltip-dark ui-tooltip-rounded',
        tip:
        {
          width: 13
        }
      },
      position :
      {
        my: 'top center',
        at: 'bottom center',
      }
    });
  }


  $('a#vote, a.help, a.close').click(function(ev) {
       ev.preventDefault();
  });


  $('input[name="share_link"]').live('click',function()
  {
    $(this).select();
  });

  $('.label.health').tooltip({placement: 'right'});

  $('#page-header .action-link').click(function(ev) {
    ev.preventDefault();
    $('.action-link').each(function(index, element) {
      $(element).parent('li').removeClass('active');
    });
  });

  $('a#vote').click(function(ev) {
    ev.preventDefault();

    if( $(this).hasClass('unlocked') && $('div#ask-container').length )
    {
      var has_code = ($('input[name="project_code"]').val() != '' || $('#share_link').val() != '' );
      var button_text = "Ask Your Design Jury!";
      var save_settings = false;
      // make sure we show the first page when the dialog opens
      if(has_code)
      {
        $('#js-ask-form').hide();
        $('#js-ask-links').show();
        button_text = "Adjust Settings";
      }
      else
      {
        $('#js-ask-form').show();
        $('#js-ask-links').hide();
      }

      $.fallr('show', {content: $('div#ask-div'),
          position: 'center',
          icon: 'chat',
          width: '485px',
          buttons: {
            button1:
            {
              text: button_text,
              onclick: function()
              {
                if(has_code && !save_settings)
                {
                  $('#js-ask-form').show();
                  $('#js-ask-links').hide();
                  $('#fallr-button-button1').html('Save Settings');
                  save_settings = true;
                }
                else
                {
                  $.ajax({
                    url: base_url + 'designtourney/hotornot/generateLink/',
                    data: $('#js-ask-form').serialize(),
                    dataType: 'json',
                    type: 'POST',
                    success: function(data)
                    {
                      if( data )
                      {
                        if( data.response == true )
                        {
                          $('#js-ask-form').fadeOut('fast', function()
                          {
                            $('input[name="share_link"]').val(data.link);
                            $('#js-ask-links').find('#js-share-links').html(data.share);
                            $('input[name="project_code"]').val(data.hot_or_not_code);
                            setupSocialHandlers();
                            $('#js-ask-links').fadeIn('slow');

                          });

                          $('#fallr-button-button1').html('Okay');
                          $('#fallr-button-button2').remove();

                          $.fallr('set',{buttons:
                            {
                              button1:
                              {
                                text: 'Okay',
                                onclick: function()
                                {
                                  $('div#ask-container').load(base_url + 'designtourney/projects/view/' + project_id + '/ #ask-div');
                                  setupSocialHandlers();
                                  $('input[name="share_link"]').val(data.link);
                                  $.fallr('hide');
                                }
                              },
                              button2: null
                            }
                          });
                        }
                      }
                    }
                  });
                }
              }
            },
            button2:
            {
              text: 'Cancel',
              onclick: function()
              {
                $('div#ask-container').html($(this).html());
                $.fallr('hide');
              }
            }

          }
        });
      $('input#page_link').click(function(ev) {
        $(this).select();
      });
    }
  });

  $('a.close').click(function(ev) {
    ev.preventDefault();
    var url = $('#base_url').val()+'designtourney/projects/closeContest/'+project_id;

    var clicked = function(){
      window.location.href = url;
    };

    $.fallr('show', {content: $('div#close_div').html(),
        position: 'center',
        icon: 'warning',
        buttons: {
          button1: {text: 'End Contest', onclick: clicked},
          button2: {text: 'Cancel'}
        }
      });
  });

  $('select[name="comment_sorter"]').change(function(ev)
  {
    var current_sorter = $('#current_sorter').val(),
        sorter = $(this).val();
    if( sorter === 'ph' )
    {
      $('.comment .box:not(.employer)').parents('.comment').fadeOut();
    }
    else if( (current_sorter === 'desc' && sorter === 'asc') || (current_sorter === 'asc' && sorter === 'desc') )
    {
      var comments = $('.comment');
      comments.hide();
      comments.reverseOrder();
      comments.fadeIn();
      if( current_sorter === 'asc' )
      {
        $('#current_sorter').val('desc');
      }
      else
      {
        $('#current_sorter').val('asc');
      }
    }
    else
    {
      $('.comment').fadeIn();
    }
  });
  var current_sorter = $('#current_sorter').val('desc');
  $('select[name="comment_sorter"]').change();

  // $('a#showStats').click(function(ev)
  // {
  //   var url = $('#base_url').val()+'designtourney/projects/statistics/'+project_id+'/?'+token;
  //   ev.preventDefault();
  //   $('div#statsContainer').load(
  //     url,
  //     function()
  //     {
  //       $.fallr('show', {content: $('div#statsContainer').html(),
  //       position: 'center',
  //       icon: 'form',
  //       width: '550',
  //       height: '630',
  //       hide: 'slide'
  //       });
  //     })
  // });

  $('a#send-message').click(function(ev)
  {
    ev.preventDefault();
    var receiver_name = $('input[name="receiver_name"]','form#message-form').val();
    $('#message-box').dialog('option','title','Send '+receiver_name+' a message').dialog('open');
  });

  $('.value-slider:not(#length)').each( function(){
    if( !$(this).hasClass('addon-prize') )
    {
      var id = $(this).attr('id');
      $(this).slider({
        min: 0,
        max: 100,
        step: 1,
        value: $('input[name="'+id+'"]').val(),
        disabled: true
      });
    }
  });

  $('input#page_link').focus(function(ev)
  {
    $(this).select();
  });

  $('#add-prize-link').click(function(ev) {
    ev.preventDefault();
    var last_prize = $('.prize-row').last();
    var new_prize = last_prize.clone();
    var new_prize_label = $('.prize-row').length + 1;
    new_prize_label = ordinal( new_prize_label );

    $('.remove-prize-link', new_prize).remove();
    $('.upgrade-label', new_prize).text( new_prize_label + ' prize');
    $('input', new_prize).after('<a href="#" class="remove-prize-link">remove</a>');
    last_prize.after(new_prize);

    updateTotals( 'prizes' );
  });

  $('input[name="extend"]', '#extend').change(function(ev) {
    updateTotals( 'extension' );
  });

  $('.feature-checkbox', '#get-more-entries').change(function(ev) {
    updateTotals( 'features' );
  });

  $('select[name="bonus-prizes"]', '#get-more-entries').change(function(ev) {
    updateTotals('bonus-prizes');
  });

  $('select[name="dj-rating"]', '#ask-dj').change(function(ev) {
    console.log('hi');
    var rating = $(this).val();
    $.ajax(
    {
      type: 'POST',
      url: '/designtourney/hotornot/saveRating',
      data: {project_id: $('input[name="project_id"]').val(), rating: rating }
    });
  });

  $('#hide-tutorial', '#ask-dj').click(function(ev) {
    ev.preventDefault();
    $('#dj-tutorial', '#ask-dj').toggle();
    if( $(this).text() == 'hide tutorial' )
      $(this).text('show tutorial');
    else
      $(this).text('hide tutorial');
  });

  $('.remove-prize-link').live('click', function(ev) {
    ev.preventDefault();
    $(this).closest('.prize-row').remove();
    updateTotals( 'prizes' );
  });

  $('.upgrade-button').click(function(ev) {
    ev.preventDefault();
    if( $('#upgrade-form').length ) {
      $('#upgrade-form').submit();
    }
  });
});

function updateTotals( type )
{
  var calc_url = $('#base_url').val() + 'designtourney/projects/calculateAddonsPrice/' + $('input[name="project_id"]').val() + '/';

  if( type == 'prizes' ) {
    var prizes = new Array();
    var tab_pane = $('#add-winner');
    $('.prize-input').each(function(index, element) {
      prizes.push( $(element).val() );
    });

    $.ajax({
      type: 'POST',
      url: calc_url,
      data: { prize: prizes },
      dataType: 'json',
      success: function( data ) {
        updateDisplay( tab_pane, data );
        updateForm( data );
      }
    });
  }
  else if( type == 'extension' ) {
    var tab_pane = $('#extend');

    $.ajax({
      type: 'POST',
      url: calc_url,
      data: { extend: 1 },
      dataType: 'json',
      success: function( data ) {
        updateDisplay( tab_pane, data );
        updateForm( data );
      }
    });
  }
  else if( type == 'features' ) {
    var tab_pane = $('#get-more-entries');
    var features = new Array();
    $('.feature-checkbox:checked:not(:disabled)', tab_pane).each(function(index, element) {
      features.push( $(element).val() );
    });

    $.ajax({
      type: 'POST',
      url: calc_url,
      data: { features: features },
      dataType: 'json',
      success: function( data ) {
        updateDisplay( tab_pane, data );
        updateForm( data );
      }
    });
  }
  else if( type == 'bonus-prizes' ) {
    var tab_pane = $('#get-more-entries');
    var prizes = new Array();
    var num_bonus_prizes = $('select[name="bonus-prizes"]', '#get-more-entries').val();
    $('.prize-input').each(function(index, element) {
      prizes.push( $(element).val() );
    });
    for( var i = 0; i < num_bonus_prizes; i++ ) {
      prizes.push(50);
    }

    $.ajax({
      type: 'POST',
      url: calc_url,
      data: { prize: prizes },
      dataType: 'json',
      success: function( data ) {
        updateDisplay( tab_pane, data );
        updateForm( data );
      }
    });
  }
}

function updateDisplay( tab_pane, data ) {
  if( data.tax > 0 ) {
    $('.subtotal-amount', tab_pane).text('Subtotal: $'+data.amount).show();
    $('.tax-amount', tab_pane).text('Tax: $'+data.tax).show();
  }
  else {
    $('.subtotal-amount', tab_pane).hide();
    $('.tax-amount', tab_pane).hide();
  }

  $('.total-amount', tab_pane).text('$'+data.total);
  if( data.total > 0 )
    $('.upgrade-totals', tab_pane).show();
  else
    $('.upgrade-totals', tab_pane).hide();
}

function updateForm( data ) {
  var pmid = $.trim( $('#pmid').text() );
  $('#upgrade-form').remove();
  if( pmid !== '' ) {
    var upgrade_form = $('<form id="upgrade-form" method="post" action="/designtourney/projects/pay/' + $('input[name="project_id"]').val() + '/credit card/features"></form>');
    upgrade_form.append( $('<input type="hidden" name="payment_method_id" />').val(pmid) );
    upgrade_form.append( $('<input type="hidden" name="addOns" />').val(data.custom) );
    $('html, body').append(upgrade_form);
  }
}
