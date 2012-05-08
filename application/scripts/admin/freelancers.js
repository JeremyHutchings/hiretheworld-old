$(function()
{
  $('tr.total').click(function(ev)
  {
    var detailsClass = $(this).attr('class').match(/details-[a-zA-Z]*/);
    $('tr.breakdown.'+detailsClass).toggle();
  });

});