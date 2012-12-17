/*
 * This script is an add-on to profile.js and shouldn't be included separately
 */
$(function() {
  // make sets sortable
  $('#featured-boxes-container').sortable({
    cursor: "move",
    items: ".set-wrapper"
  });
});
