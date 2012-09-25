function setNicheURL() {
  $.getJSON($('#base_url').val() + 'scalable_content/makeNichePageURL/' + $('#name').val() + '/', function (data) {
    $('#niche_url').val(data.name);
    if(!data.success) {
      $('.niche-error').html(data.error).addClass('error');
      $('#niche_add').attr('disabled', 'disabled');
    } else {
      $('.niche-error').html('').removeClass('error');
      $('#niche_add').removeAttr('disabled');
    }
  });
}

$(document).ready(function() {

  $('.niche-list').chosen({add_new_options: false}).change( function()
  {
    // console.log($(this).parent('form')[0].action);
    var tmpform = $(this).parent('form');
    $('#ajax-loader').modal({close:false, maxHeight:70, maxWidth:120});
    $(tmpform).ajaxSubmit({
      url : $(this).parent('form')[0].action,
      dataType: 'json',
      success: function( data ){
        // console.log(er);
        if( data.data == "true" ) {
        }
        else {
          $.fallr('show', {
            content: 'Problem saving niches, sorry. Refresh and try again?'
          });
        }
      },
      error: function(er) {
        console.log(er);
        $.fallr('show', {
          content: 'Problem saving niches, sorry. Error logged to console. Refresh and try again?'
        });
      },
      complete: function (XMLHttpRequest, textStatus) {
        // console.log(tmpform.find('div#niches-saved'));
        $.modal.close();
      }
    });
  });

  $('.thumb').each(function() {
     $(this).qtip({
        content: $(this).children('.image-tip'),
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

  $('.download-images').click(function(ev){
    ev.preventDefault();
    var epid = $(this).attr("id");
    var pid;
    var arr = [];

    if ($('input[name="'+epid+'"].dlcheckbox').is(':checked'))
    {
      $('.dlcheckbox').each(function() {
        if ($(this).is(':checked'))
        {
          var pid = $(this).attr("name").substr(8);
          arr.push($('input[name="entries-' + pid + '"]').val());
        }
      });
      $('input[name="all"]').val(JSON.stringify(arr));
      $('#all-items').submit();
    }

    else
    {
      $('form.'+epid).submit();
    }

  });

  $('select[name="niches_for_landing_page"]').live('change', function ()
  {
    window.location.href = $('#base_url').val() + 'admin/landing_pages/';
  });

  $('#niche-button').click(function(ev){
    ev.preventDefault();
    if ($("div.niche-input").is(":hidden")) {
      $("div.niche-input").slideDown();
    } else {
      $("div.niche-input").slideUp();
    }
  });

  $('#name').change(function (ev) {
    setNicheURL();
  });

  $('#selected').live('change', function()
  {
    var len = $(this).next('input[type=hidden]').length;
    var val = $(this).next('input[type=hidden]').val();
    window.location = $(this).next('input[type=hidden]').val();
  });

  var x1 = $('#x1').html();
  var y1 =  $('#y1').html();
  var x2 =  $('#x2').html();
  var y2 =  $('#y2').html();

  $('#picture-container img').Jcrop({onSelect: updateCoords, minSize: [130, 130], setSelect: [x1, y1, x2, y2] });


  if(x1 != '0' && y1 != '0' && x2 != '0' && y2 != '0')
  {
    $('input[name=point1]').val('('+x1+','+y1+')');
    $('input[name=point2]').val('('+x2+','+y2+')');
  }

  function updateCoords(coords)
  {
      $('input[name=point1]').val('('+coords.x+','+coords.y+')');
      $('input[name=point2]').val('('+coords.x2+','+coords.y2+')');
  }

});
