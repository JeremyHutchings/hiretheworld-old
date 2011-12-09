$(function(){
  $('div.interview').change(function(ev){
    $(this).scrollTop($(this).find('div.interview-thread').height()+30);
  }).change();
});
