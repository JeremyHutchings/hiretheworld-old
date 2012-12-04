$(document).ready(function() {
  $('#read-brief').click(function(ev) {
    ev.preventDefault();
    $('#brief .hidden').toggle('fast');
    if( $(this).hasClass('shown') )
    {
      $(this).removeClass('shown');
      $(this).html('<strong>Read Design Brief <i class="icon-caret-down"></i></strong>');
    }
    else
    {
      $(this).addClass('shown');
      $(this).html('<strong>Hide Design Brief <i class="icon-caret-up"></i></strong>');
    }
  });
})