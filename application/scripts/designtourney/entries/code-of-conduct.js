$(function() {
  $("#code-of-conduct-form").validate();
  $('.action').click( function(ev) {
    ev.preventDefault();
    $('#code-of-conduct-form').submit();
  });
});