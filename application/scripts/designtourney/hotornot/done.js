$(function()
{
  var page = 1;
  var project_id = $('input[name="project_id"]').val();
  var code = $('input[name="code"]').val();
  var base_url = $('#base_url').val();
  
  $.get(base_url + 'designtourney/hotornot/entries_ajax/' + project_id + '/' + code + '/' + page + '/',function(data)
  {
    $('#entries').html(data);
  });

  $('.pagination a').live('click',function(ev)
  {
    ev.preventDefault();
    $.get($(this).attr('href'),function(data)
    {
      $('#entries').html(data);
    });    
  });
});