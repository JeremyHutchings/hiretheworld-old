$(function(){
  $('select[name="type"]').change(function(ev){
    $("#saveButton").addClass('hide');
    $("#savePlaceholder").removeClass('hide');
    if ($(this).val()) {
      $("#credentials").load($('#base_url').val()+'users/withdrawalMethodForm/'+$(this).val(), function(){
        $("#saveButton").removeClass('hide');
        $("#savePlaceholder").addClass('hide');
      });
    }
  })
  $('a.btn-submit').click(function(ev)
  {
    ev.preventDefault();
    $('form#withdrawal-form').validate();
    $('form#withdrawal-form').submit();
  });
  $('a.btn-add').click(function(ev)
  {
    $("#mainDiv").width($("#mainDiv").width()+4);
    $('#viewHeader').addClass('hide');
    $('#addNewDiv').removeClass('hide');
  });
  $('a.delete').click(function(ev)
  {
    if( !confirmDelete() )
      ev.preventDefault();
  });
});

