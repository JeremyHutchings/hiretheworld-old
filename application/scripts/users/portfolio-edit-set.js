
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
function createItemWrapper(data) {
  var thing = '<div class="item-wrapper row" id="item_' + data.file.id + '">';
  thing += '<div class="handle hide"><i class="icon-arrow-up"></i><i class="icon-arrow-down"></i></div>';
  thing += '<div class="thumb pull-left span2"><div class="hidden-item-overlay hide"><p>Hidden</p></div><img class="img-rounded" src="' + data.file.link + '" /></div>';
  thing += '<div class="item-info span5"><div class="delete-hide-btns"><a href="#" class="show-hide-item"><i class="icon-eye-open"></i></a> <a href="#" class="delete-item"><i class="icon-remove delete-item"></i></a></div></div>';
  thing += '</div>';

  thing = $(thing);

  // cheat and clone the elements
  $('.product-type:last').clone().appendTo(thing.find('.item-info')).children('select').attr('name', 'item-prod-type_' + data.file.id);
  $('.image-description:last').clone().appendTo(thing.find('.item-info')).children('textarea').attr('name', 'item-desc_' + data.file.id).attr('id', 'item-desc_' + data.file.id);

  return thing;
}


function resizeChzn() {
  // make the box as wide as the last textarea
  $('#industry-tags').css('width', $('#set-description').width());
  $('#adjective-tags').css('width', $('#set-description').width());
}


function setupBinds() {
  var d = $(document);
  // scroll to upload
  d.on({click: function(e) {
    e.preventDefault();
    $('html,body').animate({scrollTop: $('#upload-file-box').offset().top - 50}, 'fast');
    $('#upload-file-box').effect('pulsate', 'fast');
  }}, "#upload");
  // hide set
  d.on({click: function() {
    var that = $(this);
    var id = $('input[name="id"]').val();
    var url = '';
    if ( $(this).children('i').hasClass('icon-eye-close') ) {
      url = '/portfolios/showSet/' + id;
      $.getJSON(url, function() {
        that.html('<i class="icon-eye-open"></i> Hide Set');
        $('#visibility-hint').stop().effect('highlight').html('<i class="icon-eye-open"></i> Visible to others');
      });
    } else {
      url = '/portfolios/hideSet/' + id;
      $.getJSON(url, function() {
        that.html('<i class="icon-eye-close"></i> Show Set');
        $('#visibility-hint').stop().effect('highlight').html('<i class="icon-eye-close"></i> Not visible to others');
      });
    }
  }}, "#hide-set");
  // feature set
  d.on({click: function(e) {
    var that = $(this);
    var id = $('input[name="id"]').val();
    var url = '';
    if ( $(this).children('i').hasClass('icon-bookmark') ) {
      url = '/portfolios/unfeatureSet/' + id;
      $.getJSON(url, function() {
        that.html('<i class="icon-bookmark-empty"></i> Feature Set');
        $('#featured-hint').stop().effect('highlight').html('');
      });
    } else {
      url = '/portfolios/featureSet/' + id;
      $.getJSON(url, function() {
        that.html('<i class="icon-bookmark"></i> Unfeature Set');
        $('#featured-hint').stop().effect('highlight').html('<i class="icon-bookmark"></i> This set is featured');
      });
    }
  }}, "#feature-set");
  // hide item
  d.on({click: function(e) {
    e.preventDefault();
    var that = $(this);
    var id = $(this).parents('.item-wrapper').attr('id').split('_'); // the value of id should come in the format "items_{id}"
    var url = '';
    id = id[1];
    if ( $(this).children('i').hasClass('icon-eye-close') ) {
      url = '/portfolios/showItem/' + id;
      $.getJSON(url, function() {
        that.children('i').removeClass('icon-eye-close').addClass('icon-eye-open');
        that.parents('.item-info').siblings('.thumb').children('.hidden-item-overlay').hide();
      });
    } else {
      url = '/portfolios/hideItem/' + id;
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

  // set up chosen for tags
  $('#industry-tags').chosen({add_new_options:  true,  required: true, default_text: ''});
  $('#adjective-tags').chosen({add_new_options: true,  required: true, default_text: ''});
  $('.tag-select').chosen({add_new_options:     false, required: true, default_text: ''});

  // Adjust the chosen's width
  resizeChzn();
  $(window).resize(resizeChzn);

  // clunky js to check for safari, which doesn't work with filedrop despite safari's claim that it supports html5 drag/drop
  var ua = navigator.userAgent.toLowerCase();
  is_safari = false;
  if (ua.indexOf('safari') != -1 && ua.indexOf('chrome') == -1) {
    is_safari = true;
  }
  // File Drag and Drop with regular upload fallback
  // First check for FormData which says HTML5 upload is supported
  // http://stackoverflow.com/questions/7296426/how-can-i-check-if-the-browser-support-html5-file-upload-formdata-object
  if( !is_safari && window.FormData !== undefined ) {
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
          var item_wrapper = createItemWrapper(response);
          item_wrapper.insertBefore('#progress-modal');
          $('#items-container').sortable('refresh');
          refreshItems();
        } else {
          alert($(response.error).text()); // ci's error text is wrapped in <p>, which we don't need here
        }
      },
      error: function(err, file) {
        switch(err) {
            case 'BrowserNotSupported':
                alert('Browser does not support html5 drag and drop.');
                break;
            case 'TooManyFiles':
                alert('You selected too many files.');
                // user uploaded more than 'maxfiles'
                break;
            case 'FileTooLarge':
                alert('Your file was too big.');
                // program encountered a file whose size is greater than 'maxfilesize'
                // FileTooLarge also has access to the file which was too large
                // use file.name to reference the filename of the culprit file
                break;
            case 'FileTypeNotAllowed':
                alert('Sorry! Only jpg, gif, and png files allowed.');
                // The file type is not in the specified list 'allowedfiletypes'
                break;
            default:
                break;
        }
        $('#progress-modal').modal('hide');
      },
      allowedfiletypes: ['image/jpeg', 'image/png', 'image/gif'],
      maxfiles: 10,
      maxfilesize: 50
    });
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
                var item_wrapper = createItemWrapper(data);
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
  $('#items-container.active').sortable({
    cursor: "move",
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
  $('#items-container.active').each( function() {
    var content = $(this).next('span.tooltip-content');
    $(this).qtip({
      content: content,
      style: {
        classes: 'ui-tooltip-dark ui-tooltip-tipsy'
      },
      position: {
        my: 'bottom center',
        at: 'top center'
      },
      show: 'mouseover',
      hide: 'mouseout'
    });
  });
});
