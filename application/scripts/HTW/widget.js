$(document).ready(function(){
  $('.widget').children('.widget-header').click(
    function(ev){
      if ( $(this).next('.widget-dropdown').css('display') === 'block' )
      { 
        $(this).next('.widget-dropdown').hide('fast');
        $(this).find('span.down-arrow').attr('class','up-arrow');
      }
      else if ( $(this).next('.widget-dropdown').css('display') === 'none' )
      {
        $(this).next('.widget-dropdown').show('fast');
        $(this).find('span.up-arrow').attr('class','down-arrow');
      }
  });
});