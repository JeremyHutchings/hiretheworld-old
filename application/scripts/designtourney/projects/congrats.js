$(function()
{
  $('.coupon').qtip({
    content: 'We\'ve sent you an email with this information.',
    style:
    {
      classes: 'ui-tooltip-htw-red ui-tooltip-rounded'
    },
    position:
    {
      my: 'left center',
      at: 'right center'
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