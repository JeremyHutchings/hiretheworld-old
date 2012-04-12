$(function()
{
  $('.description-toggler').live('click', function(ev){
    var toggler = $(this);
    $('.public-description', $(this).closest('.project-posting')).slideToggle('fast', function(){
      if ($(this).is(':visible')) {
        toggler.attr('src', $('input[name="collapse-img"]').val());
      } else {
        toggler.attr('src', $('input[name="expand-img"]').val());
      }
    });
  });
});