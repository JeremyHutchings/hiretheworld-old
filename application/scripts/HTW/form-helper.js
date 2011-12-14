function countChars() {
  var current_length = $(this).val().length;
  var max_length = $(this).attr('maxlength');
  var length_remaining = max_length - current_length;
  var name = $(this).attr('name');
  var span = $('.char-count', 'label[for="'+name+'"]');
  span.text(max_length - current_length);
  
  if( length_remaining < 10 && !span.hasClass('error') )
    $(this).val() = field.val().substring(0,maxlen);
  else if( length_remaining > 10 )
    span.removeClass('error');
}
