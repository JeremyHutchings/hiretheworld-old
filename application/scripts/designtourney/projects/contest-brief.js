$(document).ready(function() {
  $('.expander-content').hide();

  $('.expander li#brief-button').removeClass('current');

  $('.expander').removeClass('frame light-grey');
  $('.expander').toggleClass('closed');

  $('.expander li#brief-button a').click(function(ev) {
    ev.preventDefault();
    $('.expander').toggleClass('closed');
    $('.expander-content').slideToggle();

    if ($('.expander').hasClass('closed')) {
      // We just changed it to closed, change classes, etc to match
      $('.expander li#brief-button a').html('Show Brief');
      $('.expander li#brief-button').removeClass('current');
      $('.expander, .expander-content').removeClass('frame light-grey');
    }
    else {
      // We just changed it to open, change classes, etc to match
      $('.expander li#brief-button a').html('Hide Brief');
      $('.expander li#brief-button').addClass('current');
      $('.expander, .expander-content').addClass('frame light-grey');
    }
  })

  $('a#open-brief').click(function(ev) {
    ev.preventDefault();
    $('.expander').toggleClass('closed');
    $('.expander-content').slideToggle();

    if ($('.expander').hasClass('closed')) {
      // We just changed it to closed, change classes, etc to match
      $('.expander li#brief-button a').html('Show Brief');
      $('.expander li#brief-button').removeClass('current');
      $('.expander, .expander-content').removeClass('frame light-grey');
    }
    else {
      // We just changed it to open, change classes, etc to match
      $('.expander li#brief-button a').html('Hide Brief');
      $('.expander li#brief-button').addClass('current');
      $('.expander, .expander-content').addClass('frame light-grey');
    }
  })
})