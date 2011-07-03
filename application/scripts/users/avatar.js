$(function(){
  $('input[type="radio"]','form#avatar-form').click(function(ev){
    var file_field=$('<input type="file" name="image" />');
    $('input[type="file"]','form#avatar-form').after(file_field).remove();
  });
  
  $('input[type="file"]','form#avatar-form').click(function(ev){
    $('input[type="radio"]','form#avatar-form').attr('checked','');
  });

  $('a#change-avatar').live('click',function(ev){
    ev.preventDefault();
    $('form#avatar-form').submit();
  });
});
