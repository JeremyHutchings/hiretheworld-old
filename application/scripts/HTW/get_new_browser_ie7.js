function setNoStandards() {
  var url = $('#base_url').val() + 'users/setNoStandards/';
  $('form#no-standards').ajaxSubmit({
    url: url,
    success: function(data) {
      $.fallr('hide');
    }
  });
}

function getNewBrowser() {
  $.get('/ajax/form', {
    form_name: 'users/get-new-browser'
  }, function(data) {
    $.fallr('show', {
      icon    : 'info',
      position: 'center',
      width   : '470px',
      content : data,
      buttons : {
        'no-standards' : { text : 'Let me continue without standards', onclick : setNoStandards }
      }
    });
  });
}

$(function(){
  //If they are using an old browser and they haven't chosen to press on vainly with obsolesence, offer them respite
  if (!$('input#want_no_standards').val() && $.browser.msie && parseInt($.browser.version) < 8)
    getNewBrowser();

  $('#want_standards').click( function () {
    getNewBrowser();
  });
});