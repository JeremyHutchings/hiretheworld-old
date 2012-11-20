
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
}

$(function() {
  setupBinds();
  $('#stats').children('#origin, #link').each( function() {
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
})
