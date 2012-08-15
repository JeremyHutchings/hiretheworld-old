var mouseOverSlides = false;

$(document).ready(function() {
  $('.slideshow').cycle({
    fx: 'fade',
    speed: 500,
    timeout: 0,
    pager: '#nav',
    containerResize: 1,
    pause: 1,
    pauseOnPagerHover: 1,
    next: '.slider-right',
    prev: '.slider-left',
    pagerEvent: 'click.cycle',
    pagerAnchorBuilder: function(idx, slide) {
      return '#nav a:eq(' + idx + ')';
    }
  });

  $('.slider-right').fadeIn('slow', function() {$(this).delay(2500).queue(function() { if(!mouseOverSlides) { $(this).fadeOut('slow'); } $(this).dequeue(); }); });
  $('.slider-left').fadeIn('slow', function() {$(this).delay(2500).queue(function() { if(!mouseOverSlides) { $(this).fadeOut('slow'); } $(this).dequeue(); }); });

  $('.slider-right').hover(function () {$(this).css({'cursor':'pointer'})});
  $('.slider-left').hover(function () {$(this).css({'cursor':'pointer'})});

  $('#slides').live('mouseenter', function() { mouseOverSlides = true; $('.slider-right').fadeIn('slow'); $('.slider-left').fadeIn('slow');})
  $('#slides').live('mouseleave', function() { mouseOverSlides = false; $('.slider-right').fadeOut('slow'); $('.slider-left').fadeOut('slow');})
});
