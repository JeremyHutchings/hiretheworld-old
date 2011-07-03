$(function()
{
  var ct;
  $('form#interests-form').validate();
  var counter = function(){
    ct = 2-$("input:checked").length;
    $("#counter").html("You have "+ct+" categories remaining to select");
  }
  $(':checkbox').click(function(ev){
    if (ct==0&&$(this).is(":checked")) return false;
    else counter();
    return true;
  });
   
  $('a.btn-submit').click(function(ev)
  {
    ev.preventDefault();
    $('form#interests-form').submit();
  }); 
  $('input[name="category_id"]:checked').click();
  $('.help').tooltip({position:"center right", offset: [0,10]});
  counter();
});
