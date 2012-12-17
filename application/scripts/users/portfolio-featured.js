/*
 * This script is an add-on to profile.js and shouldn't be included separately
 */
function updateSetOrder() {
  var data = $('#featured-boxes-container').sortable('refresh').sortable('serialize');
  var url = '/portfolios/processFeaturedSetsOrder';
  $.post(url, data);
}

$(function() {
  // make sets sortable
  $('#featured-boxes-container').sortable({
    cursor: "move",
    items: ".set-wrapper",
    update: updateSetOrder
  });

  // qtips
  $('#featured-boxes-container.active').each(function(){
    $(this).qtip({
      content: $(this).next('.tooltip-content').html(),
      style: {
        classes: 'ui-tooltip-dark ui-tooltip-tipsy'
      },
      position: {
        my: 'bottom center',
        at: 'top center'
      },
      show: 'mouseover',
      hide: 'mouseout'
    });
  });
});
