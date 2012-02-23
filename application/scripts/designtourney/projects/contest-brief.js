$(document).ready(function() {
  $('.expander-content').hide();

  $('.expander li#brief-button').removeClass('current');

  $('.expander').removeClass('frame light-grey');
  $('.expander').toggleClass('closed');

  var handler = expanderHandler('Hide Brief', 'Show Brief');
  $('.expander li#brief-button a').click(handler);
  $('a#open-brief').click(handler);
})