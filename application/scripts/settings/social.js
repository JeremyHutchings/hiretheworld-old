$(function(){
  $('.checkbox').click(function(ev) {
    var checkbox = $(this);
    ev.preventDefault();
    if( checkbox.hasClass('checked') ) {
      checkbox.removeClass('checked');
    }
    else
      checkbox.addClass('checked');
  });

  // Open connect winddows as pop ups
  $('.connect').click(function(ev) {
    ev.preventDefault();
    var url = $(this).attr('href');
    var size = "width=800, height=600, scrollbars=yes";

    var popup = window.open(url, 'Connect', size);
    setTimeout(function(){ checkLoginStatus(popup, window); }, 500);
  });

  // Get the share settings on form submit
  $('#social-sharing').one('submit', function(ev) {
    ev.preventDefault();
    setActions();
    $(this).submit();
  });

  // expanding and collapsing the
  // help for social connect
  $('.open-close-btn').click(function(ev) {
    ev.preventDefault();
    $('#help-content').hide('slow');
    $('#why-connect').show();

    var url = $('#base_url').val() + 'ajax/closeSocialHelp/';
    $.get( url );
  });

  // Bring up the help content, if we click on why connect
  $('#why-connect').click(function(ev) {
    ev.preventDefault();
    $('#help-content').show('slow');
    $(this).hide();
  })

  // Run google plus url validation
  $("#social-sharing").validate();

  // Generate google plus link with ?rel=author
  $link_address = $('a[name=url]');
  $input = $('input[name=url]');
  $input.change( function() {                                                     // on value change, regex match for google plus link
  if (($input.val()).match(/^https:\/\/plus.google.com\/[0-9]+\/posts$/)) {
      $link_address.text('here');
      $link_address.attr('href',($(this).val().substring(0, $(this).val().length - 6)) +'?rel=author');
  }
  else
      $link_address.text("");
          
  });
});

/*
  This function sets the proper share actions
  in the hidden input field, when checkboxes are
  clicked
*/
function setActions() {
  $('a.checkbox.checked').each(function(index, element) {
    var element = $(element);
    $('<input type="hidden" name="share_actions[]" value="'+element.attr('data-action')+'" />').appendTo('#social-sharing');
  })
}