$(document).ready(function() {
  $('.tooltip-comment').each(function(){ $(this).qtip({ content: { text: $(this).next('div.tooltip').html() }, position: { my: 'bottom center', at: 'top center', adjust: { method: "flip flip" }, viewport: $(window) }, style: { classes: 'ui-tooltip-light ui-tooltip-rounded' } }); });
});
