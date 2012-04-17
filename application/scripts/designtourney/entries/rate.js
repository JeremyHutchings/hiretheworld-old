$(function(){
  var token = String((new Date()).getTime()).replace(/\D/gi,'');
  if( $('input[name="enable-rating"]').length == 0 )
    $('input.star').rating('disable');

  $('.bd').each(function()
  {
    $(this).qtip({
        content: {
          text: $(this).children('.image-tip')
        },
        position: {
          my: 'left center',
          at: 'right center',
          adjust: {
            method: "flip flip"
          },
          viewport: $(window)
        },
        style: {
          classes: 'ui-tooltip-light ui-tooltip-rounded'
        }
    });
  });

  $('.restore').click(function(ev) {
    ev.preventDefault();
    thisbucket = $(this).parentsUntil('.bucket-shape').parent();
    if(thisbucket.hasClass('maximized'))
    {
      thisbucket.removeClass('maximized');
      thisbucket.children('.bucket-box').removeClass('maximized-bucket');
      thisbucket.children('.bucket-inside').removeClass('maximized-header').children('.icon-restore').css('background-image', "url(/application/images/projects/icon-bucket-maximize.png)");
      thisbucket.siblings().show();
    }
    else
    {
      thisbucket.siblings('.bucket-shape').hide();
      thisbucket.addClass('maximized');
      thisbucket.children('.bucket-box').addClass('maximized-bucket');
      thisbucket.children('.bucket-inside').addClass('maximized-header').children('.icon-restore').css('background-image', "url(/application/images/projects/icon-bucket-restore.png)");
    }

  });
  $('.minimize-maximize').click(function(ev) {
    ev.preventDefault();
    if($(this).html() == '_') { $(this).html('MAX'); } else { $(this).html('_'); }
    $(this).parent().parent().next().toggle();
  });
  $(".list").dragsort({ dragSelector: "div", dragBetween: true, dragStart: function() { processStart($(this).attr('id')); }, dragEnd: function(){ processMove($(this).attr('id'));}, placeHolderTemplate: "<li class='placeHolder entries-block-rating' style='background: #666666;'><div></div></li>" });
  $('.forward').click(function(ev) {
    ev.preventDefault();
    $(".bottom-slider-box .slider-images").animate({
        scrollLeft : '+=800'
    }, 500);
  });
  $('.back').click(function(ev) {
    ev.preventDefault();
    $(".bottom-slider-box .slider-images").animate({
        scrollLeft : '-=800'
    }, 500);
  });
  $('.end').click(function(ev) {
    ev.preventDefault();
    $(".bottom-slider-box .slider-images").animate({
        scrollLeft : $('.slider-images').find('.entries-block-rating').length*150
    }, 500);
  });
  $('.beginning').click(function(ev) {
    ev.preventDefault();
    $(".bottom-slider-box .slider-images").animate({
        scrollLeft : 0
    }, 500);
  });
});

function processStart(id)
{
  $('.tooltip').hide();
  draggedFrom=id;
  $('#'+id).children('.empty').hide();

}
function processMove(id)
{
  $('#'+draggedFrom).children('.empty').show();
  var stripped_id = id.substring(3);
  var draggedTo = $('#'+id).parent();
  var newIndex = draggedTo.children().index($('#'+id));
  var url = $('#base_url').val()+'designtourney/entries/processMove/' + stripped_id + '/' + draggedTo.attr('id') + '/' + newIndex +'/?'+token;
  var movedItem = $('#'+id);
  if(draggedTo.attr('id') == 'list0')
  {
    movedItem.find('.list-items').show();
    movedItem.find('.make_not_interested').show();
    movedItem.find('.rating-cancel').click();
  }
  else if(draggedTo.attr('id') == 'list-1')
  {
    movedItem.find('.list-items').show();
    movedItem.find('.make_not_interested').hide();
    movedItem.find('.rating-cancel').click();
  }
  else
  {
    movedItem.find('.list-items').hide();
  }
  $.get(url, function(data) {
      var param = new Object();
      param['rating'] = draggedTo.attr('id').substring(4);
      pushEvent('Rate an Entry', param);
      var comma_position = data.search(' , ');
      var large_image = data.substr(0, comma_position);
      var small_image = data.substr(comma_position+3);
      if(data != 1 && data != 0)
      {
        movedItem.find('img.image_preview').attr('src', small_image);
        movedItem.find('div.tooltip img').attr('src', large_image);
      }
  });
}
