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
    }
  });
  $('#show').change(function(ev)
  {
    window.location.href=base_url+$('#uri').val()+'/'+$('#show').val()+'/';
  });

  $('a.help').tooltip().dynamic();
  $('a#vote, a.help, a.close').click(function(ev) {
       ev.preventDefault();
  });

    $('a#vote').click(function(ev) {
    ev.preventDefault();
    $.fallr('show', {content: $('div#ask_div').html(),
        position: 'center',
        icon: 'form',
        width: '485px'
      });

  //   $('#ask_div').dialog(
  // {
  //   autoOpen: false,
  //   height: 200,
  //   width:425,
  //   modal: true,
  //   draggable: true,
  //   hide: 'slide',
  //   title: 'Ask Your Friends'
  // }).dialog('open');
  });

  $('a.close').click(function(ev) {
    ev.preventDefault();
    var link = $('a#link').value;
    alert(link);
    $.fallr('show', {content: $('div#close_div').html(),
        position: 'center',
        icon: 'form',
        buttons: {
          button1: {text: 'End Contest'},
          button2: {text: 'Cancel'}
        }
      });
    // $('#close_div').dialog(
    // {
    //   autoOpen: false,
    //   height: 200,
    //   width:425,
    //   modal: true,
    //   draggable: true,
    //   hide: 'slide',
    //   title: 'End Contest'
    // }).dialog('open');
  });

  $('select[name="comment_sorter"]').change(function(ev)
  {
    var current_sorter = $('#current_sorter').val(),
        sorter = $(this).val();
    if( sorter === 'ph' )
    {
      $('.comment').not('.owner').fadeOut();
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

  $('a#showStats').click(function(ev)
  {
    var url = $('#base_url').val()+'designtourney/projects/statistics/'+project_id+'/?'+token;
    ev.preventDefault();
    $('div#statsContainer').load(
      url,
      function()
      { 
        $.fallr('show', {content: $('div#statsContainer').html(),
        position: 'center',
        icon: 'form',
        width: '485px'
      })
        //$('div#statsContainer').dialog('open');
      }
    );
  });
  $('div#statsContainer').dialog(
  {
    autoOpen: false,
    height: 500,
    width:425,
    modal: true,
    draggable: true,
    hide: 'slide',
    title: 'Project Statistics'
  });
  $('a#send-message').click(function(ev)
  {
    ev.preventDefault();
    var receiver_name = $('input[name="receiver_name"]','form#message-form').val();
    $('#message-box').dialog('option','title','Send '+receiver_name+' a message').dialog('open');
  });
  $('.value-slider:not(#length)').each( function(){
    var id = $(this).attr('id');
    $(this).slider({
      min: 0,
      max: 100,
      step: 1,
      value: $('input[name="'+id+'"]').val(),
      disabled: true
    });
  }); 
});
