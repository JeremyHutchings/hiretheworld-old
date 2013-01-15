function setupTagElementBinds() {
  var d = $(document);

  // set-info overlay
  d.on({mouseenter: function() {
    $(this).find('.element-info-overlay').stop(true, true).fadeIn();
  }, mouseleave: function() {
    $(this).find('.element-info-overlay').stop(true, true).fadeOut();
  }}, ".tag-element-wrapper");

  // love button
  d.on({click:function(ev) {
    ev.preventDefault();
    count_love(this);
  }}, '.love-btn');
}

$(function() {
  setupTagElementBinds();

  // Run the hearts and loves tooltip thing
  count_setup_tips();
});