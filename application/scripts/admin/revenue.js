$(function()
{
  $('input.date').datepicker({dateFormat: 'yy-mm-dd'});
  $('tr.subtotal').click(function(ev)
  {
    var detailsClass = $(this).attr('class').match(/details-[a-zA-Z]*/);
    $('tr.breakdown.'+detailsClass).toggle(); 
  });
  
  $('a#filter-link').click(function(ev)
  {
    $('div#filter-content').toggle(); 
  });

  $('a#submit-date').click(function(ev)
  {
    ev.preventDefault();
    var start_date = $('input[name="start_date"]').val();
    var end_date = $('input[name="end_date"]').val();
    var type = $('#chart-type-select').val();
    
    location.href = $('#base_url').val()+'admin/revenue/'+start_date+'/'+end_date+'/'+type+'/'; 
  });

  $('#chart-type-select').change(function()
  {
    var start_date = $('input[name="start_date"]').val();
    var end_date = $('input[name="end_date"]').val();
    
    location.href = $('#base_url').val() + 'admin/revenue/' + start_date + '/' + end_date + '/' + $(this).val(); 
  });

  $('.export-btn').click(function(ev)
  {
    ev.preventDefault();

    var start_date = $('input[name="start_date"]').val();
    var end_date = $('input[name="end_date"]').val();
    var type = $('#chart-type-select').val();

    location.href = $('#base_url').val() + 'admin/revenue/' + start_date + '/' + end_date + '/' + type + '/true'; 
  });
});
