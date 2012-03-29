$(function()
{
  $('.description-toggler').live('click', function(ev){
    var toggler = $(this);
    $('.public-description', $(this).closest('.project')).slideToggle('fast', function(){
      if ($(this).is(':visible')) {
        toggler.attr('src', $('input[name="collapse-img"]').val());
      } else {
        toggler.attr('src', $('input[name="expand-img"]').val());
      }
    });
  });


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