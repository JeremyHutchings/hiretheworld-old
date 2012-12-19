$(function(){
  $('#ticket_submission').validate();

  // set on load to detect for javascript
  $('input[name="js_active"]').val(1);

  $('.btn-submit').click(function(ev) {
    ev.preventDefault();
    $('#ticket_submission').submit();
  });
});