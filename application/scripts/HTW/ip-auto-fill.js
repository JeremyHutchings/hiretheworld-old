(function( $ ) {
  $.fn.autoFill = function( options ) {

    // Use some default settings here
    var settings = $.extend(  {
      'url'         : $('#base_url').val()+'ajax/getLocationByIP',
      'type'        : 'country',
      'callChange'  : false,
      'data_tag_id'    : 'ip-auto-fill-div'
    }, options);


    var data_holder = $( '#'+settings.data_tag_id );
    // Let's do this based on the type
    if( settings.type == 'country' ) {

      // If the select doesn't have a value preset
      // Then let's invoke the ajax to get the country
      // based on the current ip of the user, if we can

      var country = this;

      if( $.trim( country.val() ) == '' | true ) {
        // If the data alrady exists on the page, then don't need to make
        // another ajax call
        if( data_holder.length && data_holder.val() != '' ) {
          var data_val = $.parseJSON( data_holder.val() );
          country.val( data_val.country );
          if( settings.callChange )
            country.change();
        }
        else {
          $.get( settings.url, function(data) {
            // Set the data in the body
            data_holder = $('<div id="'+settings.data_tag_id+'"></div>');
            data_holder.val( data ).appendTo('body');
            data = $.parseJSON( data );
            country.val( data.country );
            if( settings.callChange )
              country.change();
          });
        }
      return this;
      }
    }
    else if( settings.type == 'province' ) {
      // If the select doesn't have a value preset
      // Then let's invoke the ajax to get the country
      // based on the current ip of the user, if we can

      var province = this;
      if( $.trim( province.val() ) == '' | true ) {
        // If the data alrady exists on the page, then don't need to make
        // another ajax call
        if( data_holder.length && data_holder.val() != '' ) {
          var data_val = $.parseJSON( data_holder.val() );
          province.val( data_val.province );
          if( settings.callChange )
            province.change();
        }
        else {
          $.get( settings.url, function(data) {
            // Set the data in the body
            data_holder = $('<div id="'+settings.data_tag_id+'"></div>');
            data_holder.val( data ).appendTo('body');
            data = $.parseJSON( data );
            data_holder.val( data ).append('body');
            province.val( data.province );
            if( settings.callChange )
              province.change();
          });
        }
      return this;
      }
    }
    else if( settings.type == 'city' ) {
      // If the select doesn't have a value preset
      // Then let's invoke the ajax to get the country
      // based on the current ip of the user, if we can

      var city = this;
      if( $.trim( city.val() ) == '' | true ) {
        // If the data alrady exists on the page, then don't need to make
        // another ajax call
        if( data_holder.length && data_holder.val() != '' ) {
          var data_val = $.parseJSON( data_holder.val() );
          city.val( data_val.city );
          if( settings.callChange )
            city.change();
        }
        else {
          $.get( settings.url, function(data) {
            // Set the data in the body
            data_holder = $('<div id="'+settings.data_tag_id+'"></div>');
            data_holder.val( data ).appendTo('body');
            data = $.parseJSON( data );
            data_holder.val( data ).append('body');
            city.val( data.city );
            if( settings.callChange )
              city.change();
          });
        }
      return this;
      }
    }
  };
}) ( jQuery );