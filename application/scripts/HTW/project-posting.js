$(function()
{ 
  function expandDescription(toggler)
  {
    $(this).siblings('.public-description').slideToggle('fast', function(){
      if ($(this).is(':visible')) {
        toggler.attr('src', $('input[name="collapse-img"]').val());
      } else {
        toggler.attr('src', $('input[name="expand-img"]').val());
      }
    });
  }

  $('.description-toggler').live('click', function(ev){
    var toggler = $(this);
    $(this).siblings('.public-description').slideToggle('fast', function(){
      if ($(this).is(':visible')) {
        toggler.attr('src', $('input[name="collapse-img"]').val());
      } else {
        toggler.attr('src', $('input[name="expand-img"]').val());
      }
    });
  });
});