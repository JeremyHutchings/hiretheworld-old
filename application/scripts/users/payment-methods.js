$(function(){
  var tries_input;
  $('a#saveButton').click(function(ev){
    ev.preventDefault();
    $('form#payment-form').validate();
    $('form#payment-form').submit();
  });
  $('a.btn-add').click(function(ev){
    $("#mainDiv").width($("#mainDiv").width()+4);
    $('#viewHeader').addClass('hide');
    $('#addNewDiv').removeClass('hide');
  });
  validateNewCreditCardForm($('form#payment-form'));

  $('a.verify').click(function(ev)
  {
    $.fallr('show', {
      content: $('#verify-content').html(),
      icon: 'help',
      width: 500
    });
  });
  $('a.delete').click(function(ev){
    if( !confirmDelete() )
       ev.preventDefault();
  });
});
