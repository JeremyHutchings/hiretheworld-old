(function( $ ) {
  $.fn.autoFill = function( options ) {

    // Use some default settings here
    var settings = $.extend(  {
      'url'           : $('#base_url').val()+'ajax/getLocationByIP',
      'type'          : 'country',
      'callChange'    : false,
      'data_tag_id'   : 'ip-auto-fill-div'
    }, options);

    var data_holder = $( '#'+settings.data_tag_id );
    var data_val = '';

    var input = this;

    // Specify the return property of the json object
    // we will use to populate the input
    var setProperty = function() {
      if( settings.type == 'country' ){
        input.val( data_val.country );
      }
      else if( settings.type == 'province' || settings.type == 'state' ){
        input.val( data_val.province );
      }
      else if( settings.type == 'city' ){
        input.val( data_val.city );
      }
    };

    if( data_holder.length && data_holder.html() != '' ) {
      var data_val = $.parseJSON( data_holder.val() );
      setProperty();
      if( settings.callChange )
        input.change();
    }
    else {
      $.get( settings.url, function(data) {
        // Set the data in the body
        test_data = data;
        data_holder = $('<div id="'+settings.data_tag_id+'" style="display:none;"></div>');
        data_holder.html( data ).appendTo('body');
        data_val = $.parseJSON( data );
        setProperty();
        if( settings.callChange )
          input.change();
      });
    }
    return this;
  };
}) ( jQuery );