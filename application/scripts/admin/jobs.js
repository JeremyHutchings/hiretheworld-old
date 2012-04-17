$(function()
{
  $('.delete').click(function(ev)
  {
    if( !confirmDelete() )
      ev.preventDefault();
  })

  $('.refund').click(function(ev)
  {
    if( !confirm('Are you sure you want to refund this contest?') )
      ev.preventDefault();
  })

  var submit = function(){
    $("form#filter-form").submit();
  };

  var sort = function(ev){
    ev.preventDefault();
    $('#sort_by').val(ev.target.id);
    var direction = $('#sort_order').val();
    if (direction == 'ASC') direction = 'DESC';
    else direction = 'ASC';
    $('#sort_order').val(direction);
    submit();
  }

  var paging = function(ev){
    ev.preventDefault();
    $('#page_number').val(ev.target.getAttribute("data"));
    submit();
  }

  $('#update').live('click',submit);
  $('a.sort').live('click',sort);
  $('a.pagination').live('click',paging);

  $('input.dateISO').datepicker({dateFormat: 'yy-mm-dd'});
});
