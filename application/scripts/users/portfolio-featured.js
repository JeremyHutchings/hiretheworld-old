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
});
