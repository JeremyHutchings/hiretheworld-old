$(function(){
  //When menu items are clicked on the menu should remain open until a click outside or hovering over another menu
  $('.menu, .dropdown').hover(function(ev){
    $('.dropdown').not($(this)).removeClass('hover');
  });

  $('.dropdown').click(function(ev){
    $('.dropdown').removeClass('hover');
    $(this).addClass('hover');
    ev.stopPropagation();
  });

  $(document).click(function(){
    $('.dropdown').removeClass('hover');
  });
});