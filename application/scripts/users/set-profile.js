$(function() {

  var chzn_div;
  // Set up chose for skills
  $('#skills').chosen({add_new_options: false, required: false, default_text: ''}).change( function(ev) {
    // Need this to make sure placeholder labels don't go outta wack
    $(window).resize();
  });

  // Count down the char counter on the about field
  $('#about').keyup( function(ev) {
    var chars_remaining = 100 - $(this).val().length;
    $(this).prev('.chars-remaining').text(chars_remaining+ ' characters remaining');
  });

  // Adjust the chosen's width, based on the size of the textarea above it
  $('#skills_chzn').css( 'width', $('textarea:first').outerWidth() - 4);
  $(window).resize( function(ev) {
    $('#skills_chzn').css( 'width', $('textarea:first').outerWidth() - 4);
  });
});