$(function() {

  // Set up chose for skills
  $('#skills').chosen({add_new_options: false, required: false, default_text: ''}).change( function(ev) {
    // Need this to make sure placeholder labels don't go outta wack
    $(window).resize();
  });
});