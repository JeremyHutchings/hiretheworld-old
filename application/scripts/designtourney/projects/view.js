var base_url = $('#base_url').val();
var project_id = $('input[name="project_id"]').val();
var token = String((new Date()).getTime()).replace(/\D/gi,'');

$(function()
{
  if( ( $.browser.msie && $.browser.version < 9 ) ) {
    $('.action-link').css('padding-right', '29px');
  }
  pushEvent('Visited a Contest Page');

  if ( $('#mkt_banner').length )
  {
    pushEvent('Visited a Contest Page MKT Banner');
  }

  $('.action-link', '#page-header .nav').click(function(ev) {
    var target = $(this).attr('href');
    var parent = $(this).tab().parent();
    if( parent.hasClass('active') ) {
      $(this).tab().parent().removeClass('active');
      $(target).removeClass('active');
    }
    else {
      ev.preventDefault();
      $(this).tab('show').activate();
    }
  });


  $('a.delete-project').click(function(ev)
  {
     if( !confirm('Are you sure you want to permanently delete this project?') )
     {
       ev.preventDefault();
     }
  });

  $('#end-contest-early').click(function(ev) {
    return confirm( 'Are you sure you want to end your contest early?');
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

  $('input[name="share_link"]').live('click',function()
  {
    $(this).select();
  });

  $('.no-action').click(function(ev) {
    ev.preventDefault();
  });

  $('.label.health').tooltip({placement: 'right'});

  $('#page-header .action-link').click(function(ev) {
    ev.preventDefault();
    $('.action-link').each(function(index, element) {
      $(element).parent('li').removeClass('active');
    });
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

  $('#more-prizes').tooltip({html: true});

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

  $('.feature-checkbox', '#settings').change(function(ev) {
    updateTotals( 'settings' );
  });

  $('select[name="bonus-prizes"]', '#get-more-entries').change(function(ev) {
    updateTotals('features');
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

  $('.paypal-button').click(function(ev) {
    ev.preventDefault();
    if( $('#paypal-form').length ) {
      $('#paypal-form').submit();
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
    var extend = $('input[name="extend"]:checked', tab_pane).length;
    $.ajax({
      type: 'POST',
      url: calc_url,
      data: { extend: extend },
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
    var prizes = new Array();
    var num_bonus_prizes = $('select[name="bonus-prizes"]', '#get-more-entries').val() - $('.bonus-prize-input').length;

    $('.feature-checkbox:checked:not(:disabled)', tab_pane).each(function(index, element) {
      features.push( $(element).val() );
    });
    $('.prize-input').each(function(index, element) {
      prizes.push( $(element).val() );
    });
    for( var i = 0; i < num_bonus_prizes; i++ ) {
      prizes.push(50);
    }

    $.ajax({
      type: 'POST',
      url: calc_url,
      data: { features: features, prize: prizes },
      dataType: 'json',
      success: function( data ) {
        updateDisplay( tab_pane, data );
        updateForm( data );
      }
    });
  }
  else if( type == 'settings' ) {
    var tab_pane = $('#settings');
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
}

function updateDisplay( tab_pane, data ) {
  if( data.tax > 0 ) {
    $('.subtotal-amount', tab_pane).text('Subtotal: '+moneyFormat(data.amount)).show();
    $('.tax-amount', tab_pane).text('Tax: '+moneyFormat(data.tax)).show();
  }
  else {
    $('.subtotal-amount', tab_pane).hide();
    $('.tax-amount', tab_pane).hide();
  }

  $('.total-amount', tab_pane).text(moneyFormat(data.total));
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
  else {
    $('#paypal-form-holder').html('').html(data.paypal_form);
  }
}
