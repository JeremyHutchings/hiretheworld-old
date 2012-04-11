$(function()
{
  $('.btn-back a').click(function(ev){
    ev.preventDefault();
    if(!$(this).parent().hasClass('current'))
    {
      var current = $(this).parent().siblings('.current');
      $(this).parent().addClass('current');
      current.removeClass('current');
      if($(this).hasClass('mail'))
      {
        $('.side-table').hide();
        $('.side-table.email').show();
        $('.right-side').hide();
        $('.right-side.email').show();
      }
      else if($(this).hasClass('facebook'))
      {
        $('.side-table').hide();
        $('.side-table.empty').show();
        $('.right-side').hide();
        $('.right-side.facebook').show();
      }
      else if($(this).hasClass('tweet'))
      {
        $('.side-table').hide();
        $('.side-table.empty').show();
        $('.right-side').hide();
        $('.right-side.tweet').show();
      }
    }
  });

  $('.right-side.email a.action').click(function(ev){
    ev.preventDefault();
    $('.right-side.email').hide();
    $('.right-side.email-select').show();
  });
});