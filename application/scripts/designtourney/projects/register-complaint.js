$(function() {
  $('#register-complaint-form').validate();
  $('#response-form').validate();

  $('#delete-entry').click(function(ev){
    return confirmDelete();
  });

  $('#show-response-box').click(function(ev) {
    ev.preventDefault();
    $('#response-form').show();
  });
});