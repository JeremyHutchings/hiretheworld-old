(function( $ ) {
  var data_val = null;
  var processingAJAX = false;

  $.fn.autoFill = function( options ) {

    // Use some default settings here
    var settings = $.extend(  {
      'url'           : $('#base_url').val()+'ajax/getLocationByIP/',
      'type'          : 'country',
      'callChange'    : false,
      'useID'         : false
    }, options);

    var input = this;
    var url = settings.url;

    if( settings.useID ) {
      url += '?use_id=true';
    }

    var timer;
    var wait = function() {
      if( processingAJAX ) {
        clearTimeout( timer );
        timer = setTimeout(wait, 100);
      }
      else
        setProperty();
    }

    // Specify the return property of the json object
    // we will use to populate the input
    var setProperty = function() {
      if( settings.type == 'country' ){
        if( settings.useID )
          input.val( data_val.country_id );
        else
          input.val( data_val.country_code );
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
    else if( processingAJAX ) {
      wait();
    }
    else {
      processingAJAX = true;
      $.getJSON( url, function(data) {
        data_val = data;
        setProperty();
        processingAJAX = false;
      });
    }
    return this;
  }
}) ( jQuery );