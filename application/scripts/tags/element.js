function setupTagElementBinds() {
  var d = $(document);

  // set-info overlay
  d.on({mouseenter: function() {
    $(this).find('.element-info-overlay').stop(true, true).fadeIn();
  }, mouseleave: function() {
    $(this).find('.element-info-overlay').stop(true, true).fadeOut();
  }}, ".tag-element-wrapper");
}

$(function() {
  setupTagElementBinds();
});