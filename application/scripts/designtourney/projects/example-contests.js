$('document').ready(function() {
  $('.image_preview').hover(function(){
    $(this).next('.tooltip').show();
  },
  function(){
    $(this).next('.tooltip').hide();
  });
  $('input:checkbox').change(function() {
    console.log($(this).attr('name'));
  });
})