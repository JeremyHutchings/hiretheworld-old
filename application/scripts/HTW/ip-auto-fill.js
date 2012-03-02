(function( $ ) {
  $.fn.autoFill = function( options ) {

    // Use some default settings here
    var settings = $.extend(  {
      'url'         : $('#base_url').val()+'ajax/getLocationByIP',
      'type'        : 'country',
      'callChange'  : false
    }, options);

    // Let's do this based on the type
    if( settings.type == 'country' ) {

      // If the select doesn't have a value preset
      // Then let's invoke the ajax to get the country
      // based on the current ip of the user, if we can

      var country = this;
      if( $.trim( country.val() ) == '' | true ) {
        $.getJSON( settings.url, function(data) {
          country.val( data.country );
          if( settings.callChange )
            country.change();
        });
      return this;
      }
    }
    else if( settings.type == 'province' ) {
      // If the select doesn't have a value preset
      // Then let's invoke the ajax to get the country
      // based on the current ip of the user, if we can

      var province = this;
      if( $.trim( province.val() ) == '' | true ) {

        $.getJSON( settings.url, function(data) {
          province.val( data.province );
          if( settings.callChange )
            province.change();
        });
      return this;
      }
    }
  };
}) ( jQuery );