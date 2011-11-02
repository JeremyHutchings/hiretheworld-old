$(function() {
  $("#code-of-conduct-form").validate();
  $('.action').click( function(ev) {
    ev.preventDefault();
    $('#code-of-conduct-form').submit(); //Check validation rules for the code of conduct form. Handled in views/designtourney/entries/codeofconduct.php
  });
});