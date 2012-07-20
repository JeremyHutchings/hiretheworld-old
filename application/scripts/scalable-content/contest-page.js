$(function()
{
  $('#main-contests').after('<div id="contest-nav" class="span-24 align-center">') 
  .cycle({ 
      fx:     'fade', 
      speed:  'fast', 
      timeout: 5000, 
      pager:  '#contest-nav',
      pause:   1,
      after: onAfter,
      pagerAnchorBuilder: function(idx, slide) {
        return '<a href="#">●</a>' 
      }  
  });

  function onAfter(curr, next, opts, fwd) {
     var $ht = $(this).height();
     $('.project-tab').click();
     //set the container's height to that of the current slide
     $(this).parent().animate({height: $ht});
  }
});