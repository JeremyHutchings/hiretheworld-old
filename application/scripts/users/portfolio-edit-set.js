
function refreshItems() {
  var data = $('#items-container').sortable('refresh').sortable('serialize');
  var url = '/portfolios/processItemsOrder';
  $.post(url, data, function() {
    var new_cover = $('div.item-wrapper:first');
    $('.item-wrapper').children('.thumb').removeClass('set-cover');
    $('.item-wrapper').find('.delete-hide-btns').show();
    new_cover.children('.thumb').addClass('set-cover');
    new_cover.find('.hidden-item-overlay').hide();
    new_cover.find('.delete-hide-btns').hide();
  });
}
function setupBinds() {
  var d = $(document);
  // scroll to upload
  d.on({click: function(e) {
    e.preventDefault();
    $('html,body').animate({scrollTop: $('#upload-file-box').offset().top - 50}, 'fast');
  }}, "#upload");
  // hide set
  d.on({click: function() {
    var that = $(this);
    var id = $('input[name="id"]').val();
    if ( $(this).children('i').hasClass('icon-eye-close') ) {
      var url = '/portfolios/showSet/' + id;
      $.getJSON(url, function() {
        that.html('<i class="icon-eye-open"></i> Hide Set');
        $('#visibility-hint').stop().effect('highlight').html('<i class="icon-eye-open"></i> Visible to others');
      });
    } else {
      var url = '/portfolios/hideSet/' + id;
      $.getJSON(url, function() {
        that.html('<i class="icon-eye-close"></i> Show Set');
        $('#visibility-hint').stop().effect('highlight').html('<i class="icon-eye-close"></i> Not visible to others');
      });
    }
  }}, "#hide-set");
  // hide item
  d.on({click: function(e) {
    e.preventDefault();
    var that = $(this);
    var id = $(this).parents('.item-wrapper').attr('id').split('_'); // the value of id should come in the format "items_{id}"
    id = id[1];
    if ( $(this).children('i').hasClass('icon-eye-close') ) {
      var url = '/portfolios/showItem/' + id;
      $.getJSON(url, function() {
        that.children('i').removeClass('icon-eye-close').addClass('icon-eye-open');
        that.parents('.item-info').siblings('.thumb').children('.hidden-item-overlay').hide();
      });
    } else {
      var url = '/portfolios/hideItem/' + id;
      $.getJSON(url, function() {
        that.children('i').removeClass('icon-eye-open').addClass('icon-eye-close');
        that.parents('.item-info').siblings('.thumb').children('.hidden-item-overlay').show();
      });
    }
  }}, ".show-hide-item");
  // show sortable handle
  d.on({mouseenter: function() {
    $(this).children('.handle').show();
  }, mouseleave: function() {
    $(this).children('.handle').hide();
  }}, ".item-wrapper");
  // delete set
  d.on({click: function() {
    if (confirm('Are you sure you want to delete this? All the items within this set will also be deleted!')) {
      var id = $('input[name="id"]').val();
      window.location.href = '/portfolios/deleteSet/' + id;
    }
  }}, "#delete-set");
  // delete item
  d.on({click: function(e) {
    e.preventDefault();
    e.stopPropagation();
    if (confirmDelete()) {
      var wrapper = $(this).parents('.item-wrapper');
      var id = wrapper.attr('id').split('_'); // the value of id should come in the format "items_{id}"
      id = id[1];
      var url = '/portfolios/deleteItem/' + id;
      $.getJSON(url, function() {
        wrapper.remove();
        refreshItems();
      });
    }
  }}, ".delete-item");

  // File Drag and Drop with regular upload fallback
  if( !( $.browser.msie ) ) {
    $('#upload-file-box').filedrop({
      fallback_id : 'upload_button',
      url: '/portfolios/uploadFile',
      paramname : 'file',
      refresh: 100,
      data: {
        id : $('input[name="id"][type="hidden"]').val()
      },
      drop : function() {
        $('#progress-modal').modal('show');
      },
      uploadStarted: function(index, file, len) {
        $('.status', '#progress-modal').data('orig-text',$('.status', '#progress-modal').text()).text('Uploading '+file.name);
      },
      progressUpdated: function(index, file, progress) {
        $('.bar', '#progress-modal').css('width', progress+'%');
      },
      uploadFinished: function(index, file, response, time) {
        setTimeout(
          function() {
            $('#progress-modal').modal('hide');
            $('.bar', '#progress-modal').css('width', '0');
            $('.status', '#progress-modal').text( $('.status', '#progress-modal').data('orig-text'));
          }, 1000);
        if( response.success === true ) {
          // draw item-wrapper, add it to the box and refresh sortable
          var item_wrapper = '<div class="item-wrapper row" id="item_' + response.item.id + '">';
          item_wrapper += '<div class="thumb pull-left"><img class="img-rounded" src="' + response.file.link + '" /></div>';
          item_wrapper += '<div class="item-info"></div></div>';
          item_wrapper = $(item_wrapper);
          // just clone the other ones so they're all the saaaaaame
          $('.handle:last').clone().prependTo(item_wrapper);
          $('.hidden-item-overlay:last').clone().prependTo(item_wrapper.children('.thumb'));
          $('.delete-hide-btns:last').clone().appendTo(item_wrapper.find('.item-info'));
          $('.product-type:last').clone().children('select').attr('name', 'item-prod-type_' + response.item.id).appendTo(item_wrapper.find('.item-info'));
          $('.image-description:last').clone().children('textarea').attr('name', 'item-desc_' + response.item.id).attr('id', 'item-desc_' + response.item.id).appendTo(item_wrapper.find('.item-info'));

          item_wrapper.insertBefore('#progress-modal');

          $('#items-container').sortable('refresh');
          refreshItems();
        }
      },
      maxfiles: 10,
      maxfilesize: 50
    });
  // If we're using IE < 9
  } else {
    $('#upload_button').show();
    $('#file-open-link').hide();
    $('#upload_button').live('change', function(ev) {
      var file_field = $(this);
      setTimeout(function() {
        if ( file_field.val() !== '' ) {
          $('#working-modal').modal('show');
          $('#set-form').ajaxSubmit({
            dataType: 'json',
            success: function(data) {
              if ( data.success === true ) {
                // copied from above

                // draw item-wrapper, add it to the box and refresh sortable
                var item_wrapper = '<div class="item-wrapper row" id="item_' + data.item.id + '">';
                item_wrapper += '<div class="thumb pull-left"><img class="img-rounded" src="' + data.file.link + '" /></div>';
                item_wrapper += '<div class="item-info"></div></div>';
                item_wrapper = $(item_wrapper);
                // just clone the other ones so they're all the saaaaaame
                $('.handle:last').clone().prependTo(item_wrapper);
                $('.hidden-item-overlay:last').clone().prependTo(item_wrapper.children('.thumb'));
                $('.delete-hide-btns:last').clone().appendTo(item_wrapper.find('.item-info'));
                $('.product-type:last').clone().children('select').attr('name', 'item-prod-type_' + data.item.id).appendTo(item_wrapper.find('.item-info'));
                $('.image-description:last').clone().children('textarea').attr('name', 'item-desc_' + data.item.id).attr('id', 'item-desc_' + data.item.id).appendTo(item_wrapper.find('.item-info'));

                item_wrapper.insertBefore('#progress-modal');

                $('#items-container').sortable('refresh');
                refreshItems();

                $('#working-modal').modal('hide');
              }
              else
              {
                alert('An error occurred!');
                $('#working-modal').modal('hide');
              }
            },
            error: function(err) {
              alert('An error occurred!');
              $('#working-modal').modal('hide');

            }
          });
        }
      }, 0 );
    });
  }

  // Manually select from a folder
  $('#upload-file-box').on('click', '#file-open-link', function(ev) {
    ev.preventDefault();
    $('#upload_button').click();
  });
}

$(function() {
  setupBinds();
  // make items sortable
  $('#items-container').sortable({
    cursor: "move",
    handle: ".handle",
    items: ".item-wrapper",
    update: refreshItems
  });
  // qtips
  $('.set-cover, #contest-hint').each( function() {
    var content = $(this).next('span.tooltip-content');
    $(this).qtip({
      content: content,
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
