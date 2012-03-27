$(function()
{
  $('input.date').datepicker({dateFormat: 'yy-mm-dd'});
  $('tr.clickable').click(function(ev)
  {
    $(this).next('tr').toggle();
  });

  $('a#filter-link').click(function(ev)
  {
    $('div#filter-content').toggle();
  })

  $('a#submit-date').click(function(ev)
  {
    ev.preventDefault();
    var start_date = $('input[name="start_date"]').val();
    var end_date = $('input[name="end_date"]').val();

    location.href = $('#base_url').val()+'admin/campaigns/'+start_date+'/'+end_date+'/';
  })

  $('input#code').change(function(ev)
  {
    alert('Handler for .change() called.');
  })
});