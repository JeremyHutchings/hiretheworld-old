/*----------------------------------------
 *
 * Sidebar counter tooltips
 *
 ----------------------------------------*/
$(document).ready(function(){
  $('.sidebar .counter').children('div.counter-box').hover(
    function(){
      $(this).children('span').css('display','inline-block');
    },
    function(){
      $(this).children('span').css('display','none');
  });
});