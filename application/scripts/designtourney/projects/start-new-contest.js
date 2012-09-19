$(function() {

  // Toggle the HTW sign up form on click
  $('#signup-link').live('click', function(ev) {
    ev.preventDefault();
    $('#signup-form').slideToggle('fast');
  });

  // The session fields will save info to session on change
  $('.session').live('change', function(ev) {
    var url = '/designtourney/projects/saveToSession';
    var name = $('#name').val();

    if( $('#private').is(':checked') ) {
      $.post(url, {name: name, is_private: true});
    } else {
      $.post(url, {name: name});
    }
  });
});