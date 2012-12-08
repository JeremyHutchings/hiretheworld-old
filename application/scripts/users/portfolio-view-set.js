
function setupBinds() {
  var d = $(document);
  d.on({click: function() {
    $(this).hide();
    $(this).siblings('input').show().select();
  }}, '#link-text');
  d.on({blur: function() {
    $(this).hide();
    $(this).siblings('#link-text').show();
  }}, 'input[name="link-field"]');
  d.on({click:function(ev) {
    ev.preventDefault();
    count_love(this);
  }}, '.love-btn');
}

$(function() {
  setupBinds();
  $('#stats').children('#views, #loves, #comments, #origin, #link').each( function() {
    var $content = $(this).children('.tooltip-content').html();
    $(this).qtip({
      content: $content,
      style: {
        classes: 'ui-tooltip-dark ui-tooltip-tipsy'
      },
      position: {
        my: 'left center',
        at: 'right center'
      },
      show: 'mouseover',
      hide: 'mouseout'
    });
  });
  count_setup_tips();
});
