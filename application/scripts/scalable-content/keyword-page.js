$(function()
{
  $('a').live('click', function()
  {
    $(this).attr('href', $(this).attr('href').replace('freelance/jobs/create', 'freelance/jobs/new_job/0/'+$('input[name="skill_id"]').val()));
  });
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