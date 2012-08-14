$(function () {
  $('.image-tip').each(function(){
    $(this).qtip({
        content: $(this).siblings('.tip-content'),
        position: {
          adjust: {
            method: "flip flip"
          },
          viewport: $(window)
        },
       style: {
          classes: 'ui-tooltip-light sample-image'
       }
    });
  });
});