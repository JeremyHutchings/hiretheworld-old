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

  // Set the user level, when user level dropdown changes
  $('select[name="designer-level"]').change( function(ev) {
    if( confirm('Are you sure you want to change the designer level for this guy?') ) {
      var current_level = $(this).data('current-level');
      var next_level = $(this).find(':selected').data('value');
      var note = '';
      if( next_level < current_level )
        var note = prompt('Why are you demoting this designer? Your answer will be emailed to them. If you don not want to send them an email, leave this box blank');
      var url = $(this).val();
      if( $.trim(note) != '' )
        url += note;
      if( note != null )
        window.location.href = url;
    }
  });

  // add confirmations to action buttons
  $('.action.normal-ban').click(function(ev) {
    if (!confirm("really ban?"))
    {
      ev.preventDefault();
    }
  });

  $('.action.ninja-ban').click(function(ev) {
    if (!confirm("really ninja ban?"))
    {
      ev.preventDefault();
    }
  });

  $('.action.reset-password').click(function(ev) {
    if (!confirm("really reset password?"))
    {
      ev.preventDefault();
    }
  });

});
