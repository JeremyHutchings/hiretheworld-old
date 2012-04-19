function autoShare() {
  var target = location.href.split('#share=');
  if (target.length > 1) {
    $('#ajax-loader').modal({
      close: false,
      maxHeight: 70,
      maxWidth: 120
    });
    setTimeout(function() {
      $('div.social-links span.st_'+target[1]+'_custom').click();
      $.modal.close();
    }, 2000);
  }
}
$(function() {
  $('#join-contest').click(function(ev) {
		ev.preventDefault();
    location.href = $('#base_url').val()+'viral-contests/contests/join/'+$('#contest-id').val();
  });
  $('#share-btn').click(function(ev)
  {
    ev.preventDefault();
    $('#share-bubble').fadeToggle();
  });

  $('div.social-links span.nl').click(function(ev) {
    ev.preventDefault();
    var target  = $(this).attr('class').replace(' nl',''),
        content = $('div#not-logged-in').html(),
        labels = {
          yes: 'Sign up or Log in',
          no: 'Let\'s just share'
        };
    if ( !$.jqDialog.init_done ) {
      $.jqDialog.setLabels(labels);
		}
    $.jqDialog.confirm(content, function() {
      var redirect = escape(location.href+'#share='+target);
      location.href = $('#base_url').val()+'users/login/?redirect='+redirect;
      }, function() {
        $('div.social-links span.st_'+target+'_custom').click();
      }
    );
  });
  autoShare();
});