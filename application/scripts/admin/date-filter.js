$(function()
{
  $('input.date').datepicker({dateFormat: 'yy-mm-dd'});

  $('a#submit-date').click(function(ev)
  {
    ev.preventDefault();
    var start_date = $('input[name="start_date"]').val();
    var end_date = $('input[name="end_date"]').val();
    var page = $('input[name="view_page"]').val();
    
    location.href = $('#base_url').val()+ page + '/'+start_date+'/'+end_date+'/'; 
  })
});