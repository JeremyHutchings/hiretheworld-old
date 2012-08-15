$(function()
{
  $('.coupon').qtip({
    content: 'We\'ve sent you an email with this information.',
    style:
    {
      classes: 'ui-tooltip-htw-yellow ui-tooltip-rounded'
    },
    position:
    {
      my: 'bottom right',
      at: 'left top',
      target: $('.code')      
    }
  });

  $('.coupon').on(
  {
    mouseenter: function()
    {
      $('.code', this).addClass('highlight');
    },
    mouseleave: function()
    {
      $('.code', this).removeClass('highlight');
    }
  });
});