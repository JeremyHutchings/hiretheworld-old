$(function()
{
  $('.delete').click(function(ev)
  {
    if( !confirmDelete() )
      ev.preventDefault(); 
  }) 
});
