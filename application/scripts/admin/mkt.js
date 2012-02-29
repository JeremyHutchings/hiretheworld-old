$(document).ready(function() {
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
  });
