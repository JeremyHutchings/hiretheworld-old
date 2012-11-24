
function setupBinds() {
  var d = $(document);
  // hide set
  d.on({click: function() {
    var that = $(this);
    var id = $('input[name="id"]').val();
    if ( $(this).children('i').hasClass('icon-eye-close') ) {
      var url = $('#base_url').val() + 'portfolios/showSet/' + id;
      $.getJSON(url, function() {
        that.html('<i class="icon-eye-open"></i> Hide Set');
      });
    } else {
      var url = $('#base_url').val() + 'portfolios/hideSet/' + id;
      $.getJSON(url, function() {
        that.html('<i class="icon-eye-close"></i> Show Set');
      });
    }
  }}, "#hide-set");
  // hide item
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
  $('.set-cover-label, #contest-hint').each( function() {
    var $content = $(this).siblings('span.tooltip-content');
    $(this).qtip({
        content: $content,
        style: {
          classes: 'ui-tooltip-dark ui-tooltip-tipsy'
        },
        position: {
          my: 'top center',
          at: 'bottom center'
        },
        show: 'mouseover',
        hide: 'mouseout'
      });
  });
})
