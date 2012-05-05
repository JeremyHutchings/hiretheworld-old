$(function(){
  $('.checkbox').click(function(ev) {
    var checkbox = $(this);
    ev.preventDefault();
    if( checkbox.hasClass('checked') ) {
      checkbox.removeClass('checked');
    }
    else
      checkbox.addClass('checked');
  });
});

/*
  This function sets the proper share actions
  in the hidden input field, when checkboxes are
  clicked
*/
function setActions() {
  $('a.checkbox.checked').each(function(index, element) {
    var element = $(element);
    $('<input type="hidden" name="share_actions[]" value="'+element.attr('data-action')+'" />').appendTo('#social-sharing');
  })
}
