$(function()
{
  $('select[name="year"],select[name="month"]').change(function(ev)
  {
    $('input[name="all"]').attr('checked','');
  }); 
})
