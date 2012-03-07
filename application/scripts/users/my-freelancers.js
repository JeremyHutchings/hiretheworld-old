$(function()
{
  $('.freelancer-info').live({
        mouseenter:
           function()
           {
             $(this).children('.remove-button').show();
           },
        mouseleave:
           function()
           {
            $(this).children('.remove-button').hide();
           }
       }
    );
    $('.stars').each(function(){
      $(this).qtip({
        content: {
          text: $(this).siblings('.feedback-summary')
        }
      });
    });
});