$(function()
{
  $('.share .btn-back a').click(function(ev){
    ev.preventDefault();
    if(!$(this).parent().hasClass('current'))
    {
      var current = $(this).parent().siblings('.current');
      $(this).parent().addClass('current');
      current.removeClass('current');
      if($(this).hasClass('mail'))
      {
        $('.share .side-table').hide();
        $('.share .side-table.email').show();
        $('.share .right-side').hide();
        $('.share .right-side.email').show();
      }
      else if($(this).hasClass('facebook'))
      {
        $('.share .side-table').hide();
        $('.share .side-table.empty').show();
        $('.share .right-side').hide();
        $('.share .right-side.facebook').show();
      }
      else if($(this).hasClass('tweet'))
      {
        $('.share .side-table').hide();
        $('.share .side-table.empty').show();
        $('.share .right-side').hide();
        $('.share .right-side.tweet').show();
      }
    }
  });

  $('.share .right-side.email a.action').click(function(ev){
    ev.preventDefault();
    $('.share .right-side.email').hide();
    $('.share .right-side.email-select').show();
  });
});