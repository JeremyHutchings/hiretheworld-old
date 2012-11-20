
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
})
