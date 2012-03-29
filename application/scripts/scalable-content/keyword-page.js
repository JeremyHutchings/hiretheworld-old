$(function()
{
  $('.btn-project').click(function(ev){
    ev.preventDefault();
    var category_id = $('select[name="category_id"]').val();
    var url_append = 'null/' + category_id;
    if (category_id == '')
      url_append = '';
    var url = '/freelance/jobs/create/' + url_append;
    $('form#job-options').attr('action', url);
    $('form#job-options').submit();
  });
});