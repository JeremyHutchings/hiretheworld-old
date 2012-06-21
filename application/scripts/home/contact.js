$(function(){

  $('input[placeholder], textarea[placeholder]').placeholder();

  $('#ticket_submission').validate();

  $('.btn-submit').click(function(ev) {
    ev.preventDefault();
    $('#ticket_submission').submit();
  })
});