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

  $('input[type="radio"][name="copy_type"]').click(function(ev) {
    $('input[type="radio"][name="copy_type"]').nextAll('input').hide();
    $(this).next('input').show();
  });
});