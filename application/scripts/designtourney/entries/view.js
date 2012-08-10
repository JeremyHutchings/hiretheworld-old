$(function(ev)
{
  var curr = 0;
  var scrollleft = false;
  var scrollright = false;


	if( $('input[name="entry_number"]').length == 1 )
		$('textarea[name="body"]','form#formcomment-form"').val('Regarding Entry #'+$('input[name="entry_number"]').val()+': ');

  $('img.entry').imgCenter(
  {
    centerVertical: false,
    scaleToFit: false
  }).show();

  var offset = $('img.entry').css("margin-left");
  $('.winner-ribbon').css("margin-left", offset).show();

  $('a#comment').click(function(ev)
  {
    ev.preventDefault();
    var value = $('textarea').val();
    $('textarea','form#formcomment-form').val('').focus().val(value);
  });

  $("#tS2").thumbnailScroller({
        scrollerType:"hoverAccelerate",
        scrollerOrientation:"horizontal",
        scrollSpeed:2,
        scrollEasing:"easeOutCirc",
        scrollEasingAmount:600,
        acceleration:2,
        scrollSpeed:800,
        noScrollCenterSpace:10,
        autoScrolling:0,
        autoScrollingSpeed:2000,
        autoScrollingEasing:"easeInOutQuad",
        autoScrollingDelay:500
    });

  var prev = $('.current').prev().attr('href');
  var next = $('.current').next().attr('href');
  $('#next').attr('href', next);
  $('#prev').attr('href', prev);

  if (prev == undefined)
  {
    $('#prev').hide();
  }

  if (next == undefined)
  {
    $('#next').hide();
  }

});

