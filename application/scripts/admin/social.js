$(function(){
  $('a.toggle').click(function(ev){
    ev.preventDefault();
    var id = $(this).attr('data-toggle');
    $('#'+id).toggle();
  })
});