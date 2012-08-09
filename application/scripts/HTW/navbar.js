$(function(){
  //When menu items are clicked on the menu should remain open until a click outside or hovering over another menu
  $('.menu, .dropdown').hover(function(ev){
    $('.dropdown').not($(this)).removeClass('hover');
  });

  $('.dropdown').click(function(ev){
    $('.dropdown').removeClass('hover');
    $(this).addClass('hover');
  });

  $('html, body').click(function(ev){
    // If we click inside the dropdown box, keep the dropdown sticky
    if( $(ev.target).closest('#div-login-dropdown').length == 0 )
      $('.dropdown').removeClass('hover');
  });

  $('.dashboard-link').each(function() {
    $(this).qtip({
        content: { text: "Dashboard" },
        position: { my: 'top center', at: 'bottom center' },
        style: { classes: 'ui-tooltip-dark ui-tooltip-rounded' }
    });
  });
});
