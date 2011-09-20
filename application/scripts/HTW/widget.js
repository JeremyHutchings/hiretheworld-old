$(document).ready(function(){
  $('.widget').children('.widget.grey').click(
    function(ev){
      if ( $(this).next('ul').css('display') === 'block' )
      { 
        $(this).next('ul').hide('slow');
        $(this).find('div.down-arrow').attr('class','up-arrow');
        $(this).find('img.down').attr('src','application/images/widget/dashboard-widgets-up.png');
      }
      else if ( $(this).next('ul').css('display') === 'none' )
      {
        $(this).next('ul').show('slow');
        $(this).find('div.up-arrow').attr('class','down-arrow');
        $(this).find('img.down').attr('src','application/images/widget/dashboard-widgets-down.png');
      }
  });
});