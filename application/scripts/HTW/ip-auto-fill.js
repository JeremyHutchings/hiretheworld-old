(function( $ ) {
  var data_val = null;

  $.fn.autoFill = function( options ) {

    // Use some default settings here
    var settings = $.extend(  {
      'url'           : $('#base_url').val()+'ajax/getLocationByIP',
      'type'          : 'country',
      'callChange'    : false
    }, options);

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

      if( settings.callChange )
        input.change();
    };

    if( data_val != null ) {
      setProperty();
    }
    else {
      $.getJSON( settings.url, function(data) {
        data_val = data;
        setProperty();
      });
    }
    return this;
  }
}) ( jQuery );