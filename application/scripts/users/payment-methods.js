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
  $('form#payment-form').validate({
    rules:
    {
      cardOwner:
      {
        required: function(element)
        {
          return $(element).is(':visible');
        }
      },
      cardNumber:
      {
        required: function(element)
        {
          return $(element).is(':visible');
        },
        creditcard: true
      },
      CVDNumber:
      {
        maxlength: 4
      }
    }
  });

  $('select[name="countryCode"]').change(function(ev){
    var url = $('#base_url').val()+'ajax/provinces/'+$(this).val()+'/';
    $('#province').hide();
    $('select[name="provinceCode"]').html('<option value="">Select One ...');
    $.getJSON(url,function(data)
    {
      if( data.length > 0 )
      {
        for( var i = 0; i < data.length; i++ )
          $('select[name="provinceCode"]').append('<option value="'+data[i].code+'">'+data[i].name+'</option>');
        $('select[name="provinceCode"]').autoFill( { type : 'province' } );
        $('#province').show();
      }
      else
        $('select[name="provinceCode"]').html('<option value="--">Select One ...');
    });
  })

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
  $('select[name="countryCode"]').autoFill({ callChange: true });
  $('input[name="city"]').autoFill({ type : 'city' });
});
