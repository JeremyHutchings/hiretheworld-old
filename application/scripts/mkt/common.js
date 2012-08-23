$(function(){
  $('.guarantee').popover(
    {
      placement: 'inside top',
      template: '<div class="popover">' +
                  '<div class="arrow"></div>' +
                  '<div class="popover-inner">' +
                    '<div class="popover-content"><p></p></div>' +
                  '</div>' +
                '</div>',
      delay: { show:50, hide:1000 }});
});