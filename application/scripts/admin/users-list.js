$(function()
{
  var submit = function(){
    $("form#filter-form").submit();
  };
  
  var sort = function(ev){
    ev.preventDefault();
    $('#sort_by').val(ev.target.id);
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
