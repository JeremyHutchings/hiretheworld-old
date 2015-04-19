var orig_number = '';
function voteUp (element) {
  var total = parseInt($(element).parent().next().text()) + 1;
  var up_image = $('#base_url').val()+'application/images/projects/thumbs-up.png';
  $(element).parent().next().text(total);
  $(element).parent().prepend('<img src='+up_image+' />');
  $(element).parent().fadeIn('slow');
  $(element).remove();
}

function saveNumber(project_id) {
  var number = $('input', '#vpe').val();

  $.ajax({
    type: 'post',
    dataType: 'json',
    url: $('#base_url').val() + 'settings/saveNumber/',
    data: { phone_number: number, project_id: project_id},
    success: function(resp) {
      window.location.reload();
    }

  })
}

$(document).ready(function() {
  var project_id = $('input[name="project_id"]').val();
  var page = parseInt($('input#page_number').val());
  var designer_id = $('input[name="designer_id"]');
  var token = String((new Date()).getTime()).replace(/\D/gi,'');
  // var rating = $('input[name="owner_is_rating"]').val();
  var rating = 0;
  var is_rating;
  var base_url = $('#base_url').val();
  var order = $('#entries-order').length ? $('#entries-order').text() : 'rating';
  var filter = 'all';
  if( order == 'unrated' )
  {
    filter = 'unrated';
    order = 'number';
  }
  if( rating )
  {
    url = base_url+'designtourney/projects/entries_ajax/'+project_id+'/'+filter+'/NULL/';
    is_rating = 'yes';
  }
  else
  {
    url = base_url+'designtourney/projects/entries_ajax/'+project_id+'/'+filter+'/'+page+'/';
    is_rating = 'no';
  }

  $('.pagination a').live('click', function(ev)
  {
    ev.preventDefault();
    var url = $(this).attr('href');
    if( filter == 'unrated' )
    {
      url = url.replace('all', 'unrated');
      order = 'unrated';
    }
    window.location.href = url + '?order=' + order;
  });

  $('a[href="#"]','div.bd').live('click', function(ev) {
    ev.preventDefault();
  });

  if( designer_id.length > 0)
  {
    url +=designer_id.val()+'/';
  }
  url += '?'+token;

  $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
  $.get(url+'&rating='+is_rating+'&order='+order,function(data)
  {
    $.modal.close();
    $('div#entries').append(data);

    $('.hot-or-not-average').qtip({
      content: 'Average Rating',
      style : {
        classes : 'ui-tooltip-dark ui-tooltip-rounded vote-qtip',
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

    $('.hot-or-not-total').qtip({
      content: 'Number of people rated',
      style : {
        classes : 'ui-tooltip-dark ui-tooltip-rounded vote-qtip',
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

    // Do we have any entries at all, yet ?
    if( $('input#in_moderation').length > 0 )
    {
      $('#verification').show();
    }

    else if( $('input#entry_count').val() == 0 && is_rating == 'no')
    {
      //
      // No, we have no entries at all yet.
      //
      if ($('input#is_blind').val() == 1) {
        // Blind contest, no entries yet
        $('div#entries').append(
          '<h3 class="span">This is a blind contest, meaning only the contest holder is able to view the entries while the contest is running. The entries will be publicly visible once a winner has been selected.</h3>'
          + '<p class="no-entries">Want to start your own contest? <a href="' + base_url + 'start-a-design-contest/">Click here</a> to get started.<br />'
          + 'Want to submit your own design? <a href="' + base_url + 'designtourney/entries/add/' + project_id + '/">Click here</a> to submit your entry.</p>');
      } else {
        // NOT a blind contest, no entries yet
        $('div#entries').append(
          '<h3 class="span">Our global network of designers have their creativity caps on and will be submitting entries soon!</h3>'
          + '<p class="no-entries">Want to start your own contest? <a href="' + base_url + 'start-a-design-contest/">Click here</a> to get started.<br />'
          + 'Want to submit your own design? <a href="' + base_url + 'designtourney/entries/add/' + project_id + '/">Click here</a> to submit your entry.</p>');
      }
    }
    //
    // Yes, we have some entries, but...
    //
    else if( $('input#is_blind').val() == 1 && $('li.entries-block', 'ul.entry').length <= 0 && is_rating == 'no' ) {
      // Is this a blind contest and I just *see* no entries (because they're not mine/I'm not the owner, probably)?
      $('div#entries').append(
          '<h3 class="span">This is a blind contest, meaning only the contest holder is able to view the entries while the contest is running. The entries will be publicly visible once a winner has been selected.</h3>'
          + '<p class="no-entries">Want to start your own contest? <a href="' + base_url + 'start-a-design-contest/">Click here</a> to get started.<br />'
          + 'Want to submit your own design? <a href="' + base_url + 'designtourney/entries/add/' + project_id + '/">Click here</a> to submit your entry.</p>');
    }
    // Yes we have entries
    else {
      // Nothing to do here, move along...
    }
    $('a[href="#"]','div.bd').css('cursor','default');
    $('input.star').rating(
    {
      required:true,
      callback: function()
      {
        var rating = $(this).val();
        if(rating)
        {
          var url = base_url+'designtourney/entries/processMove/';
          var id = $(this).attr('name').split('_')[1];
          rating = $(this).val();
          $('#li-'+id).find('.list-items').hide();
          $('#list'+rating).prepend($('#li-'+id));
          $.get(url+id+'/list'+rating+'/0/?'+token, function(data)
          {
            var param = new Object();
            param['rating'] = rating;
            pushEvent('Rate an Entry', param);
            var comma_position = data.search(' , ');
            var large_image = data.substr(0, comma_position);
            var small_image = data.substr(comma_position+3);
            if(data != 1 && data != 0)
            {
              $('#li-'+id).find('img.image_preview').attr('src', small_image);
              $('#li-'+id).find('div.tooltip img').attr('src', large_image);
            }
            if( !data )
              window.location.href = $('#base_url').val()+data;
          });
        }
      }
    });
    $('form#winner-form').validate(
    {
      submitHandler: function(form)
      {
        $('#winner_selection').dialog('close');
        $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
        form.submit();
      }
    });
    $('#winner_selection').dialog(
    {
      autoOpen: false,
      height: 350,
      width:500,
      modal: true,
      draggable: true,
      resizable: false,
      hide: 'slide',
      title: 'Select a winner',
      buttons:
      {
        'Award this entry': function()
        {
          $('form#winner-form').submit();
        }
      }
    });
    $('a.winner-btn').click(function(ev)
    {
      ev.preventDefault();
      if ($(this).hasClass('non-guaranteed'))
      {
        $.fallr('show', {
          content: 'You must guarantee the prizes before you can select winners',
          position: 'center',
          icon: 'error'
        });
      }
      else if ($(this).hasClass('unverified'))
      {
        $.fallr('show', {
          content: 'You must complete verification for your payment methods before you can select winners. Please <a href="' + $('#base_url').val() + 'financials/payments/">complete verification on your payment methods</a> to proceed.',
          position: 'center',
          icon: 'error'
        });
      }
      else
      {
        $('#winner_selection').dialog('open').find('input[name="id"]').val($(this).siblings('input[name="entry_id"]').val());
      }
    });

    $('a.thumb-up').click(function(ev)
    {
      ev.preventDefault();
      var entry_id = $(this).attr('id');
      var designer_id = $('input[name="designer_id"]').val();
      var element = this;
      var name = prompt('Enter your name please!');
      if( name )
      {
        $(element).fadeOut();
        $.post(base_url+'designtourney/entries/voteUp', { "id": entry_id, "name": name}, function(response){
          if(response === '')
          {
            voteUp(element);
          }
        });
      }
    });
    $('a.owner').each(function()
    {
      $(this).qtip({
        content: $(this).parent().siblings('.white_tooltip'),
        position: {
          my: 'top center',
          at: 'bottom center',
          adjust: {
            method: "flip flip"
          },
          viewport: $(window)
        },
       style: {
          classes: 'ui-tooltip-light'
       }
      });
    });

    $('a.owner').click(function(ev)
    {
      ev.preventDefault();
    });
    $('li.owner').click(function(ev)
    {
      $(this).children('a.owner').focus();
    });
    url = $('#base_url').val()+'/application/scripts/designtourney/entries/rate.js';
    $.getScript(url+='?'+token);
    setupSocialHandlers();

    // Payment verification
    if( $('#call_now').length ) {
      $('#call_now').click(function(ev) {
        ev.preventDefault();
        $.ajax({
          url: $('#base_url').val() + 'designtourney/projects/callNumber/'+project_id,
          type: 'get'
        });

        $('#verification').fadeOut(function() {
          $('#secure_code').fadeIn();
        });
      });

      $('#verify_now').click(function(ev) {
        ev.preventDefault();
        var code = $('#secure_digits').val();
        window.location.href = $('#base_url').val() + 'designtourney/projects/verify?code='+code+'&id='+project_id;
      });

      $('#edit-verification-number').click(function(ev) {
        ev.preventDefault();
        if( orig_number == '' ) {
          orig_number = $('input', '#vpe').val();
        }

        $('#vp').hide();
        $('#vpe').show();
        $('input[name="vpe"]', '#vpe').focus();
        $('#call_now').hide();
      });

      $('input', '#vpe').keypress(function(ev) {
        if( ev.keyCode ===13) {
          if( $('input', '#vpe').val() == orig_number) {
            $('#vp').show();
            $('#vpe').hide();
            $('#call_now').show();
          } else {
            saveNumber(project_id);
          }
        }
      });

      $('input', '#vpe').focusout(function(ev) {
        if( $('input', '#vpe').val() == orig_number) {
          $('#vp').show();
          $('#vpe').hide();
          $('#call_now').show();
        } else {
          saveNumber(project_id);
        }
      });
    }
  });

  $('.design-contests .desc').hide();
  $('.design-contests table tr').hover(function() {
    $(this).find('.desc').show();
  }, function() {
    $('.design-contests .desc').hide();
  })

  $('.design-contests table tr').find('.thumb').each(function()
  {
    $(this).qtip({
      content: $(this).children('.tooltip').html(),
      position: {
        my: 'left bottom',
        at: 'right top',
        adjust: {
          method: "flip flip"
        },
        viewport: $(window)
      },
      style: {
        classes: 'ui-tooltip-light ui-tooltip-rounded entry-thumb',
      }
    });
  });
});