// Expand/collapse contest brief and job description
function expanderHandler(textOn, textOff) {
  return function(ev) {
    ev.preventDefault();
    $('.expander').toggleClass('closed');
    $('.expander-content').slideToggle();

    if ($('.expander').hasClass('closed')) {
      // We just changed it to closed, change classes, etc to match
      $('.expander li#brief-button a').html(textOff);
      $('.expander li#brief-button').removeClass('current');
      $('.expander, .expander-content').removeClass('frame light-grey');
    }
    else {
      // We just changed it to open, change classes, etc to match
      $('.expander li#brief-button a').html(textOn);
      $('.expander li#brief-button').addClass('current');
      $('.expander, .expander-content').addClass('frame light-grey');
    }
  }
}
