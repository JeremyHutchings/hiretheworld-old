$(document).ready(function() {
  $('.expander-content').hide();

  $('.expander a').removeClass('current');

  $('.expander').removeClass('frame light-grey');
  $('.expander').toggleClass('closed');

  $('.expander a').click(function(ev) {
    ev.preventDefault();
    $('.expander').toggleClass('closed');
    $('.expander-content').slideToggle();

    if ($('.expander').hasClass('closed')) {
      // We just changed it to closed, change classes, etc to match
      $('.expander a').html('Show Brief');
      $('.expander a').removeClass('current');
      $('.expander, .expander-content').removeClass('frame light-grey');
    }
    else {
      // We just changed it to open, change classes, etc to match
      $('.expander a').html('Hide Brief');
      $('.expander a').addClass('current');
      $('.expander, .expander-content').addClass('frame light-grey');
    }
  })
})