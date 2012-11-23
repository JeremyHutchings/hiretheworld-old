
function setupBinds() {
  var d = $(document);

  // hide
  d.on({click: function() {
    var that = $(this);
    var id = $(this).parents('.item-info').attr('id');
    if ( $(this).children('i').hasClass('icon-eye-close') ) {
      var url = $('#base_url').val() + 'portfolios/showItem/' + id;
      $.getJSON(url, function() {
        that.children('i').removeClass('icon-eye-close').addClass('icon-eye-open');
        that.parents('.item-info').siblings('.thumb').children('.hidden-item-overlay').hide();
      });
    } else {
      var url = $('#base_url').val() + 'portfolios/hideItem/' + id;
      $.getJSON(url, function() {
        that.children('i').removeClass('icon-eye-open').addClass('icon-eye-close');
        that.parents('.item-info').siblings('.thumb').children('.hidden-item-overlay').show();
      });
    }
  }}, ".show-hide-item");
}

$(function() {
  setupBinds();
  /*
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
  */
})
