$(document).ready(function(){
  $('.widget').children('.widget-header').click(
    function(ev){
      if ( $(this).next('ul').css('display') === 'block' )
      { 
        $(this).next('ul').hide('slow');
        $(this).find('div.down-arrow').attr('class','up-arrow');
        $(this).next('div.foot').css('padding-top', '15px');
        $(this).find('div.foot').css('padding-top', '15px');
      }
      else if ( $(this).next('ul').css('display') === 'none' )
      {
        $(this).next('ul').show('slow');
        $(this).find('div.up-arrow').attr('class','down-arrow');
        $(this).find('div.foot2').attr('class', 'foot');
      }
  });
});