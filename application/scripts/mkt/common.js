$(function(){
  $('.guarantee').popover(
    {
      placement: 'top', 
      template: '<div class="popover">' +
                  '<div class="arrow"></div>' +
                  '<div class="popover-inner">' +
                    '<div class="popover-content"><p></p></div>' +
                  '</div>' +
                '</div>'  });
});