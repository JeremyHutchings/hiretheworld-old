$(function() {
  $('.edit').click(function(ev){
    ev.preventDefault();
    history.go(-1);
  });
  $('.contest-header a').click(function(ev){
    ev.preventDefault();
  });
  $('a[href="#top"]').click(function(ev){
    ev.preventDefault();
    $('html, body').animate({
      scrollTop: $('body').offset().top
    }, 1111);
  });
  $('.upload-entry, .submit-pitch, .package').click(function(ev){
    ev.preventDefault();
  });
  $("#brief div.listFilter a").click(function(ev){
    ev.preventDefault();
    $('html, body').animate({
      scrollTop: $($(this).attr('href')).offset().top
    }, 1111);
  });
  
  $("#brief a.more-details").click(function(ev){
    ev.preventDefault();
    if ($(this).html()==='Click for more details')
    {
      $(this).html('Click to hide details');
    }
    else
    {
      $(this).html('Click for more details');
    }
  });
  
  $("#brief a.view-pts-toggler").click(function(ev){
    $('.view-pts-explain').slideToggle();
  });
  $("#brief a.feedback-pts-toggler").click(function(ev){
    $('.feedback-pts-explain').slideToggle();
  });
  $("#brief a.bonus-pts-toggler").click(function(ev){
    $('.bonus-pts-explain').slideToggle();
  });
  $("#brief a.social-pts-toggler").click(function(ev){
    $('.social-pts-explain').slideToggle();
  });
  $("#brief a.share-rank-toggler").click(function(ev){
    $('.share-rank-explain').slideToggle();
  });
});