$(function()
{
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

  $("input").keypress(function(ev) {
    if ( ev.which == 13 ) {
       ev.preventDefault();
       submit();
     }
  });

  // add confirmation to reset password button
  $('.reset-password').click(function(ev) {
    if (!confirm("really reset password?"))
    {
      ev.preventDefault();
    }
  });

});
