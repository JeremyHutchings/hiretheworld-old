$(function()
{
  $('#main-contests').after('<div id="contest-nav" class="span-5 align-center">') 
  .cycle({ 
      fx:     'fade', 
      speed:  'fast', 
      timeout: 5000, 
      pager:  '#contest-nav',
      pause:   1,
      pagerAnchorBuilder: function(idx, slide) {
        return '<a href="#">●</a>' 
      }  
  });
});