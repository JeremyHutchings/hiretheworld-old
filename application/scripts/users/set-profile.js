$(function() {

  var chzn_div;
  // Set up chose for skills
  $('#skills').chosen({add_new_options: false, required: false, max_selected_options: 5}).change( function(ev) {
    // Need this to make sure placeholder labels don't go outta wack
    $(window).resize();
  });

  // Count down the char counter on the about field
  $('#about').keyup( function(ev) {
    var chars_remaining = 100 - $(this).val().length;
    $(this).prev('.chars-remaining').text(chars_remaining+ ' characters remaining');
  });

  // Adjust the chosen's width, based on the size of the textarea above it
  $('#skills_chzn').css( 'width', $('textarea:first').outerWidth() - 4);
  $(window).resize( function(ev) {
    $('#skills_chzn').css( 'width', $('textarea:first').outerWidth() - 4);
  });

  // Open file dialog on click of the upload link
  $('#upload-link').click(function(ev) {
    ev.preventDefault();
    $('#upload_button').click();
  });

  // File Drag and Drop with regular upload fallback
  if( !( $.browser.msie ) ) {
    $('#avatar-holder').filedrop({
      fallback_id : 'upload_button',
      url: '/settings/saveAvatar',
      paramname : 'image',
      refresh: 100,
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
        $('#avatar-holder img').remove();
        $('#avatar-holder').append('<img src="'+response.avatarlink+'" />');
      },
      maxfiles: 10,
      maxfilesize: 50
    });
  // If we're using IE < 9
  } else {
    $('#upload_button').show();
    $('#upload-link').hide();
    $('#upload_button').live('click', function(ev){
      var file_field = $(this);
      setTimeout(function() {
        if( file_field.val() !== '' ) {
          $('#working-modal').modal('show');
          var orig_action = $('#create-profile-form').attr('action');
          $('#create-profile-form').attr('action', '/settings/saveAvatar').attr('orig_action', orig_action);
          $('#create-profile-form').ajaxSubmit({
            dataType: 'json',
            success: function(data) {
              $('#avatar-holder img').remove();
              $('#avatar-holder').append('<img src="'+data.avatarlink+'" />');
              $('#create-profile-form').attr('action', orig_action).removeAttr('orig_action');
              $('#working-modal').modal('hide');
            },
            error: function(err) {
              $('#create-profile-form').attr('action', orig_action).removeAttr('orig_action');
              $('#working-modal').modal('hide');

            }
          });
        }
      }, 0 );
    });
  }

  // Auto fill the country using the IP
  $('#countryCode').autoFill({callChange: true});

  // Getting provinces when country changes
  $('#countryCode').change( function(ev) {
    var url = '/ajax/provinces/'+$(this).val()+'/';

    // Check to see if there are provinces
    // and put them in the dropdowns, if there are
    if( $(this).val() !== '' ) {
      $.getJSON (
        url,
        function(data) {

          var select = $('#provinceCode-select');
          // Remove all older options
          select.html('<option value="">Province/State</option>');

          if( data.length ) {
            for( var i = 0; i < data.length; i++ ) {
              select.append( $('<option value="'+data[i].code+'">'+data[i].name+'</option>') );
            }
            select.show();
            $('#provinceCode-input').hide();
          }
          else {
            select.hide();
            $('#provinceCode-input').show();
          }

          // Auto fill the province and the city
          $('#provinceCode-select').autoFill( { type: 'province', callChange : true } );
          $('#provinceCode-input').autoFill( { type: 'province', callChange : true } );
          $('#city').autoFill( { type: 'city', callChange : true } );
        }
      );
    }
  });

  // Set the province properly. It may come from the select
  // or th input field
  $('#provinceCode-input, #provinceCode-select').change(function(ev) {
    $('#create-profile-form input[type="hidden"][name="province"]').val( $(this).val() );
  });
});