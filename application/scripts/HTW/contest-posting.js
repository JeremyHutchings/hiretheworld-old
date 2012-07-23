function expandDescription(toggler)
{
  $(toggler).parent().siblings('.public-description').slideDown('fast', function(){
    $(toggler).addClass('open');
    $(toggler).removeClass('closed');
    $(toggler).html('Hide Brief');
  });
}

function collapseDescription(toggler)
{
  $(toggler).parent().siblings('.public-description').slideUp('fast', function(){
    $(toggler).removeClass('open');
    $(toggler).addClass('closed');
    $(toggler).html('View Brief');
  });
}

$(function()
{ 
  $('.description-toggler').live('click', function (ev) {
    ev.preventDefault();
    if($(this).parent().siblings('.public-description').is(':visible')) {
      collapseDescription(this);
    } else {
      expandDescription(this);
    }
  });

  $('.project-tab').live('click', function (ev) {
    ev.preventDefault();
    if($(this).parent().siblings('.contest-posting').children('.public-description').is(':visible')) {
      $(this).parent().siblings('.contest-posting').children('.public-description').hide();
      $(this).parent().siblings('.contest-posting').children('.project-summary').slideDown();
      $(this).siblings('.brief-tab').removeClass('current');
      $(this).addClass('current');
    }
  });

  $('.brief-tab').live('click', function (ev) {
    ev.preventDefault();
    if($(this).parent().siblings('.contest-posting').children('.project-summary').is(':visible')) {
      $(this).parent().siblings('.contest-posting').children('.project-summary').hide();
      $(this).parent().siblings('.contest-posting').children('.public-description').slideDown();
      $(this).siblings('.project-tab').removeClass('current');
      $(this).addClass('current');     
    }
  });
});