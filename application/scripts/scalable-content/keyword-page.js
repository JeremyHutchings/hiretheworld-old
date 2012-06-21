$(function()
{
  $('.more-toggler').live('click', function(ev){
    var toggler = $(this);
    if($(this).closest('.info-box').is(':visible')) {
      $('.elip').hide();
    }
    $('.more', $(this).closest('.info-box')).slideToggle('fast', function(){
      if ($(this).is(':visible')) {
        toggler.attr('src', $('input[name="collapse-img"]').val());
      } else {
        toggler.attr('src', $('input[name="expand-img"]').val());
        $('.elip').show();
      }
    });
  });
  $('a#search-button').live('click',function(ev)
  {
    ev.preventDefault();
    $('form#search-form').submit();
  });
});